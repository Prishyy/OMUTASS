<?php
/* OMUTASS - DecaissementModel.php - Modèle de gestion des demandes et décaissements */

require_once __DIR__ . '/BaseModel.php';

class DecaissementModel extends BaseModel
{
    protected string $table      = 'gpotb054';
    protected string $primaryKey = 'CodeDemandeDecaissement';

    // ──────────────────────────────────────────────
    // Listes
    // ──────────────────────────────────────────────

    /**
     * Retourne les demandes de décaissement d'une organisation, avec filtre optionnel sur le statut.
     */
    public function findByOrganisation(string $codeOrg, ?string $statut = null): array
    {
        $params = [':org' => $codeOrg];
        $where  = 'dd.CodeOrganisation = :org';

        if ($statut !== null) {
            $where        .= ' AND dd.Statut = :statut';
            $params[':statut'] = $statut;
        }

        $sql = "
            SELECT
                dd.*,
                tdc.Libelle AS TypeDecaissementLibelle,
                bd.NomBeneficiaire, bd.Telephone AS TelBeneficiaire
            FROM gpotb054 dd
            LEFT JOIN gpotb053 tdc ON tdc.CodeTypeDecaissement          = dd.CodeTypeDecaissement
            LEFT JOIN gpotb058 bd  ON bd.CodeBeneficiaireDecaissement   = dd.CodeBeneficiaireDecaissement
            WHERE {$where}
            ORDER BY dd.DateDemande DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne une demande avec ses validations, le décaissement effectif et les justificatifs.
     */
    public function findWithDetails(string $codeDemande): ?array
    {
        // Demande principale
        $sql = "
            SELECT
                dd.*,
                tdc.Libelle AS TypeDecaissementLibelle,
                bd.NomBeneficiaire, bd.Telephone AS TelBeneficiaire, bd.Email AS EmailBeneficiaire, bd.Adresse AS AdrBeneficiaire
            FROM gpotb054 dd
            LEFT JOIN gpotb053 tdc ON tdc.CodeTypeDecaissement          = dd.CodeTypeDecaissement
            LEFT JOIN gpotb058 bd  ON bd.CodeBeneficiaireDecaissement   = dd.CodeBeneficiaireDecaissement
            WHERE dd.CodeDemandeDecaissement = :code
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => $codeDemande]);
        $demande = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$demande) {
            return null;
        }

        // Validations
        $sqlV = "
            SELECT v.*, u.Nom AS NomValidateur, u.Prenoms AS PrenomsValidateur
            FROM gpotb055 v
            INNER JOIN gpotb016 u ON u.CodeUtilisateur = v.CodeUtilisateur
            WHERE v.CodeDemandeDecaissement = :code
            ORDER BY v.DateValidation DESC
        ";
        $stmtV = $this->db->prepare($sqlV);
        $stmtV->execute([':code' => $codeDemande]);
        $demande['validations'] = $stmtV->fetchAll(PDO::FETCH_ASSOC);

        // Décaissement effectif
        $sqlD = "
            SELECT d.*, md.Libelle AS ModeDecaissementLibelle
            FROM gpotb056 d
            LEFT JOIN gpotb059 md ON md.CodeModeDecaissement = d.CodeModeDecaissement
            WHERE d.CodeDemandeDecaissement = :code
            LIMIT 1
        ";
        $stmtD = $this->db->prepare($sqlD);
        $stmtD->execute([':code' => $codeDemande]);
        $demande['decaissement'] = $stmtD->fetch(PDO::FETCH_ASSOC) ?: null;

        // Justificatifs
        if ($demande['decaissement']) {
            $sqlJ = "SELECT * FROM gpotb057 WHERE CodeDecaissement = :dec ORDER BY DateDepot DESC";
            $stmtJ = $this->db->prepare($sqlJ);
            $stmtJ->execute([':dec' => $demande['decaissement']['CodeDecaissement']]);
            $demande['justificatifs'] = $stmtJ->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $demande['justificatifs'] = [];
        }

        return $demande;
    }

    // ──────────────────────────────────────────────
    // Actions
    // ──────────────────────────────────────────────

    /**
     * Valide ou rejette une demande de décaissement.
     * Insère dans gpotb055 et met à jour le statut dans gpotb054.
     *
     * @param string $codeDemande
     * @param string $codeUtilisateur
     * @param string $decision         VALIDEE | REJETEE
     * @param string $observation
     * @return string  Code de la validation créée
     */
    public function valider(
        string $codeDemande,
        string $codeUtilisateur,
        string $decision,
        string $observation = ''
    ): string {
        $this->db->beginTransaction();
        try {
            // Insérer la validation
            $codeValidation = CodeGenerator::generate('gpotb055', 'VDC', $this->db);
            $stmt = $this->db->prepare("
                INSERT INTO gpotb055
                    (CodeValidationDecaissement, CodeDemandeDecaissement, CodeUtilisateur,
                     Decision, Observation, DateValidation)
                VALUES (:code, :demande, :usr, :decision, :obs, NOW())
            ");
            $stmt->execute([
                ':code'     => $codeValidation,
                ':demande'  => $codeDemande,
                ':usr'      => $codeUtilisateur,
                ':decision' => strtoupper($decision),
                ':obs'      => $observation,
            ]);

            // Mettre à jour le statut de la demande
            $stmt2 = $this->db->prepare("
                UPDATE gpotb054 SET Statut = :statut WHERE CodeDemandeDecaissement = :code
            ");
            $stmt2->execute([
                ':statut' => strtoupper($decision),
                ':code'   => $codeDemande,
            ]);

            $this->db->commit();
            return $codeValidation;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Enregistre le décaissement effectif (après validation).
     * Insère dans gpotb056.
     *
     * @param string $codeDemande
     * @param array  $data  CodeModeDecaissement, Montant, DateDecaissement, Reference, Observation
     * @return string  Code du décaissement créé
     */
    public function effectuer(string $codeDemande, array $data): string
    {
        $codeDecaissement = CodeGenerator::generate('gpotb056', 'DCA', $this->db);

        $stmt = $this->db->prepare("
            INSERT INTO gpotb056
                (CodeDecaissement, CodeDemandeDecaissement, CodeModeDecaissement,
                 Montant, DateDecaissement, Reference, Observation)
            VALUES (:code, :demande, :mode, :montant, :date, :ref, :obs)
        ");
        $stmt->execute([
            ':code'    => $codeDecaissement,
            ':demande' => $codeDemande,
            ':mode'    => $data['CodeModeDecaissement'] ?? null,
            ':montant' => $data['Montant'],
            ':date'    => $data['DateDecaissement'] ?? date('Y-m-d'),
            ':ref'     => $data['Reference'] ?? null,
            ':obs'     => $data['Observation'] ?? null,
        ]);

        return $codeDecaissement;
    }

    /**
     * Ajoute un justificatif à un décaissement (gpotb057).
     *
     * @param string $codeDecaissement
     * @param array  $data  Libelle, Fichier, Observation
     * @return string  Code du justificatif créé
     */
    public function addJustificatif(string $codeDecaissement, array $data): string
    {
        $codeJustif = CodeGenerator::generate('gpotb057', 'JUS', $this->db);

        $stmt = $this->db->prepare("
            INSERT INTO gpotb057
                (CodeJustificatif, CodeDecaissement, Libelle, Fichier, DateDepot, Observation)
            VALUES (:code, :dec, :libelle, :fichier, NOW(), :obs)
        ");
        $stmt->execute([
            ':code'    => $codeJustif,
            ':dec'     => $codeDecaissement,
            ':libelle' => $data['Libelle'],
            ':fichier' => $data['Fichier'] ?? null,
            ':obs'     => $data['Observation'] ?? null,
        ]);

        return $codeJustif;
    }

    // ──────────────────────────────────────────────
    // Statistiques
    // ──────────────────────────────────────────────

    /**
     * Statistiques de décaissement pour une organisation.
     */
    public function getStats(string $codeOrg): array
    {
        $sql = "
            SELECT
                COUNT(*)                                                                     AS nb_demandes,
                COUNT(CASE WHEN dd.Statut = 'EN_ATTENTE' THEN 1 END)                       AS nb_en_attente,
                COUNT(CASE WHEN dd.Statut = 'VALIDEE'    THEN 1 END)                       AS nb_validees,
                COUNT(CASE WHEN dd.Statut = 'REJETEE'    THEN 1 END)                       AS nb_rejetees,
                COALESCE(SUM(CASE WHEN dd.Statut = 'VALIDEE' THEN dd.MontantDemande END), 0) AS montant_valide,
                COALESCE((SELECT SUM(d.Montant) FROM gpotb056 d
                          INNER JOIN gpotb054 dd2 ON dd2.CodeDemandeDecaissement = d.CodeDemandeDecaissement
                          WHERE dd2.CodeOrganisation = :org2), 0)                            AS montant_decaisse
            FROM gpotb054 dd
            WHERE dd.CodeOrganisation = :org
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':org' => $codeOrg, ':org2' => $codeOrg]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
