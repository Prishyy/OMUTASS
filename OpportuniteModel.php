<?php
/* OMUTASS - OpportuniteModel.php - Modèle de gestion des opportunités et candidatures */

require_once __DIR__ . '/BaseModel.php';

class OpportuniteModel extends BaseModel
{
    protected string $table      = 'gpotb063';
    protected string $primaryKey = 'CodeOpportunite';

    // ──────────────────────────────────────────────
    // Listes
    // ──────────────────────────────────────────────

    /**
     * Retourne les opportunités actives/ouvertes avec filtres optionnels.
     *
     * @param array $filters  pays, domaine, type, statut, recherche
     */
    public function findActive(array $filters = []): array
    {
        $whereParts = ["o.Statut = 'OUVERTE'"];
        $params     = [];

        if (!empty($filters['domaine'])) {
            $whereParts[] = 'o.CodeDomaineOpportunite = :domaine';
            $params[':domaine'] = $filters['domaine'];
        }
        if (!empty($filters['type'])) {
            $whereParts[] = 'o.CodeTypeOpportunite = :type';
            $params[':type'] = $filters['type'];
        }
        if (!empty($filters['recherche'])) {
            $whereParts[] = "(o.Titre LIKE :rech OR o.Description LIKE :rech)";
            $params[':rech'] = '%' . $filters['recherche'] . '%';
        }
        if (!empty($filters['statut'])) {
            // Remplace le filtre OUVERTE par le statut demandé
            $whereParts[0] = 'o.Statut = :statut';
            $params[':statut'] = $filters['statut'];
        }

        $whereClause = 'WHERE ' . implode(' AND ', $whereParts);

        $sql = "
            SELECT
                o.*,
                top.Libelle AS TypeOpportuniteLibelle,
                dop.Libelle AS DomaineOpportuniteLibelle,
                org.Nom     AS NomOrganisation, org.Sigle AS SigleOrganisation,
                COUNT(c.CodeCandidature) AS nb_candidatures
            FROM gpotb063 o
            INNER JOIN gpotb061 top ON top.CodeTypeOpportunite    = o.CodeTypeOpportunite
            INNER JOIN gpotb062 dop ON dop.CodeDomaineOpportunite = o.CodeDomaineOpportunite
            INNER JOIN gpotb015 org ON org.CodeOrganisation       = o.CodeOrganisation
            LEFT JOIN  gpotb065 c   ON c.CodeOpportunite          = o.CodeOpportunite
            {$whereClause}
            GROUP BY o.CodeOpportunite
            ORDER BY o.DatePublication DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne les opportunités d'une organisation spécifique.
     */
    public function findByOrganisation(string $codeOrg): array
    {
        $sql = "
            SELECT
                o.*,
                top.Libelle AS TypeOpportuniteLibelle,
                dop.Libelle AS DomaineOpportuniteLibelle,
                COUNT(c.CodeCandidature) AS nb_candidatures
            FROM gpotb063 o
            INNER JOIN gpotb061 top ON top.CodeTypeOpportunite    = o.CodeTypeOpportunite
            INNER JOIN gpotb062 dop ON dop.CodeDomaineOpportunite = o.CodeDomaineOpportunite
            LEFT JOIN  gpotb065 c   ON c.CodeOpportunite          = o.CodeOpportunite
            WHERE o.CodeOrganisation = :org
            GROUP BY o.CodeOpportunite
            ORDER BY o.DatePublication DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':org' => $codeOrg]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ──────────────────────────────────────────────
    // Candidatures
    // ──────────────────────────────────────────────

    /**
     * Retourne les candidatures pour une opportunité avec infos membres.
     */
    public function getCandidatures(string $codeOpp): array
    {
        $sql = "
            SELECT
                c.*,
                sc.Libelle AS StatutCandidatureLibelle,
                bo.Nom AS NomCandidат, bo.Prenoms AS PrenomsCandidаt,
                bo.Telephone AS TelCandidat, bo.Email AS EmailCandidat
            FROM gpotb065 c
            LEFT JOIN gpotb067 sc ON sc.CodeStatutCandidature       = c.CodeStatutCandidature
            LEFT JOIN gpotb064 bo ON bo.CodeBeneficiaireOpportunite = c.CodeBeneficiaireOpportunite
            WHERE c.CodeOpportunite = :opp
            ORDER BY c.DateCandidature DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':opp' => $codeOpp]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Permet à un membre de postuler à une opportunité.
     * Crée d'abord un bénéficiaire d'opportunité (gpotb064) puis la candidature (gpotb065).
     *
     * @param string $codeOpp
     * @param array  $data  CodeMembre, Nom, Prenoms, Telephone, Email, Motivation, Observation
     * @return array ['codeBeneficiaire' => ..., 'codeCandidature' => ...]
     */
    public function postuler(string $codeOpp, array $data): array
    {
        $this->db->beginTransaction();
        try {
            // Créer ou récupérer le bénéficiaire d'opportunité
            $stmtCheck = $this->db->prepare("
                SELECT CodeBeneficiaireOpportunite FROM gpotb064
                WHERE CodeOpportunite = :opp AND CodeMembre = :membre
                LIMIT 1
            ");
            $stmtCheck->execute([':opp' => $codeOpp, ':membre' => $data['CodeMembre']]);
            $existingBenef = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($existingBenef) {
                $codeBenef = $existingBenef['CodeBeneficiaireOpportunite'];
            } else {
                $codeBenef = CodeGenerator::generate('gpotb064', 'BOP', $this->db);
                $stmt = $this->db->prepare("
                    INSERT INTO gpotb064
                        (CodeBeneficiaireOpportunite, CodeOpportunite, CodeMembre,
                         Nom, Prenoms, Telephone, Email)
                    VALUES (:code, :opp, :membre, :nom, :prenoms, :tel, :email)
                ");
                $stmt->execute([
                    ':code'    => $codeBenef,
                    ':opp'     => $codeOpp,
                    ':membre'  => $data['CodeMembre'],
                    ':nom'     => $data['Nom'],
                    ':prenoms' => $data['Prenoms'] ?? null,
                    ':tel'     => $data['Telephone'] ?? null,
                    ':email'   => $data['Email'] ?? null,
                ]);
            }

            // Vérifier si une candidature existe déjà
            $stmtC = $this->db->prepare("
                SELECT CodeCandidature FROM gpotb065
                WHERE CodeOpportunite = :opp AND CodeBeneficiaireOpportunite = :benef
                LIMIT 1
            ");
            $stmtC->execute([':opp' => $codeOpp, ':benef' => $codeBenef]);
            if ($stmtC->fetch()) {
                $this->db->rollBack();
                throw new RuntimeException("Une candidature existe déjà pour ce membre sur cette opportunité.");
            }

            // Créer la candidature
            $codeCand = CodeGenerator::generate('gpotb065', 'CAN', $this->db);

            // Récupérer le statut initial (EN_ATTENTE)
            $stmtStat = $this->db->prepare("
                SELECT CodeStatutCandidature FROM gpotb067 WHERE Libelle = 'EN_ATTENTE' LIMIT 1
            ");
            $stmtStat->execute();
            $statut = $stmtStat->fetchColumn() ?: null;

            $stmt = $this->db->prepare("
                INSERT INTO gpotb065
                    (CodeCandidature, CodeOpportunite, CodeBeneficiaireOpportunite,
                     CodeStatutCandidature, DateCandidature, Motivation, Observation)
                VALUES (:code, :opp, :benef, :statut, NOW(), :motiv, :obs)
            ");
            $stmt->execute([
                ':code'   => $codeCand,
                ':opp'    => $codeOpp,
                ':benef'  => $codeBenef,
                ':statut' => $statut,
                ':motiv'  => $data['Motivation'] ?? null,
                ':obs'    => $data['Observation'] ?? null,
            ]);

            $this->db->commit();
            return ['codeBeneficiaire' => $codeBenef, 'codeCandidature' => $codeCand];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // ──────────────────────────────────────────────
    // Statistiques
    // ──────────────────────────────────────────────

    /**
     * Statistiques globales sur les opportunités.
     */
    public function getStats(?string $codeOrg = null): array
    {
        $where  = $codeOrg ? 'WHERE o.CodeOrganisation = :org' : '';
        $params = $codeOrg ? [':org' => $codeOrg] : [];

        $sql = "
            SELECT
                COUNT(*)                                                                      AS nb_total,
                COUNT(CASE WHEN o.Statut = 'OUVERTE'  THEN 1 END)                           AS nb_ouvertes,
                COUNT(CASE WHEN o.Statut = 'FERMEE'   THEN 1 END)                           AS nb_fermees,
                COUNT(CASE WHEN o.Statut = 'ANNULEE'  THEN 1 END)                           AS nb_annulees,
                COUNT(DISTINCT c.CodeCandidature)                                            AS nb_candidatures
            FROM gpotb063 o
            LEFT JOIN gpotb065 c ON c.CodeOpportunite = o.CodeOpportunite
            {$where}
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
