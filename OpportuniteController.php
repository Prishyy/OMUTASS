<?php
/* OMUTASS - OpportuniteController.php - GPOBE08 - Gestion des opportunités et candidatures */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';
require_once __DIR__ . '/../models/OpportuniteModel.php';

class OpportuniteController
{
    private OpportuniteModel $model;
    private PDO $db;

    public function __construct()
    {
        $this->db    = Database::getInstance();
        $this->model = new OpportuniteModel();
    }

    // ──────────────────────────────────────────────
    // GET /api/opportunites
    // ──────────────────────────────────────────────

    public function index(): void
    {
        Auth::requireAuth();

        $filters = [
            'domaine'    => $_GET['domaine']    ?? null,
            'type'       => $_GET['type']       ?? null,
            'statut'     => $_GET['statut']     ?? null,
            'recherche'  => $_GET['recherche']  ?? null,
        ];

        // Si un code organisation est fourni, filtrer par organisation
        $codeOrg = $_GET['organisation'] ?? null;
        if ($codeOrg) {
            $opportunites = $this->model->findByOrganisation($codeOrg);
        } else {
            $opportunites = $this->model->findActive($filters);
        }

        Response::success($opportunites);
    }

    // ──────────────────────────────────────────────
    // GET /api/opportunites/{code}
    // ──────────────────────────────────────────────

    public function show(string $code): void
    {
        Auth::requireAuth();

        $opp = $this->model->findById($code);
        if (!$opp) {
            Response::notFound('Opportunité introuvable.');
        }

        $opp['candidatures'] = $this->model->getCandidatures($code);
        Response::success($opp);
    }

    // ──────────────────────────────────────────────
    // POST /api/opportunites
    // ──────────────────────────────────────────────

    public function store(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $errors = [];
        if (empty($input['Titre']))                   $errors[] = 'Le titre est obligatoire.';
        if (empty($input['CodeTypeOpportunite']))      $errors[] = 'Le type est obligatoire.';
        if (empty($input['CodeDomaineOpportunite']))   $errors[] = 'Le domaine est obligatoire.';

        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        $codeOrg = $input['CodeOrganisation'] ?? $user['code_organisation'];

        $data = [
            'CodeOrganisation'      => $codeOrg,
            'CodeTypeOpportunite'   => $input['CodeTypeOpportunite'],
            'CodeDomaineOpportunite'=> $input['CodeDomaineOpportunite'],
            'Titre'                 => $input['Titre'],
            'Description'           => $input['Description'] ?? null,
            'DatePublication'       => date('Y-m-d H:i:s'),
            'DateLimite'            => $input['DateLimite'] ?? null,
            'Lieu'                  => $input['Lieu'] ?? null,
            'Statut'                => 'OUVERTE',
        ];

        $codeOpp = $this->model->create($data);
        Audit::log($user['code_utilisateur'], 'OPPORTUNITE', 'CREATION', null, $data, $this->db);

        Response::success($this->model->findById($codeOpp), 'Opportunité publiée.', 201);
    }

    // ──────────────────────────────────────────────
    // PUT /api/opportunites/{code}
    // ──────────────────────────────────────────────

    public function update(string $code): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $opp = $this->model->findById($code);
        if (!$opp) {
            Response::notFound('Opportunité introuvable.');
        }

        $input  = Security::sanitize($this->getJsonInput());
        $champs = ['Titre','Description','DateLimite','Lieu','CodeTypeOpportunite','CodeDomaineOpportunite'];
        $data   = [];
        foreach ($champs as $champ) {
            if (array_key_exists($champ, $input)) {
                $data[$champ] = $input[$champ];
            }
        }

        $this->model->update($code, $data);
        Audit::log($user['code_utilisateur'], 'OPPORTUNITE', 'MODIFICATION', $opp, $data, $this->db);

        Response::success($this->model->findById($code), 'Opportunité modifiée.');
    }

    // ──────────────────────────────────────────────
    // PUT /api/opportunites/{code}/statut
    // ──────────────────────────────────────────────

    public function updateStatut(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        $opp = $this->model->findById($code);
        if (!$opp) {
            Response::notFound('Opportunité introuvable.');
        }

        $statut = strtoupper(Security::sanitize($input['Statut'] ?? ''));
        if (!in_array($statut, ['OUVERTE', 'FERMEE', 'ANNULEE'], true)) {
            Response::error('Statut invalide. Valeurs acceptées : OUVERTE, FERMEE, ANNULEE.', 400);
        }

        $this->model->update($code, ['Statut' => $statut]);
        Audit::log($user['code_utilisateur'], 'OPPORTUNITE', 'CHANGEMENT_STATUT',
            ['Statut' => $opp['Statut']], ['Statut' => $statut], $this->db);

        Response::success(null, 'Statut mis à jour : ' . $statut);
    }

    // ──────────────────────────────────────────────
    // POST /api/opportunites/{code}/candidatures
    // ──────────────────────────────────────────────

    public function postuler(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $opp = $this->model->findById($code);
        if (!$opp) {
            Response::notFound('Opportunité introuvable.');
        }
        if ($opp['Statut'] !== 'OUVERTE') {
            Response::error('Cette opportunité n\'est plus ouverte aux candidatures.', 400);
        }

        // Date limite dépassée ?
        if (!empty($opp['DateLimite']) && strtotime($opp['DateLimite']) < time()) {
            Response::error('La date limite de candidature est dépassée.', 400);
        }

        if (empty($input['CodeMembre'])) {
            Response::error('Le code membre est obligatoire.', 400);
        }

        // Récupérer les infos du membre
        $stmtM = $this->db->prepare("SELECT Nom, Prenoms, Telephone, Email FROM gpotb032 WHERE CodeMembre = :m LIMIT 1");
        $stmtM->execute([':m' => $input['CodeMembre']]);
        $membre = $stmtM->fetch(PDO::FETCH_ASSOC);

        if (!$membre) {
            Response::error('Membre introuvable.', 404);
        }

        $data = array_merge($membre, [
            'CodeMembre'  => $input['CodeMembre'],
            'Motivation'  => $input['Motivation'] ?? null,
            'Observation' => $input['Observation'] ?? null,
        ]);

        try {
            $result = $this->model->postuler($code, $data);
            Audit::log($user['code_utilisateur'], 'OPPORTUNITE', 'CANDIDATURE', null, $data, $this->db);
            Response::success($result, 'Candidature enregistrée.', 201);
        } catch (RuntimeException $e) {
            Response::error($e->getMessage(), 400);
        }
    }

    // ──────────────────────────────────────────────
    // PUT /api/opportunites/{code}/candidatures/{codeCandidature}
    // ──────────────────────────────────────────────

    public function updateCandidature(string $codeOpp, string $codeCandidature): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        $stmt = $this->db->prepare("
            SELECT * FROM gpotb065 WHERE CodeCandidature = :code AND CodeOpportunite = :opp LIMIT 1
        ");
        $stmt->execute([':code' => $codeCandidature, ':opp' => $codeOpp]);
        $candidature = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$candidature) {
            Response::notFound('Candidature introuvable.');
        }

        $codeStatut  = Security::sanitize($input['CodeStatutCandidature'] ?? '');
        $observation = Security::sanitize($input['Observation'] ?? '');

        if (empty($codeStatut)) {
            Response::error('Le nouveau statut est obligatoire.', 400);
        }

        $stmt2 = $this->db->prepare("
            UPDATE gpotb065
            SET CodeStatutCandidature = :statut, Observation = :obs
            WHERE CodeCandidature = :code
        ");
        $stmt2->execute([':statut' => $codeStatut, ':obs' => $observation, ':code' => $codeCandidature]);

        Audit::log($user['code_utilisateur'], 'OPPORTUNITE', 'STATUT_CANDIDATURE',
            ['statut' => $candidature['CodeStatutCandidature']],
            ['statut' => $codeStatut], $this->db);

        Response::success(null, 'Statut de la candidature mis à jour.');
    }

    private function getJsonInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
