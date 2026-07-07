<?php
/* OMUTASS - MembreModel.php - Modèle de gestion des membres */

require_once __DIR__ . '/BaseModel.php';

class MembreModel extends BaseModel
{
    protected string $table      = 'gpotb032';
    protected string $primaryKey = 'CodeMembre';

    // ──────────────────────────────────────────────
    // Listes
    // ──────────────────────────────────────────────

    /**
     * Retourne les membres d'une organisation avec pagination.
     *
     * @param string $codeOrg
     * @param int    $page
     * @param int    $perPage
     * @param array  $filters  Filtres supplémentaires (statut, type, recherche)
     * @return array ['data' => [...], 'total' => int]
     */
    public function findByOrganisation(string $codeOrg, int $page = 1, int $perPage = 20, array $filters = []): array
    {
        $whereParts = ['m.CodeOrganisation = :org'];
        $params     = [':org' => $codeOrg];

        if (!empty($filters['statut'])) {
            $whereParts[] = 'm.CodeStatutMembre = :statut';
            $params[':statut'] = $filters['statut'];
        }
        if (!empty($filters['type'])) {
            $whereParts[] = 'm.CodeTypeMembre = :type';
            $params[':type'] = $filters['type'];
        }
        if (!empty($filters['recherche'])) {
            $whereParts[]    = "(m.Nom LIKE :rech OR m.Prenoms LIKE :rech OR m.Telephone LIKE :rech)";
            $params[':rech'] = '%' . $filters['recherche'] . '%';
        }

        $whereClause = 'WHERE ' . implode(' AND ', $whereParts);

        // Total
        $stmtCount = $this->db->prepare("SELECT COUNT(*) AS total FROM gpotb032 m {$whereClause}");
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

        // Données paginées
        $offset = ($page - 1) * $perPage;
        $sql = "
            SELECT
                m.*,
                stm.Libelle AS StatutMembreLibelle,
                tym.Libelle AS TypeMembreLibelle,
                fcm.Libelle AS FonctionMembreLibelle
            FROM gpotb032 m
            LEFT JOIN gpotb042 stm ON stm.CodeStatutMembre  = m.CodeStatutMembre
            LEFT JOIN gpotb033 tym ON tym.CodeTypeMembre    = m.CodeTypeMembre
            LEFT JOIN gpotb043 fcm ON fcm.CodeFonctionMembre = m.CodeFonctionMembre
            {$whereClause}
            ORDER BY m.Nom, m.Prenoms
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'  => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
        ];
    }

    /**
     * Retourne un membre avec tous ses détails (adresse, statut, type, profession, etc.).
     */
    public function findWithDetails(string $code): ?array
    {
        $sql = "
            SELECT
                m.*,
                stm.Libelle  AS StatutMembreLibelle,
                tym.Libelle  AS TypeMembreLibelle,
                fcm.Libelle  AS FonctionMembreLibelle,
                sxe.Libelle  AS SexeLibelle,
                sma.Libelle  AS SituationMatrimonialeLibelle,
                pfs.Libelle  AS ProfessionLibelle,
                niv.Libelle  AS NiveauInstructionLibelle,
                adr.Rue, adr.BoitePostale,
                qua.Nom      AS NomQuartier,
                vil.Nom      AS NomVille
            FROM gpotb032 m
            LEFT JOIN gpotb042 stm ON stm.CodeStatutMembre           = m.CodeStatutMembre
            LEFT JOIN gpotb033 tym ON tym.CodeTypeMembre             = m.CodeTypeMembre
            LEFT JOIN gpotb043 fcm ON fcm.CodeFonctionMembre         = m.CodeFonctionMembre
            LEFT JOIN gpotb034 sxe ON sxe.CodeSexe                  = m.CodeSexe
            LEFT JOIN gpotb035 sma ON sma.CodeSituationMatrimoniale  = m.CodeSituationMatrimoniale
            LEFT JOIN gpotb036 pfs ON pfs.CodeProfession             = m.CodeProfession
            LEFT JOIN gpotb037 niv ON niv.CodeNiveauInstruction      = m.CodeNiveauInstruction
            LEFT JOIN gpotb007 adr ON adr.CodeAdresse                = m.CodeAdresse
            LEFT JOIN gpotb006 qua ON qua.CodeQuartier               = adr.CodeQuartier
            LEFT JOIN gpotb005 vil ON vil.CodeVille                  = qua.CodeVille
            WHERE m.CodeMembre = :code
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => $code]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // ──────────────────────────────────────────────
    // Sous-ressources
    // ──────────────────────────────────────────────

    /**
     * Retourne les bénéficiaires d'un membre (gpotb040).
     */
    public function getBeneficiaires(string $codeMembre): array
    {
        $sql = "
            SELECT b.*, lp.Libelle AS LienParenteLibelle
            FROM gpotb040 b
            LEFT JOIN gpotb041 lp ON lp.CodeLienParente = b.CodeLienParente
            WHERE b.CodeMembre = :code
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => $codeMembre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne les pièces d'identité d'un membre (gpotb039).
     */
    public function getPieces(string $codeMembre): array
    {
        $sql = "
            SELECT pm.*, tp.Libelle AS TypePieceLibelle
            FROM gpotb039 pm
            LEFT JOIN gpotb038 tp ON tp.CodeTypePiece = pm.CodeTypePiece
            WHERE pm.CodeMembre = :code
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => $codeMembre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne l'historique d'un membre (gpotb044).
     */
    public function getHistorique(string $codeMembre): array
    {
        $sql = "
            SELECT h.*, u.Nom AS NomUtilisateur, u.Prenoms AS PrenomsUtilisateur
            FROM gpotb044 h
            LEFT JOIN gpotb016 u ON u.CodeUtilisateur = h.CodeUtilisateur
            WHERE h.CodeMembre = :code
            ORDER BY h.DateAction DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => $codeMembre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne les cotisations impayées d'un membre.
     * Une cotisation est considérée impayée si aucun paiement n'est enregistré pour ce membre.
     */
    public function getCotisationsImpayees(string $codeMembre): array
    {
        // Récupérer l'organisation du membre
        $membre = $this->findById($codeMembre);
        if (!$membre) {
            return [];
        }

        $sql = "
            SELECT
                c.CodeCotisation, c.Libelle, c.Montant, c.DateLimitePaiement, c.Statut,
                tc.Libelle AS TypeCotisationLibelle,
                COALESCE(SUM(pc.MontantPaye), 0) AS MontantPaye
            FROM gpotb046 c
            INNER JOIN gpotb045 tc ON tc.CodeTypeCotisation = c.CodeTypeCotisation
            LEFT JOIN gpotb047 pc ON pc.CodeCotisation = c.CodeCotisation
                                  AND pc.CodeMembre = :membre
            WHERE c.CodeOrganisation = :org
            AND   c.Statut = 'ACTIVE'
            GROUP BY c.CodeCotisation, c.Libelle, c.Montant, c.DateLimitePaiement, c.Statut,
                     tc.Libelle
            HAVING MontantPaye < c.Montant
            ORDER BY c.DateLimitePaiement ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':membre' => $codeMembre,
            ':org'    => $membre['CodeOrganisation'],
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Enregistre une action dans l'historique du membre (gpotb044).
     */
    public function logHistorique(
        string $codeMembre,
        string $codeUtilisateur,
        string $action,
        $ancienneValeur,
        $nouvelleValeur,
        string $observation = ''
    ): void {
        $code = CodeGenerator::generate('gpotb044', 'HMB', $this->db);

        $sql = "
            INSERT INTO gpotb044
                (CodeHistoriqueMembre, CodeMembre, CodeUtilisateur, ActionEffectuee,
                 AncienneValeur, NouvelleValeur, DateAction, AdresseIP, Observation)
            VALUES
                (:code, :membre, :usr, :action, :ancien, :nouveau, NOW(), :ip, :obs)
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':code'    => $code,
            ':membre'  => $codeMembre,
            ':usr'     => $codeUtilisateur,
            ':action'  => $action,
            ':ancien'  => is_null($ancienneValeur) ? null : json_encode($ancienneValeur, JSON_UNESCAPED_UNICODE),
            ':nouveau' => is_null($nouvelleValeur) ? null : json_encode($nouvelleValeur, JSON_UNESCAPED_UNICODE),
            ':ip'      => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
            ':obs'     => $observation,
        ]);
    }
}
