<?php
/* OMUTASS - OrganisationModel.php - Modèle de gestion des organisations */

require_once __DIR__ . '/BaseModel.php';

class OrganisationModel extends BaseModel
{
    protected string $table      = 'gpotb015';
    protected string $primaryKey = 'CodeOrganisation';

    // ──────────────────────────────────────────────
    // Lectures enrichies
    // ──────────────────────────────────────────────

    /**
     * Retourne une organisation avec tous ses détails (type, catégorie, statut, adresse).
     */
    public function findWithDetails(string $code): ?array
    {
        $sql = "
            SELECT
                o.*,
                tor.Libelle  AS TypeOrganisationLibelle,
                cor.Libelle  AS CategorieOrganisationLibelle,
                sto.Libelle  AS StatutOrganisationLibelle,
                sec.Libelle  AS SecteurActiviteLibelle,
                adr.Rue, adr.BoitePostale, adr.Longitude, adr.Latitude,
                qua.Nom      AS NomQuartier,
                vil.Nom      AS NomVille,
                com.Nom      AS NomCommune,
                dep.Nom      AS NomDepartement,
                reg.Nom      AS NomRegion,
                pay.Nom      AS NomPays, pay.CodeISO2 AS CodeISO2Pays
            FROM gpotb015 o
            LEFT JOIN gpotb011 tor ON tor.CodeTypeOrganisation      = o.CodeTypeOrganisation
            LEFT JOIN gpotb012 cor ON cor.CodeCategorieOrganisation = o.CodeCategorieOrganisation
            LEFT JOIN gpotb013 sto ON sto.CodeStatutOrganisation    = o.CodeStatutOrganisation
            LEFT JOIN gpotb014 sec ON sec.CodeSecteurActivite       = o.CodeSecteurActivite
            LEFT JOIN gpotb007 adr ON adr.CodeAdresse               = o.CodeAdresse
            LEFT JOIN gpotb006 qua ON qua.CodeQuartier              = adr.CodeQuartier
            LEFT JOIN gpotb005 vil ON vil.CodeVille                 = qua.CodeVille
            LEFT JOIN gpotb004 com ON com.CodeCommune               = vil.CodeCommune
            LEFT JOIN gpotb003 dep ON dep.CodeDepartement           = com.CodeDepartement
            LEFT JOIN gpotb002 reg ON reg.CodeRegion                = dep.CodeRegion
            LEFT JOIN gpotb001 pay ON pay.CodePays                  = reg.CodePays
            WHERE o.CodeOrganisation = :code
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => $code]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Retourne les organisations filtrées par statut.
     */
    public function findByStatut(string $statut): array
    {
        return $this->findBy('CodeStatutOrganisation', $statut);
    }

    /**
     * Retourne les organisations d'un pays donné via la chaîne géographique.
     */
    public function findByPays(string $codePays): array
    {
        $sql = "
            SELECT DISTINCT o.*
            FROM gpotb015 o
            LEFT JOIN gpotb007 adr ON adr.CodeAdresse     = o.CodeAdresse
            LEFT JOIN gpotb006 qua ON qua.CodeQuartier    = adr.CodeQuartier
            LEFT JOIN gpotb005 vil ON vil.CodeVille       = qua.CodeVille
            LEFT JOIN gpotb004 com ON com.CodeCommune     = vil.CodeCommune
            LEFT JOIN gpotb003 dep ON dep.CodeDepartement = com.CodeDepartement
            LEFT JOIN gpotb002 reg ON reg.CodeRegion      = dep.CodeRegion
            LEFT JOIN gpotb001 pay ON pay.CodePays        = reg.CodePays
            WHERE pay.CodePays = :pays
            AND   o.Actif = 1
        ";
        return $this->rawQuery($sql, [':pays' => $codePays]);
    }

    /**
     * Retourne les statistiques d'une organisation :
     * - Nombre de membres actifs
     * - Total cotisations perçues
     * - Total décaissements effectués
     * - Nombre d'opportunités ouvertes
     */
    public function getStats(string $codeOrg): array
    {
        // Membres actifs
        $stmtM = $this->db->prepare("
            SELECT COUNT(*) AS nb_membres
            FROM gpotb032
            WHERE CodeOrganisation = :org AND Actif = 1
        ");
        $stmtM->execute([':org' => $codeOrg]);
        $membres = (int) $stmtM->fetch(PDO::FETCH_ASSOC)['nb_membres'];

        // Total cotisations perçues
        $stmtC = $this->db->prepare("
            SELECT COALESCE(SUM(pc.MontantPaye), 0) AS total_cotisations
            FROM gpotb047 pc
            INNER JOIN gpotb046 co ON co.CodeCotisation = pc.CodeCotisation
            WHERE co.CodeOrganisation = :org
        ");
        $stmtC->execute([':org' => $codeOrg]);
        $totalCot = (float) $stmtC->fetch(PDO::FETCH_ASSOC)['total_cotisations'];

        // Total décaissements effectués
        $stmtD = $this->db->prepare("
            SELECT COALESCE(SUM(d.Montant), 0) AS total_decaissements
            FROM gpotb056 d
            INNER JOIN gpotb054 dd ON dd.CodeDemandeDecaissement = d.CodeDemandeDecaissement
            WHERE dd.CodeOrganisation = :org
        ");
        $stmtD->execute([':org' => $codeOrg]);
        $totalDec = (float) $stmtD->fetch(PDO::FETCH_ASSOC)['total_decaissements'];

        // Opportunités ouvertes
        $stmtO = $this->db->prepare("
            SELECT COUNT(*) AS nb_opportunites
            FROM gpotb063
            WHERE CodeOrganisation = :org AND Statut = 'OUVERTE'
        ");
        $stmtO->execute([':org' => $codeOrg]);
        $opps = (int) $stmtO->fetch(PDO::FETCH_ASSOC)['nb_opportunites'];

        return [
            'nb_membres'          => $membres,
            'total_cotisations'   => $totalCot,
            'total_decaissements' => $totalDec,
            'nb_opportunites'     => $opps,
        ];
    }

    /**
     * Retourne les statistiques globales (tous pays, toutes organisations) pour l'admin.
     */
    public function getStatsGlobales(): array
    {
        $sql = "
            SELECT
                pay.Nom AS NomPays,
                pay.CodeISO2,
                COUNT(DISTINCT o.CodeOrganisation) AS nb_organisations,
                COUNT(DISTINCT m.CodeMembre)        AS nb_membres
            FROM gpotb015 o
            LEFT JOIN gpotb007 adr ON adr.CodeAdresse     = o.CodeAdresse
            LEFT JOIN gpotb006 qua ON qua.CodeQuartier    = adr.CodeQuartier
            LEFT JOIN gpotb005 vil ON vil.CodeVille       = qua.CodeVille
            LEFT JOIN gpotb004 com ON com.CodeCommune     = vil.CodeCommune
            LEFT JOIN gpotb003 dep ON dep.CodeDepartement = com.CodeDepartement
            LEFT JOIN gpotb002 reg ON reg.CodeRegion      = dep.CodeRegion
            LEFT JOIN gpotb001 pay ON pay.CodePays        = reg.CodePays
            LEFT JOIN gpotb032 m   ON m.CodeOrganisation  = o.CodeOrganisation AND m.Actif = 1
            WHERE o.Actif = 1
            GROUP BY pay.CodePays, pay.Nom, pay.CodeISO2
            ORDER BY nb_organisations DESC
        ";

        return $this->rawQuery($sql);
    }
}
