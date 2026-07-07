<?php
/* OMUTASS - OrganisationController.php - GPOBE04 - CRUD organisations */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';
require_once __DIR__ . '/../models/OrganisationModel.php';

class OrganisationController
{
    private OrganisationModel $model;
    private PDO $db;

    public function __construct()
    {
        $this->db    = Database::getInstance();
        $this->model = new OrganisationModel();
    }

    // ──────────────────────────────────────────────
    // GET /api/organisations
    // ──────────────────────────────────────────────

    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $page    = max(1, (int) ($_GET['page']    ?? 1));
        $perPage = min((int) ($_GET['per_page'] ?? 20), 100);
        $statut  = $_GET['statut'] ?? null;

        // L'admin voit tout ; le représentant voit uniquement son organisation
        if (!empty($user['code_organisation'])) {
            $org = $this->model->findWithDetails($user['code_organisation']);
            if (!$org) {
                Response::notFound('Organisation introuvable.');
            }
            $stats = $this->model->getStats($user['code_organisation']);
            $org['stats'] = $stats;
            Response::success([$org], 'Organisation récupérée.');
        }

        $conditions = [];
        if ($statut) {
            $conditions['CodeStatutOrganisation'] = $statut;
        }

        $result = $this->model->paginate($page, $perPage, $conditions, 'Nom ASC');
        Response::paginate($result['data'], $result['total'], $page, $perPage);
    }

    // ──────────────────────────────────────────────
    // GET /api/organisations/reference
    // ──────────────────────────────────────────────

    public function reference(): void
    {
        $types = $this->db->query("SELECT * FROM gpotb011 WHERE Actif = 1 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC);
        $cats  = $this->db->query("SELECT * FROM gpotb012 WHERE Actif = 1 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC);
        $stats = $this->db->query("SELECT * FROM gpotb013 WHERE Actif = 1 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC);
        $sects = $this->db->query("SELECT * FROM gpotb014 WHERE Actif = 1 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC);
        $pays  = $this->db->query("SELECT * FROM gpotb001 WHERE Actif = 1 ORDER BY Nom")->fetchAll(PDO::FETCH_ASSOC);

        Response::success([
            'types_organisation'      => $types,
            'categories_organisation' => $cats,
            'statuts_organisation'    => $stats,
            'secteurs_activite'       => $sects,
            'pays'                    => $pays,
        ]);
    }

    // ──────────────────────────────────────────────
    // GET /api/organisations/{code}
    // ──────────────────────────────────────────────

    public function show(string $code): void
    {
        Auth::requireAuth();

        $org = $this->model->findWithDetails($code);
        if (!$org) {
            Response::notFound('Organisation introuvable.');
        }
        $org['stats'] = $this->model->getStats($code);

        Response::success($org);
    }

    // ──────────────────────────────────────────────
    // POST /api/organisations
    // ──────────────────────────────────────────────

    public function store(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $errors = $this->validateOrganisation($input);
        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        // Récupérer le statut initial "EN_ATTENTE" (ou premier statut disponible)
        $stmtStat = $this->db->prepare("
            SELECT CodeStatutOrganisation FROM gpotb013 WHERE Libelle LIKE '%ATTENTE%' LIMIT 1
        ");
        $stmtStat->execute();
        $statutInitial = $stmtStat->fetchColumn();

        $data = [
            'CodeTypeOrganisation'      => $input['CodeTypeOrganisation'],
            'CodeCategorieOrganisation' => $input['CodeCategorieOrganisation'] ?? null,
            'CodeStatutOrganisation'    => $statutInitial ?: null,
            'CodeSecteurActivite'       => $input['CodeSecteurActivite'] ?? null,
            'CodeAdresse'               => $input['CodeAdresse'] ?? null,
            'Nom'                       => $input['Nom'],
            'Sigle'                     => $input['Sigle'] ?? null,
            'NumeroRecepisse'           => $input['NumeroRecepisse'] ?? null,
            'NumeroFiscal'              => $input['NumeroFiscal'] ?? null,
            'Telephone'                 => $input['Telephone'] ?? null,
            'Email'                     => $input['Email'] ?? null,
            'SiteWeb'                   => $input['SiteWeb'] ?? null,
            'DateCreation'              => $input['DateCreation'] ?? date('Y-m-d'),
            'Description'               => $input['Description'] ?? null,
            'Actif'                     => 1,
        ];

        $code = $this->model->create($data);

        Audit::log($user['code_utilisateur'], 'ORGANISATION', 'CREATION', null, $data, $this->db);
        Audit::logPisteAudit($user['code_utilisateur'], 'gpotb015', $code, 'INSERT', null, $data, $this->db);

        $org = $this->model->findWithDetails($code);
        Response::success($org, 'Organisation créée avec succès.', 201);
    }

    // ──────────────────────────────────────────────
    // PUT /api/organisations/{code}
    // ──────────────────────────────────────────────

    public function update(string $code): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $org = $this->model->findById($code);
        if (!$org) {
            Response::notFound('Organisation introuvable.');
        }

        $input = Security::sanitize($this->getJsonInput());

        $champs = ['Nom','Sigle','NumeroRecepisse','NumeroFiscal','Telephone','Email','SiteWeb','Description',
                   'CodeTypeOrganisation','CodeCategorieOrganisation','CodeSecteurActivite','CodeAdresse'];
        $data   = [];
        foreach ($champs as $champ) {
            if (array_key_exists($champ, $input)) {
                $data[$champ] = $input[$champ];
            }
        }

        if (empty($data)) {
            Response::error('Aucune donnée à mettre à jour.', 400);
        }

        $this->model->update($code, $data);
        Audit::log($user['code_utilisateur'], 'ORGANISATION', 'MODIFICATION', $org, $data, $this->db);
        Audit::logPisteAudit($user['code_utilisateur'], 'gpotb015', $code, 'UPDATE', $org, $data, $this->db);

        Response::success($this->model->findWithDetails($code), 'Organisation modifiée avec succès.');
    }

    // ──────────────────────────────────────────────
    // PUT /api/organisations/{code}/statut
    // ──────────────────────────────────────────────

    public function updateStatut(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        $org = $this->model->findById($code);
        if (!$org) {
            Response::notFound('Organisation introuvable.');
        }

        $newStatutCode = Security::sanitize($input['CodeStatutOrganisation'] ?? '');
        if (empty($newStatutCode)) {
            Response::error('Le nouveau statut est obligatoire.', 400);
        }

        $ancien = $org['CodeStatutOrganisation'];
        $this->model->update($code, ['CodeStatutOrganisation' => $newStatutCode]);

        Audit::log($user['code_utilisateur'], 'ORGANISATION', 'CHANGEMENT_STATUT',
            ['statut' => $ancien], ['statut' => $newStatutCode], $this->db);

        Response::success(null, 'Statut de l\'organisation mis à jour.');
    }

    // ──────────────────────────────────────────────
    // DELETE /api/organisations/{code}
    // ──────────────────────────────────────────────

    public function destroy(string $code): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $org = $this->model->findById($code);
        if (!$org) {
            Response::notFound('Organisation introuvable.');
        }

        $this->model->softDelete($code);
        Audit::log($user['code_utilisateur'], 'ORGANISATION', 'SUPPRESSION', $org, null, $this->db);

        Response::success(null, 'Organisation désactivée avec succès.');
    }

    // ──────────────────────────────────────────────
    // Validation
    // ──────────────────────────────────────────────

    private function validateOrganisation(array $input): array
    {
        $errors = [];
        if (empty($input['Nom'])) {
            $errors[] = 'Le nom de l\'organisation est obligatoire.';
        }
        if (empty($input['CodeTypeOrganisation'])) {
            $errors[] = 'Le type d\'organisation est obligatoire.';
        }
        if (!empty($input['Email']) && !Security::validateEmail($input['Email'])) {
            $errors[] = 'L\'adresse e-mail est invalide.';
        }
        if (!empty($input['Telephone']) && !Security::validatePhone($input['Telephone'])) {
            $errors[] = 'Le numéro de téléphone est invalide.';
        }
        return $errors;
    }

    private function getJsonInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
