<?php
/* OMUTASS - MembreController.php - GPOBE05 - CRUD membres, bénéficiaires, pièces */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';
require_once __DIR__ . '/../models/MembreModel.php';

class MembreController
{
    private MembreModel $model;
    private PDO $db;

    public function __construct()
    {
        $this->db    = Database::getInstance();
        $this->model = new MembreModel();
    }

    // ──────────────────────────────────────────────
    // GET /api/membres/reference
    // ──────────────────────────────────────────────

    public function reference(): void
    {
        Auth::requireAuth();

        $data = [
            'types_membre'           => $this->db->query("SELECT * FROM gpotb033 WHERE Actif = 1 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
            'statuts_membre'         => $this->db->query("SELECT * FROM gpotb042 WHERE Actif = 1 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
            'fonctions_membre'       => $this->db->query("SELECT * FROM gpotb043 WHERE Actif = 1 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
            'sexes'                  => $this->db->query("SELECT * FROM gpotb034 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
            'situations_matrimoniales'=> $this->db->query("SELECT * FROM gpotb035 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
            'professions'            => $this->db->query("SELECT * FROM gpotb036 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
            'niveaux_instruction'    => $this->db->query("SELECT * FROM gpotb037 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
            'types_piece'            => $this->db->query("SELECT * FROM gpotb038 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
            'liens_parente'          => $this->db->query("SELECT * FROM gpotb041 WHERE Actif = 1 ORDER BY Libelle")->fetchAll(PDO::FETCH_ASSOC),
        ];

        Response::success($data);
    }

    // ──────────────────────────────────────────────
    // GET /api/membres
    // ──────────────────────────────────────────────

    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $codeOrg = $user['code_organisation'] ?? ($_GET['organisation'] ?? null);
        if (!$codeOrg) {
            Response::error('Le code organisation est requis.', 400);
        }

        $page    = max(1, (int) ($_GET['page']     ?? 1));
        $perPage = min((int) ($_GET['per_page']  ?? 20), 100);
        $filters = [
            'statut'    => $_GET['statut']    ?? null,
            'type'      => $_GET['type']      ?? null,
            'recherche' => $_GET['recherche'] ?? null,
        ];

        $result = $this->model->findByOrganisation($codeOrg, $page, $perPage, $filters);
        Response::paginate($result['data'], $result['total'], $page, $perPage);
    }

    // ──────────────────────────────────────────────
    // GET /api/membres/{code}
    // ──────────────────────────────────────────────

    public function show(string $code): void
    {
        Auth::requireAuth();

        $membre = $this->model->findWithDetails($code);
        if (!$membre) {
            Response::notFound('Membre introuvable.');
        }

        $membre['beneficiaires']        = $this->model->getBeneficiaires($code);
        $membre['pieces']               = $this->model->getPieces($code);
        $membre['historique']           = $this->model->getHistorique($code);
        $membre['cotisations_impayees'] = $this->model->getCotisationsImpayees($code);

        Response::success($membre);
    }

    // ──────────────────────────────────────────────
    // POST /api/membres
    // ──────────────────────────────────────────────

    public function store(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $errors = $this->validateMembre($input);
        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        $codeOrg = $input['CodeOrganisation'] ?? $user['code_organisation'];
        if (!$codeOrg) {
            Response::error('Le code organisation est requis.', 400);
        }

        $data = [
            'CodeOrganisation'         => $codeOrg,
            'CodeTypeMembre'           => $input['CodeTypeMembre'] ?? null,
            'CodeSexe'                 => $input['CodeSexe'] ?? null,
            'CodeSituationMatrimoniale'=> $input['CodeSituationMatrimoniale'] ?? null,
            'CodeProfession'           => $input['CodeProfession'] ?? null,
            'CodeNiveauInstruction'    => $input['CodeNiveauInstruction'] ?? null,
            'CodeStatutMembre'         => $input['CodeStatutMembre'] ?? null,
            'CodeFonctionMembre'       => $input['CodeFonctionMembre'] ?? null,
            'CodeAdresse'              => $input['CodeAdresse'] ?? null,
            'Nom'                      => $input['Nom'],
            'Prenoms'                  => $input['Prenoms'] ?? null,
            'DateNaissance'            => $input['DateNaissance'] ?? null,
            'LieuNaissance'            => $input['LieuNaissance'] ?? null,
            'Nationalite'              => $input['Nationalite'] ?? null,
            'Telephone'                => $input['Telephone'] ?? null,
            'Email'                    => $input['Email'] ?? null,
            'DateAdhesion'             => $input['DateAdhesion'] ?? date('Y-m-d'),
            'Actif'                    => 1,
        ];

        $codeMembre = $this->model->create($data);

        $this->model->logHistorique($codeMembre, $user['code_utilisateur'], 'ADHESION', null, $data);
        Audit::log($user['code_utilisateur'], 'MEMBRE', 'ADHESION', null, $data, $this->db);

        $membre = $this->model->findWithDetails($codeMembre);
        Response::success($membre, 'Membre enregistré avec succès.', 201);
    }

    // ──────────────────────────────────────────────
    // PUT /api/membres/{code}
    // ──────────────────────────────────────────────

    public function update(string $code): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $membre = $this->model->findById($code);
        if (!$membre) {
            Response::notFound('Membre introuvable.');
        }

        $input  = Security::sanitize($this->getJsonInput());
        $champs = ['Nom','Prenoms','DateNaissance','LieuNaissance','Nationalite','Telephone','Email',
                   'CodeSexe','CodeSituationMatrimoniale','CodeProfession','CodeNiveauInstruction',
                   'CodeTypeMembre','CodeFonctionMembre','CodeAdresse'];
        $data   = [];
        foreach ($champs as $champ) {
            if (array_key_exists($champ, $input)) {
                $data[$champ] = $input[$champ];
            }
        }

        $this->model->update($code, $data);
        $this->model->logHistorique($code, $user['code_utilisateur'], 'MODIFICATION', $membre, $data);
        Audit::log($user['code_utilisateur'], 'MEMBRE', 'MODIFICATION', $membre, $data, $this->db);

        Response::success($this->model->findWithDetails($code), 'Membre modifié avec succès.');
    }

    // ──────────────────────────────────────────────
    // PUT /api/membres/{code}/statut
    // ──────────────────────────────────────────────

    public function updateStatut(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        $membre = $this->model->findById($code);
        if (!$membre) {
            Response::notFound('Membre introuvable.');
        }

        $statutCode = Security::sanitize($input['CodeStatutMembre'] ?? '');
        $motif      = Security::sanitize($input['Motif'] ?? '');
        if (empty($statutCode)) {
            Response::error('Le code statut est obligatoire.', 400);
        }

        $ancien = ['CodeStatutMembre' => $membre['CodeStatutMembre']];
        $data   = ['CodeStatutMembre' => $statutCode];
        if ($motif) {
            $data['MotifSortie'] = $motif;
            $data['DateSortie']  = date('Y-m-d');
        }

        $this->model->update($code, $data);
        $this->model->logHistorique($code, $user['code_utilisateur'], 'CHANGEMENT_STATUT', $ancien, $data, $motif);
        Audit::log($user['code_utilisateur'], 'MEMBRE', 'CHANGEMENT_STATUT', $ancien, $data, $this->db);

        Response::success(null, 'Statut du membre mis à jour.');
    }

    // ──────────────────────────────────────────────
    // POST /api/membres/{code}/beneficiaires
    // ──────────────────────────────────────────────

    public function addBeneficiaire(string $codeMembre): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        if (!$this->model->findById($codeMembre)) {
            Response::notFound('Membre introuvable.');
        }

        if (empty($input['Nom'])) {
            Response::error('Le nom du bénéficiaire est obligatoire.', 400);
        }

        $codeBenef = CodeGenerator::generate('gpotb040', 'BNF', $this->db);
        $stmt = $this->db->prepare("
            INSERT INTO gpotb040
                (CodeBeneficiaire, CodeMembre, CodeLienParente, Nom, Prenoms, DateNaissance, Telephone)
            VALUES (:code, :membre, :lien, :nom, :prenoms, :ddn, :tel)
        ");
        $stmt->execute([
            ':code'    => $codeBenef,
            ':membre'  => $codeMembre,
            ':lien'    => $input['CodeLienParente'] ?? null,
            ':nom'     => $input['Nom'],
            ':prenoms' => $input['Prenoms'] ?? null,
            ':ddn'     => $input['DateNaissance'] ?? null,
            ':tel'     => $input['Telephone'] ?? null,
        ]);

        Audit::log($user['code_utilisateur'], 'MEMBRE', 'AJOUT_BENEFICIAIRE', null, $input, $this->db);
        Response::success(['CodeBeneficiaire' => $codeBenef], 'Bénéficiaire ajouté avec succès.', 201);
    }

    // ──────────────────────────────────────────────
    // POST /api/membres/{code}/pieces
    // ──────────────────────────────────────────────

    public function addPiece(string $codeMembre): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        if (!$this->model->findById($codeMembre)) {
            Response::notFound('Membre introuvable.');
        }

        if (empty($input['CodeTypePiece']) || empty($input['NumeroPiece'])) {
            Response::error('Le type et le numéro de pièce sont obligatoires.', 400);
        }

        $codePiece = CodeGenerator::generate('gpotb039', 'PCM', $this->db);
        $stmt = $this->db->prepare("
            INSERT INTO gpotb039
                (CodePieceMembre, CodeMembre, CodeTypePiece, NumeroPiece, DateDelivrance, DateExpiration, Fichier)
            VALUES (:code, :membre, :type, :numero, :del, :exp, :fic)
        ");
        $stmt->execute([
            ':code'    => $codePiece,
            ':membre'  => $codeMembre,
            ':type'    => $input['CodeTypePiece'],
            ':numero'  => $input['NumeroPiece'],
            ':del'     => $input['DateDelivrance'] ?? null,
            ':exp'     => $input['DateExpiration'] ?? null,
            ':fic'     => $input['Fichier'] ?? null,
        ]);

        Audit::log($user['code_utilisateur'], 'MEMBRE', 'AJOUT_PIECE', null, $input, $this->db);
        Response::success(['CodePieceMembre' => $codePiece], 'Pièce d\'identité ajoutée.', 201);
    }

    // ──────────────────────────────────────────────
    // Validation
    // ──────────────────────────────────────────────

    private function validateMembre(array $input): array
    {
        $errors = [];
        if (empty($input['Nom'])) {
            $errors[] = 'Le nom du membre est obligatoire.';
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
