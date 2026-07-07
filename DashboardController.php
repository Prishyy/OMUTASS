<?php
/* OMUTASS - DashboardController.php - GPOBE02 - Tableaux de bord admin et organisation */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../models/OrganisationModel.php';
require_once __DIR__ . '/../models/CotisationModel.php';
require_once __DIR__ . '/../models/DecaissementModel.php';
require_once __DIR__ . '/../models/OpportuniteModel.php';

class DashboardController
{
    private PDO $db;
    private OrganisationModel $orgModel;
    private CotisationModel   $cotModel;
    private DecaissementModel $decModel;
    private OpportuniteModel  $oppModel;

    public function __construct()
    {
        $this->db       = Database::getInstance();
        $this->orgModel = new OrganisationModel();
        $this->cotModel = new CotisationModel();
        $this->decModel = new DecaissementModel();
        $this->oppModel = new OpportuniteModel();
    }

    // ──────────────────────────────────────────────
    // GET /api/dashboard/admin
    // ──────────────────────────────────────────────

    /**
     * Statistiques globales pour l'administrateur plateforme.
     */
    public function admin(): void
    {
        Auth::requireAuth();

        // Répartition organisations par pays
        $parPays = $this->orgModel->getStatsGlobales();

        // Totaux globaux
        $stmtOrg = $this->db->prepare("SELECT COUNT(*) AS nb FROM gpotb015 WHERE Actif = 1");
        $stmtOrg->execute();
        $nbOrganisations = (int) $stmtOrg->fetch(PDO::FETCH_ASSOC)['nb'];

        $stmtMbr = $this->db->prepare("SELECT COUNT(*) AS nb FROM gpotb032 WHERE Actif = 1");
        $stmtMbr->execute();
        $nbMembres = (int) $stmtMbr->fetch(PDO::FETCH_ASSOC)['nb'];

        $stmtCot = $this->db->prepare("SELECT COALESCE(SUM(MontantPaye), 0) AS total FROM gpotb047");
        $stmtCot->execute();
        $totalCotisations = (float) $stmtCot->fetch(PDO::FETCH_ASSOC)['total'];

        $stmtDec = $this->db->prepare("SELECT COALESCE(SUM(Montant), 0) AS total FROM gpotb056");
        $stmtDec->execute();
        $totalDecaissements = (float) $stmtDec->fetch(PDO::FETCH_ASSOC)['total'];

        $stmtOpp = $this->db->prepare("SELECT COUNT(*) AS nb FROM gpotb063 WHERE Statut = 'OUVERTE'");
        $stmtOpp->execute();
        $nbOpportunites = (int) $stmtOpp->fetch(PDO::FETCH_ASSOC)['nb'];

        // Nouvelles inscriptions (30 derniers jours)
        $stmtNew = $this->db->prepare("
            SELECT COUNT(*) AS nb FROM gpotb015
            WHERE Actif = 1 AND DateCreation >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        $stmtNew->execute();
        $nbNouvellesOrgs = (int) $stmtNew->fetch(PDO::FETCH_ASSOC)['nb'];

        // Dernières organisations inscrites
        $stmtLast = $this->db->prepare("
            SELECT o.CodeOrganisation, o.Nom, o.Sigle, o.DateCreation,
                   sto.Libelle AS Statut
            FROM gpotb015 o
            LEFT JOIN gpotb013 sto ON sto.CodeStatutOrganisation = o.CodeStatutOrganisation
            WHERE o.Actif = 1
            ORDER BY o.DateCreation DESC
            LIMIT 5
        ");
        $stmtLast->execute();
        $dernieresOrgs = $stmtLast->fetchAll(PDO::FETCH_ASSOC);

        Response::success([
            'totaux' => [
                'nb_organisations'   => $nbOrganisations,
                'nb_membres'         => $nbMembres,
                'total_cotisations'  => $totalCotisations,
                'total_decaissements'=> $totalDecaissements,
                'nb_opportunites'    => $nbOpportunites,
                'nouvelles_orgs_30j' => $nbNouvellesOrgs,
            ],
            'repartition_par_pays' => $parPays,
            'dernieres_organisations' => $dernieresOrgs,
        ]);
    }

    // ──────────────────────────────────────────────
    // GET /api/dashboard/organisation/{code}
    // ──────────────────────────────────────────────

    /**
     * Statistiques détaillées pour une organisation spécifique.
     */
    public function organisation(string $codeOrg): void
    {
        Auth::requireAuth();

        // Vérifier que l'utilisateur peut voir cette organisation
        $currentUser = Auth::getUser();
        $userOrg     = $currentUser['code_organisation'];
        if ($userOrg && $userOrg !== $codeOrg) {
            Response::forbidden("Vous n'avez pas accès à cette organisation.");
        }

        $statsOrg = $this->orgModel->getStats($codeOrg);
        $statsCot = $this->cotModel->getStats($codeOrg);
        $statsDec = $this->decModel->getStats($codeOrg);
        $statsOpp = $this->oppModel->getStats($codeOrg);

        // Évolution mensuelle des cotisations (12 derniers mois)
        $stmtEvol = $this->db->prepare("
            SELECT
                DATE_FORMAT(pc.DatePaiement, '%Y-%m') AS mois,
                SUM(pc.MontantPaye) AS total
            FROM gpotb047 pc
            INNER JOIN gpotb046 c ON c.CodeCotisation = pc.CodeCotisation
            WHERE c.CodeOrganisation = :org
            AND   pc.DatePaiement >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY mois
            ORDER BY mois ASC
        ");
        $stmtEvol->execute([':org' => $codeOrg]);
        $evolutionCotisations = $stmtEvol->fetchAll(PDO::FETCH_ASSOC);

        // Membres récents (5 derniers)
        $stmtMbr = $this->db->prepare("
            SELECT m.CodeMembre, m.Nom, m.Prenoms, m.DateAdhesion,
                   stm.Libelle AS Statut
            FROM gpotb032 m
            LEFT JOIN gpotb042 stm ON stm.CodeStatutMembre = m.CodeStatutMembre
            WHERE m.CodeOrganisation = :org AND m.Actif = 1
            ORDER BY m.DateAdhesion DESC
            LIMIT 5
        ");
        $stmtMbr->execute([':org' => $codeOrg]);
        $derniersМembres = $stmtMbr->fetchAll(PDO::FETCH_ASSOC);

        // Demandes de décaissement en attente
        $stmtDem = $this->db->prepare("
            SELECT dd.CodeDemandeDecaissement, dd.Objet, dd.MontantDemande, dd.DateDemande
            FROM gpotb054 dd
            WHERE dd.CodeOrganisation = :org AND dd.Statut = 'EN_ATTENTE'
            ORDER BY dd.DateDemande ASC
            LIMIT 5
        ");
        $stmtDem->execute([':org' => $codeOrg]);
        $demandesEnAttente = $stmtDem->fetchAll(PDO::FETCH_ASSOC);

        Response::success([
            'organisation'         => $statsOrg,
            'cotisations'          => $statsCot,
            'decaissements'        => $statsDec,
            'opportunites'         => $statsOpp,
            'evolution_cotisations'=> $evolutionCotisations,
            'derniers_membres'     => $derniersМembres,
            'demandes_en_attente'  => $demandesEnAttente,
        ]);
    }
}
