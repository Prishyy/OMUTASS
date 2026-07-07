<?php
/* OMUTASS - UtilisateurController.php - GPOBE12 - CRUD utilisateurs, groupes et permissions */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';
require_once __DIR__ . '/../models/UtilisateurModel.php';

class UtilisateurController
{
    private UtilisateurModel $model;
    private PDO $db;

    public function __construct()
    {
        $this->db    = Database::getInstance();
        $this->model = new UtilisateurModel();
    }

    // ──────────────────────────────────────────────
    // GET /api/utilisateurs
    // ──────────────────────────────────────────────

    public function index(): void
    {
        Auth::requireAuth();
        $user    = Auth::getUser();
        $codeOrg = $user['code_organisation'] ?? ($_GET['organisation'] ?? null);

        $page    = max(1, (int) ($_GET['page']    ?? 1));
        $perPage = min((int) ($_GET['per_page'] ?? 20), 100);

        $conditions = [];
        if ($codeOrg) {
            $conditions['CodeOrganisation'] = $codeOrg;
        }
        $conditions['Actif'] = 1;

        $result = $this->model->paginate($page, $perPage, $conditions, 'Nom ASC');

        // Masquer les mots de passe
        $result['data'] = array_map(function ($u) {
            unset($u['MotDePasse']);
            return $u;
        }, $result['data']);

        Response::paginate($result['data'], $result['total'], $page, $perPage);
    }

    // ──────────────────────────────────────────────
    // GET /api/utilisateurs/{code}
    // ──────────────────────────────────────────────

    public function show(string $code): void
    {
        Auth::requireAuth();

        $utilisateur = $this->model->findById($code);
        if (!$utilisateur) {
            Response::notFound('Utilisateur introuvable.');
        }

        unset($utilisateur['MotDePasse']);
        $utilisateur['groupes']     = $this->model->getGroupes($code);
        $utilisateur['permissions'] = $this->model->getPermissions($code);

        Response::success($utilisateur);
    }

    // ──────────────────────────────────────────────
    // POST /api/utilisateurs
    // ──────────────────────────────────────────────

    public function store(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $errors = $this->validateUtilisateur($input);
        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        // Vérifier unicité login
        if ($this->model->findByLogin($input['Login'])) {
            Response::error('Ce login est déjà utilisé.', 409);
        }

        // Vérifier unicité email
        if (!empty($input['Email']) && $this->model->findByEmail($input['Email'])) {
            Response::error('Cette adresse e-mail est déjà utilisée.', 409);
        }

        $mdpBrut = $input['MotDePasse'] ?? Security::generateToken(8);

        $data = [
            'CodeOrganisation' => $input['CodeOrganisation'] ?? $user['code_organisation'],
            'CodeProfil'       => $input['CodeProfil'] ?? null,
            'Nom'              => $input['Nom'],
            'Prenoms'          => $input['Prenoms'] ?? null,
            'Sexe'             => $input['Sexe'] ?? null,
            'Telephone'        => $input['Telephone'] ?? null,
            'Email'            => $input['Email'] ?? null,
            'Login'            => $input['Login'],
            'MotDePasse'       => Security::hashPassword($mdpBrut),
            'Statut'           => 'ACTIF',
            'Actif'            => 1,
        ];

        $codeUser = $this->model->create($data);

        // Affecter les groupes si fournis
        if (!empty($input['groupes']) && is_array($input['groupes'])) {
            $this->model->setGroupes($codeUser, $input['groupes']);
        }

        Audit::log($user['code_utilisateur'], 'UTILISATEUR', 'CREATION', null,
            array_diff_key($data, ['MotDePasse' => '']), $this->db);

        $newUser = $this->model->findById($codeUser);
        unset($newUser['MotDePasse']);

        Response::success($newUser, 'Utilisateur créé avec succès.', 201);
    }

    // ──────────────────────────────────────────────
    // PUT /api/utilisateurs/{code}
    // ──────────────────────────────────────────────

    public function update(string $code): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $utilisateur = $this->model->findById($code);
        if (!$utilisateur) {
            Response::notFound('Utilisateur introuvable.');
        }

        $input  = Security::sanitize($this->getJsonInput());
        $champs = ['Nom','Prenoms','Sexe','Telephone','Email','CodeProfil'];
        $data   = [];
        foreach ($champs as $champ) {
            if (array_key_exists($champ, $input)) {
                $data[$champ] = $input[$champ];
            }
        }

        if (!empty($data['Email']) && !Security::validateEmail($data['Email'])) {
            Response::error('Adresse e-mail invalide.', 400);
        }

        $this->model->update($code, $data);
        Audit::log($user['code_utilisateur'], 'UTILISATEUR', 'MODIFICATION', $utilisateur, $data, $this->db);

        $updated = $this->model->findById($code);
        unset($updated['MotDePasse']);
        Response::success($updated, 'Utilisateur modifié.');
    }

    // ──────────────────────────────────────────────
    // PUT /api/utilisateurs/{code}/statut
    // ──────────────────────────────────────────────

    public function updateStatut(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        $utilisateur = $this->model->findById($code);
        if (!$utilisateur) {
            Response::notFound('Utilisateur introuvable.');
        }

        $statut = strtoupper(Security::sanitize($input['Statut'] ?? ''));
        if (!in_array($statut, ['ACTIF', 'INACTIF', 'BLOQUE'], true)) {
            Response::error('Statut invalide. Valeurs acceptées : ACTIF, INACTIF, BLOQUE.', 400);
        }

        $this->model->update($code, ['Statut' => $statut]);
        Audit::log($user['code_utilisateur'], 'UTILISATEUR', 'CHANGEMENT_STATUT',
            ['Statut' => $utilisateur['Statut']], ['Statut' => $statut], $this->db);

        Response::success(null, 'Statut mis à jour : ' . $statut);
    }

    // ──────────────────────────────────────────────
    // PUT /api/utilisateurs/{code}/groupes
    // ──────────────────────────────────────────────

    public function updateGroupes(string $code): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        if (!$this->model->findById($code)) {
            Response::notFound('Utilisateur introuvable.');
        }

        $groupes = $input['groupes'] ?? [];
        if (!is_array($groupes)) {
            Response::error('Le champ "groupes" doit être un tableau.', 400);
        }

        $this->model->setGroupes($code, $groupes);
        Audit::log($user['code_utilisateur'], 'UTILISATEUR', 'AFFECTATION_GROUPES',
            null, ['groupes' => $groupes], $this->db);

        Response::success(null, 'Groupes mis à jour.');
    }

    // ──────────────────────────────────────────────
    // GET /api/groupes
    // ──────────────────────────────────────────────

    public function groupes(): void
    {
        Auth::requireAuth();

        $stmt = $this->db->query("SELECT * FROM gpotb017 WHERE Actif = 1 ORDER BY Libelle");
        Response::success($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // ──────────────────────────────────────────────
    // POST /api/groupes
    // ──────────────────────────────────────────────

    public function createGroupe(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        if (empty($input['Libelle'])) {
            Response::error('Le libellé du groupe est obligatoire.', 400);
        }

        $code = CodeGenerator::generate('gpotb017', 'GRP', $this->db);
        $stmt = $this->db->prepare("
            INSERT INTO gpotb017 (CodeGroupe, Libelle, Description, Actif)
            VALUES (:code, :libelle, :desc, 1)
        ");
        $stmt->execute([
            ':code'    => $code,
            ':libelle' => $input['Libelle'],
            ':desc'    => $input['Description'] ?? null,
        ]);

        Audit::log($user['code_utilisateur'], 'GROUPE', 'CREATION', null, $input, $this->db);
        Response::success(['CodeGroupe' => $code], 'Groupe créé.', 201);
    }

    // ──────────────────────────────────────────────
    // PUT /api/groupes/{code}/permissions
    // ──────────────────────────────────────────────

    public function updateGroupePermissions(string $codeGroupe): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        $permissions = $input['permissions'] ?? [];
        if (!is_array($permissions)) {
            Response::error('Le champ "permissions" doit être un tableau.', 400);
        }

        $this->db->beginTransaction();
        try {
            // Supprimer les anciennes permissions
            $stmt = $this->db->prepare("DELETE FROM gpotb025 WHERE CodeGroupe = :grp");
            $stmt->execute([':grp' => $codeGroupe]);

            // Insérer les nouvelles
            foreach ($permissions as $codePerm) {
                $code = CodeGenerator::generate('gpotb025', 'GPM', $this->db);
                $stmt = $this->db->prepare("
                    INSERT INTO gpotb025 (CodeGroupePermission, CodeGroupe, CodePermission)
                    VALUES (:code, :grp, :perm)
                ");
                $stmt->execute([':code' => $code, ':grp' => $codeGroupe, ':perm' => $codePerm]);
            }

            $this->db->commit();

            Audit::log($user['code_utilisateur'], 'GROUPE', 'AFFECTATION_PERMISSIONS',
                null, ['groupe' => $codeGroupe, 'permissions' => $permissions], $this->db);

            Response::success(null, 'Permissions du groupe mises à jour.');
        } catch (Throwable $e) {
            $this->db->rollBack();
            Response::serverError('Erreur lors de la mise à jour des permissions.');
        }
    }

    // ──────────────────────────────────────────────
    // Validation
    // ──────────────────────────────────────────────

    private function validateUtilisateur(array $input): array
    {
        $errors = [];
        if (empty($input['Nom']))     $errors[] = 'Le nom est obligatoire.';
        if (empty($input['Login']))   $errors[] = 'Le login est obligatoire.';
        if (!empty($input['Email']) && !Security::validateEmail($input['Email'])) {
            $errors[] = 'L\'adresse e-mail est invalide.';
        }
        if (!empty($input['Telephone']) && !Security::validatePhone($input['Telephone'])) {
            $errors[] = 'Le numéro de téléphone est invalide.';
        }
        if (!empty($input['MotDePasse']) && !Security::validatePasswordStrength($input['MotDePasse'])) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.';
        }
        return $errors;
    }

    private function getJsonInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
