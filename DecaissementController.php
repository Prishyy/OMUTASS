<?php
/* OMUTASS - DecaissementController.php - GPOBE07 - Gestion des demandes et décaissements */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';
require_once __DIR__ . '/../models/DecaissementModel.php';

class DecaissementController
{
    private DecaissementModel $model;
    private PDO $db;

    public function __construct()
    {
        $this->db    = Database::getInstance();
        $this->model = new DecaissementModel();
    }

    // ──────────────────────────────────────────────
    // GET /api/decaissements
    // ──────────────────────────────────────────────

    public function index(): void
    {
        Auth::requireAuth();
        $user    = Auth::getUser();
        $codeOrg = $user['code_organisation'] ?? ($_GET['organisation'] ?? null);
        $statut  = $_GET['statut'] ?? null;

        if (!$codeOrg) {
            Response::error('Le code organisation est requis.', 400);
        }

        Response::success($this->model->findByOrganisation($codeOrg, $statut));
    }

    // ──────────────────────────────────────────────
    // GET /api/decaissements/stats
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
    // GET /api/decaissements/{code}
    // ──────────────────────────────────────────────

    public function show(string $code): void
    {
        Auth::requireAuth();

        $demande = $this->model->findWithDetails($code);
        if (!$demande) {
            Response::notFound('Demande de décaissement introuvable.');
        }

        Response::success($demande);
    }

    // ──────────────────────────────────────────────
    // POST /api/decaissements
    // ──────────────────────────────────────────────

    public function store(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $errors = [];
        if (empty($input['Objet']))               $errors[] = 'L\'objet est obligatoire.';
        if (!isset($input['MontantDemande']))      $errors[] = 'Le montant est obligatoire.';
        if (empty($input['CodeTypeDecaissement'])) $errors[] = 'Le type de décaissement est obligatoire.';

        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        $codeOrg = $input['CodeOrganisation'] ?? $user['code_organisation'];

        // Créer ou récupérer le bénéficiaire décaissement
        $codeBenef = $input['CodeBeneficiaireDecaissement'] ?? null;
        if (!$codeBenef && !empty($input['NomBeneficiaire'])) {
            $codeBenef = CodeGenerator::generate('gpotb058', 'BND', $this->db);
            $stmt = $this->db->prepare("
                INSERT INTO gpotb058
                    (CodeBeneficiaireDecaissement, CodeMembre, NomBeneficiaire, Telephone, Email, Adresse)
                VALUES (:code, :membre, :nom, :tel, :email, :adresse)
            ");
            $stmt->execute([
                ':code'   => $codeBenef,
                ':membre' => $input['CodeMembre'] ?? null,
                ':nom'    => $input['NomBeneficiaire'],
                ':tel'    => $input['TelBeneficiaire'] ?? null,
                ':email'  => $input['EmailBeneficiaire'] ?? null,
                ':adresse'=> $input['AdrBeneficiaire'] ?? null,
            ]);
        }

        $data = [
            'CodeOrganisation'            => $codeOrg,
            'CodeBeneficiaireDecaissement'=> $codeBenef,
            'CodeTypeDecaissement'        => $input['CodeTypeDecaissement'],
            'Objet'                       => $input['Objet'],
            'MontantDemande'              => (float) $input['MontantDemande'],
            'DateDemande'                 => date('Y-m-d'),
            'Motif'                       => $input['Motif'] ?? null,
            'Statut'                      => 'EN_ATTENTE',
        ];

        $codeDemande = $this->model->create($data);
        Audit::log($user['code_utilisateur'], 'DECAISSEMENT', 'DEMANDE_CREATION', null, $data, $this->db);

        Response::success($this->model->findWithDetails($codeDemande), 'Demande soumise avec succès.', 201);
    }

    // ──────────────────────────────────────────────
    // PUT /api/decaissements/{code}/valider
    // ──────────────────────────────────────────────

    public function valider(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        $demande = $this->model->findById($code);
        if (!$demande) {
            Response::notFound('Demande introuvable.');
        }
        if ($demande['Statut'] !== 'EN_ATTENTE') {
            Response::error('Cette demande ne peut plus être traitée (statut : ' . $demande['Statut'] . ').', 400);
        }

        $decision    = strtoupper(Security::sanitize($input['Decision'] ?? ''));
        $observation = Security::sanitize($input['Observation'] ?? '');

        if (!in_array($decision, ['VALIDEE', 'REJETEE'], true)) {
            Response::error('La décision doit être VALIDEE ou REJETEE.', 400);
        }

        $codeValidation = $this->model->valider($code, $user['code_utilisateur'], $decision, $observation);
        Audit::log($user['code_utilisateur'], 'DECAISSEMENT', 'VALIDATION_' . $decision,
            ['statut' => 'EN_ATTENTE'], ['statut' => $decision, 'observation' => $observation], $this->db);

        Response::success(['CodeValidationDecaissement' => $codeValidation],
            'Décision enregistrée : ' . $decision);
    }

    // ──────────────────────────────────────────────
    // POST /api/decaissements/{code}/effectuer
    // ──────────────────────────────────────────────

    public function effectuer(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $demande = $this->model->findById($code);
        if (!$demande) {
            Response::notFound('Demande introuvable.');
        }
        if ($demande['Statut'] !== 'VALIDEE') {
            Response::error('Le décaissement ne peut être effectué que sur une demande validée.', 400);
        }

        $errors = [];
        if (!isset($input['Montant'])) $errors[] = 'Le montant est obligatoire.';
        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        $codeDecaissement = $this->model->effectuer($code, $input);
        Audit::log($user['code_utilisateur'], 'DECAISSEMENT', 'DECAISSEMENT_EFFECTUE', null, $input, $this->db);

        Response::success(['CodeDecaissement' => $codeDecaissement], 'Décaissement enregistré.', 201);
    }

    // ──────────────────────────────────────────────
    // POST /api/decaissements/{code}/justificatifs
    // ──────────────────────────────────────────────

    public function addJustificatif(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        // Récupérer le décaissement effectif lié à la demande
        $stmt = $this->db->prepare("
            SELECT CodeDecaissement FROM gpotb056 WHERE CodeDemandeDecaissement = :code LIMIT 1
        ");
        $stmt->execute([':code' => $code]);
        $dec = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dec) {
            Response::error('Aucun décaissement effectif trouvé pour cette demande.', 404);
        }
        if (empty($input['Libelle'])) {
            Response::error('Le libellé du justificatif est obligatoire.', 400);
        }

        $codeJustif = $this->model->addJustificatif($dec['CodeDecaissement'], $input);
        Audit::log($user['code_utilisateur'], 'DECAISSEMENT', 'AJOUT_JUSTIFICATIF', null, $input, $this->db);

        Response::success(['CodeJustificatif' => $codeJustif], 'Justificatif ajouté.', 201);
    }

    private function getJsonInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
