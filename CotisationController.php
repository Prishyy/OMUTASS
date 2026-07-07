<?php
/* OMUTASS - CotisationController.php - GPOBE06 - CRUD cotisations et paiements */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';
require_once __DIR__ . '/../models/CotisationModel.php';

class CotisationController
{
    private CotisationModel $model;
    private PDO $db;

    public function __construct()
    {
        $this->db    = Database::getInstance();
        $this->model = new CotisationModel();
    }

    // ──────────────────────────────────────────────
    // GET /api/cotisations
    // ──────────────────────────────────────────────

    public function index(): void
    {
        Auth::requireAuth();
        $user    = Auth::getUser();
        $codeOrg = $user['code_organisation'] ?? ($_GET['organisation'] ?? null);

        if (!$codeOrg) {
            Response::error('Le code organisation est requis.', 400);
        }

        $cotisations = $this->model->findByOrganisation($codeOrg);
        Response::success($cotisations);
    }

    // ──────────────────────────────────────────────
    // GET /api/cotisations/stats
    // ──────────────────────────────────────────────

    public function stats(): void
    {
        Auth::requireAuth();
        $user    = Auth::getUser();
        $codeOrg = $user['code_organisation'] ?? ($_GET['organisation'] ?? null);

        if (!$codeOrg) {
            Response::error('Le code organisation est requis.', 400);
        }

        Response::success($this->model->getStats($codeOrg));
    }

    // ──────────────────────────────────────────────
    // GET /api/cotisations/{code}
    // ──────────────────────────────────────────────

    public function show(string $code): void
    {
        Auth::requireAuth();

        $cotisation = $this->model->findById($code);
        if (!$cotisation) {
            Response::notFound('Cotisation introuvable.');
        }

        $cotisation['paiements'] = $this->model->getPaiements($code);
        Response::success($cotisation);
    }

    // ──────────────────────────────────────────────
    // POST /api/cotisations
    // ──────────────────────────────────────────────

    public function store(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $errors = [];
        if (empty($input['Libelle']))          $errors[] = 'Le libellé est obligatoire.';
        if (empty($input['CodeTypeCotisation'])) $errors[] = 'Le type de cotisation est obligatoire.';
        if (!isset($input['Montant']))         $errors[] = 'Le montant est obligatoire.';

        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        $codeOrg = $input['CodeOrganisation'] ?? $user['code_organisation'];

        $data = [
            'CodeOrganisation'  => $codeOrg,
            'CodeTypeCotisation'=> $input['CodeTypeCotisation'],
            'Libelle'           => $input['Libelle'],
            'Montant'           => (float) $input['Montant'],
            'DateDebut'         => $input['DateDebut'] ?? date('Y-m-d'),
            'DateFin'           => $input['DateFin'] ?? null,
            'DateLimitePaiement'=> $input['DateLimitePaiement'] ?? null,
            'Observation'       => $input['Observation'] ?? null,
            'Statut'            => 'ACTIVE',
        ];

        $codeCot = $this->model->create($data);
        Audit::log($user['code_utilisateur'], 'COTISATION', 'CREATION', null, $data, $this->db);

        Response::success($this->model->findById($codeCot), 'Cotisation créée avec succès.', 201);
    }

    // ──────────────────────────────────────────────
    // PUT /api/cotisations/{code}
    // ──────────────────────────────────────────────

    public function update(string $code): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $cotisation = $this->model->findById($code);
        if (!$cotisation) {
            Response::notFound('Cotisation introuvable.');
        }

        $input  = Security::sanitize($this->getJsonInput());
        $champs = ['Libelle','Montant','DateDebut','DateFin','DateLimitePaiement','Observation','Statut'];
        $data   = [];
        foreach ($champs as $champ) {
            if (array_key_exists($champ, $input)) {
                $data[$champ] = $input[$champ];
            }
        }

        $this->model->update($code, $data);
        Audit::log($user['code_utilisateur'], 'COTISATION', 'MODIFICATION', $cotisation, $data, $this->db);

        Response::success($this->model->findById($code), 'Cotisation modifiée.');
    }

    // ──────────────────────────────────────────────
    // GET /api/cotisations/{code}/paiements
    // ──────────────────────────────────────────────

    public function paiements(string $code): void
    {
        Auth::requireAuth();

        if (!$this->model->findById($code)) {
            Response::notFound('Cotisation introuvable.');
        }

        Response::success($this->model->getPaiements($code));
    }

    // ──────────────────────────────────────────────
    // POST /api/cotisations/{code}/paiements
    // ──────────────────────────────────────────────

    public function addPaiement(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $cotisation = $this->model->findById($code);
        if (!$cotisation) {
            Response::notFound('Cotisation introuvable.');
        }

        $errors = [];
        if (empty($input['CodeMembre']))  $errors[] = 'Le membre est obligatoire.';
        if (!isset($input['MontantPaye'])) $errors[] = 'Le montant est obligatoire.';

        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        $data = array_merge($input, [
            'CodeCotisation'  => $code,
            'CodeUtilisateur' => $user['code_utilisateur'],
        ]);

        $result = $this->model->addPaiement($data);
        Audit::log($user['code_utilisateur'], 'COTISATION', 'PAIEMENT', null, $data, $this->db);

        Response::success($result, 'Paiement enregistré. Reçu généré : ' . $result['numeroRecu'], 201);
    }

    // ──────────────────────────────────────────────
    // GET /api/cotisations/{code}/retardataires
    // ──────────────────────────────────────────────

    public function retardataires(string $code): void
    {
        Auth::requireAuth();

        if (!$this->model->findById($code)) {
            Response::notFound('Cotisation introuvable.');
        }

        Response::success($this->model->getRetardataires($code));
    }

    private function getJsonInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
