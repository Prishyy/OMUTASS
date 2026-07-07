<?php
/* OMUTASS - CotisationModel.php - Modèle de gestion des cotisations et paiements */

require_once __DIR__ . '/BaseModel.php';

class CotisationModel extends BaseModel
{
    protected string $table      = 'gpotb046';
    protected string $primaryKey = 'CodeCotisation';

    // ──────────────────────────────────────────────
    // Listes
    // ──────────────────────────────────────────────

    /**
     * Retourne les cotisations d'une organisation avec le type.
     */
    public function findByOrganisation(string $codeOrg): array
    {
        $sql = "
            SELECT c.*, tc.Libelle AS TypeCotisationLibelle, tc.Periodicite
            FROM gpotb046 c
            INNER JOIN gpotb045 tc ON tc.CodeTypeCotisation = c.CodeTypeCotisation
            WHERE c.CodeOrganisation = :org
            ORDER BY c.DateDebut DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':org' => $codeOrg]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ──────────────────────────────────────────────
    // Paiements
    // ──────────────────────────────────────────────

    /**
     * Retourne les paiements d'une cotisation avec infos membres et mode de paiement.
     */
    public function getPaiements(string $codeCotisation): array
    {
        $sql = "
            SELECT
                pc.*,
                m.Nom AS NomMembre, m.Prenoms AS PrenomsMembre, m.Telephone AS TelMembre,
                mp.Libelle AS ModePaiementLibelle,
                r.NumeroRecu, r.DateEmission
            FROM gpotb047 pc
            INNER JOIN gpotb032 m  ON m.CodeMembre      = pc.CodeMembre
            LEFT JOIN  gpotb048 mp ON mp.CodeModePaiement = pc.CodeModePaiement
            LEFT JOIN  gpotb049 r  ON r.CodePaiementCotisation = pc.CodePaiementCotisation
            WHERE pc.CodeCotisation = :cot
            ORDER BY pc.DatePaiement DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':cot' => $codeCotisation]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne l'historique de paiements d'un membre pour toutes les cotisations.
     */
    public function getPaiementsByMembre(string $codeMembre): array
    {
        $sql = "
            SELECT
                pc.*,
                c.Libelle AS CotisationLibelle, c.Montant AS MontantCotisation,
                mp.Libelle AS ModePaiementLibelle,
                r.NumeroRecu
            FROM gpotb047 pc
            INNER JOIN gpotb046 c  ON c.CodeCotisation    = pc.CodeCotisation
            LEFT JOIN  gpotb048 mp ON mp.CodeModePaiement = pc.CodeModePaiement
            LEFT JOIN  gpotb049 r  ON r.CodePaiementCotisation = pc.CodePaiementCotisation
            WHERE pc.CodeMembre = :membre
            ORDER BY pc.DatePaiement DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':membre' => $codeMembre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne les membres en retard de paiement pour une cotisation.
     * Définition : membres actifs de l'organisation n'ayant pas payé intégralement.
     */
    public function getRetardataires(string $codeCotisation): array
    {
        // Récupérer l'organisation de la cotisation
        $cot = $this->findById($codeCotisation);
        if (!$cot) {
            return [];
        }

        $sql = "
            SELECT
                m.CodeMembre, m.Nom, m.Prenoms, m.Telephone, m.Email,
                COALESCE(SUM(pc.MontantPaye), 0) AS TotalPaye,
                :montant - COALESCE(SUM(pc.MontantPaye), 0) AS Reste
            FROM gpotb032 m
            LEFT JOIN gpotb047 pc ON pc.CodeMembre = m.CodeMembre
                                  AND pc.CodeCotisation = :cot
            WHERE m.CodeOrganisation = :org
            AND   m.Actif = 1
            GROUP BY m.CodeMembre, m.Nom, m.Prenoms, m.Telephone, m.Email
            HAVING TotalPaye < :montant2
            ORDER BY m.Nom, m.Prenoms
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':cot'     => $codeCotisation,
            ':org'     => $cot['CodeOrganisation'],
            ':montant' => $cot['Montant'],
            ':montant2'=> $cot['Montant'],
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne les pénalités d'un membre.
     */
    public function getPenalites(string $codeMembre): array
    {
        $sql = "
            SELECT p.*, c.Libelle AS CotisationLibelle
            FROM gpotb051 p
            INNER JOIN gpotb046 c ON c.CodeCotisation = p.CodeCotisation
            WHERE p.CodeMembre = :membre
            ORDER BY p.DatePenalite DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':membre' => $codeMembre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ──────────────────────────────────────────────
    // Actions
    // ──────────────────────────────────────────────

    /**
     * Enregistre un paiement de cotisation et génère le reçu associé.
     * Utilise une transaction pour garantir l'atomicité.
     *
     * @param array $data  CodeCotisation, CodeMembre, CodeModePaiement, MontantPaye, DatePaiement, ReferencePaiement, Observation
     * @return array ['codePaiement' => ..., 'codeRecu' => ..., 'numeroRecu' => ...]
     */
    public function addPaiement(array $data): array
    {
        $this->db->beginTransaction();
        try {
            // 1. Insérer le paiement
            $codePaiement = CodeGenerator::generate('gpotb047', 'PAI', $this->db);

            $sqlPaiement = "
                INSERT INTO gpotb047
                    (CodePaiementCotisation, CodeCotisation, CodeMembre, CodeModePaiement,
                     MontantPaye, DatePaiement, ReferencePaiement, Observation)
                VALUES
                    (:code, :cot, :membre, :mode, :montant, :date, :ref, :obs)
            ";
            $stmt = $this->db->prepare($sqlPaiement);
            $stmt->execute([
                ':code'    => $codePaiement,
                ':cot'     => $data['CodeCotisation'],
                ':membre'  => $data['CodeMembre'],
                ':mode'    => $data['CodeModePaiement'] ?? null,
                ':montant' => $data['MontantPaye'],
                ':date'    => $data['DatePaiement'] ?? date('Y-m-d'),
                ':ref'     => $data['ReferencePaiement'] ?? null,
                ':obs'     => $data['Observation'] ?? null,
            ]);

            // 2. Générer le reçu
            $codeRecu  = CodeGenerator::generate('gpotb049', 'REC', $this->db);
            $annee     = date('Y');
            $seqRecu   = (int) substr($codeRecu, -6);
            $numeroRecu = 'REC-' . $annee . '-' . str_pad((string) $seqRecu, 6, '0', STR_PAD_LEFT);

            $sqlRecu = "
                INSERT INTO gpotb049
                    (CodeRecuCotisation, CodePaiementCotisation, NumeroRecu, DateEmission)
                VALUES
                    (:code, :paiement, :numero, NOW())
            ";
            $stmt = $this->db->prepare($sqlRecu);
            $stmt->execute([
                ':code'     => $codeRecu,
                ':paiement' => $codePaiement,
                ':numero'   => $numeroRecu,
            ]);

            // 3. Logger dans l'historique cotisation
            $codeHisto = CodeGenerator::generate('gpotb052', 'HCO', $this->db);
            $stmt = $this->db->prepare("
                INSERT INTO gpotb052
                    (CodeHistoriqueCotisation, CodeCotisation, CodeUtilisateur,
                     ActionEffectuee, NouvelleValeur, DateAction)
                VALUES (:code, :cot, :usr, 'PAIEMENT', :val, NOW())
            ");
            $stmt->execute([
                ':code' => $codeHisto,
                ':cot'  => $data['CodeCotisation'],
                ':usr'  => $data['CodeUtilisateur'] ?? 'SYSTEM',
                ':val'  => json_encode(['montant' => $data['MontantPaye'], 'reference' => $data['ReferencePaiement'] ?? ''], JSON_UNESCAPED_UNICODE),
            ]);

            $this->db->commit();

            return [
                'codePaiement' => $codePaiement,
                'codeRecu'     => $codeRecu,
                'numeroRecu'   => $numeroRecu,
            ];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // ──────────────────────────────────────────────
    // Statistiques
    // ──────────────────────────────────────────────

    /**
     * Statistiques globales de cotisations pour une organisation.
     */
    public function getStats(string $codeOrg): array
    {
        $sql = "
            SELECT
                COUNT(DISTINCT c.CodeCotisation)            AS nb_cotisations,
                COALESCE(SUM(c.Montant), 0)                 AS montant_total_attendu,
                COALESCE(SUM(pc.total_paye), 0)             AS montant_total_percu,
                COUNT(DISTINCT CASE WHEN c.Statut = 'ACTIVE'   THEN c.CodeCotisation END) AS nb_actives,
                COUNT(DISTINCT CASE WHEN c.Statut = 'TERMINEE' THEN c.CodeCotisation END) AS nb_terminees
            FROM gpotb046 c
            LEFT JOIN (
                SELECT CodeCotisation, SUM(MontantPaye) AS total_paye
                FROM gpotb047
                GROUP BY CodeCotisation
            ) pc ON pc.CodeCotisation = c.CodeCotisation
            WHERE c.CodeOrganisation = :org
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':org' => $codeOrg]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $attendu = (float) ($row['montant_total_attendu'] ?? 0);
        $percu   = (float) ($row['montant_total_percu']   ?? 0);

        $row['taux_recouvrement'] = $attendu > 0
            ? round(($percu / $attendu) * 100, 2)
            : 0;

        return $row;
    }
}
