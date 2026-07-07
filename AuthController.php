<?php
/* OMUTASS - AuthController.php - GPOBE01 - Authentification et gestion de session */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';
require_once __DIR__ . '/../models/UtilisateurModel.php';

class AuthController
{
    private UtilisateurModel $utilisateurModel;
    private PDO $db;

    public function __construct()
    {
        $this->db               = Database::getInstance();
        $this->utilisateurModel = new UtilisateurModel();
    }

    // ──────────────────────────────────────────────
    // POST /api/auth/login
    // ──────────────────────────────────────────────

    /**
     * Authentifie un utilisateur avec son login et mot de passe.
     * Crée une session (gpotb026) et log la connexion (gpotb027).
     */
    public function login(): void
    {
        $input = $this->getJsonInput();
        $login = Security::sanitize($input['login'] ?? '');
        $mdp   = $input['password'] ?? '';

        // Validation des champs obligatoires
        if (empty($login) || empty($mdp)) {
            Response::error('Le login et le mot de passe sont obligatoires.', 400);
        }

        $ip  = Security::getClientIP();
        $nav = Security::getUserAgent();

        // Récupérer l'utilisateur
        $user = $this->utilisateurModel->findByLogin($login);

        // Toujours enregistrer la tentative dans l'historique
        $resultat = 'ECHEC';

        if ($user && Security::verifyPassword($mdp, $user['MotDePasse'])) {
            // Vérifier le statut
            if ($user['Statut'] === 'BLOQUE') {
                $this->logConnexion($user['CodeUtilisateur'], 'BLOQUE', $ip, $nav);
                Response::error('Votre compte est bloqué. Contactez l\'administrateur.', 403);
            }
            if ($user['Statut'] === 'INACTIF') {
                $this->logConnexion($user['CodeUtilisateur'], 'INACTIF', $ip, $nav);
                Response::error('Votre compte est inactif.', 403);
            }

            $resultat = 'SUCCES';
            $codeUser = $user['CodeUtilisateur'];

            // Récupérer les menus et permissions
            $menus       = $this->utilisateurModel->getMenus($codeUser);
            $permissions = $this->utilisateurModel->getPermissionCodes($codeUser);

            // Ouvrir la session PHP
            $userData = array_merge($user, ['permissions' => $permissions, 'menus' => $menus]);
            Auth::login($codeUser, $userData);

            // Créer la session en base (gpotb026)
            $codeSes = CodeGenerator::generate('gpotb026', 'SES', $this->db);
            $stmt = $this->db->prepare("
                INSERT INTO gpotb026
                    (CodeSession, CodeUtilisateur, AdresseIP, Navigateur, DateConnexion, Statut)
                VALUES (:code, :usr, :ip, :nav, NOW(), 'ACTIVE')
            ");
            $stmt->execute([
                ':code' => $codeSes,
                ':usr'  => $codeUser,
                ':ip'   => $ip,
                ':nav'  => $nav,
            ]);

            // Mettre à jour la dernière connexion
            $this->utilisateurModel->updateLastLogin($codeUser);

            $this->logConnexion($codeUser, $resultat, $ip, $nav);

            // Retirer le mot de passe de la réponse
            unset($user['MotDePasse']);

            Response::success([
                'utilisateur' => $user,
                'menus'       => $menus,
                'permissions' => $permissions,
                'session'     => $codeSes,
            ], 'Connexion réussie.');
        }

        // Tentative échouée : utilisateur inexistant ou mot de passe incorrect
        if ($user) {
            $this->logConnexion($user['CodeUtilisateur'], $resultat, $ip, $nav);
        }

        Response::error('Login ou mot de passe incorrect.', 401);
    }

    // ──────────────────────────────────────────────
    // POST /api/auth/logout
    // ──────────────────────────────────────────────

    /**
     * Déconnecte l'utilisateur et clôture sa session en base.
     */
    public function logout(): void
    {
        Auth::startSession();
        $user = Auth::getUser();

        if ($user) {
            // Clôturer la session active en base (gpotb026)
            $stmt = $this->db->prepare("
                UPDATE gpotb026
                SET Statut = 'FERMEE', DateDeconnexion = NOW()
                WHERE CodeUtilisateur = :usr AND Statut = 'ACTIVE'
            ");
            $stmt->execute([':usr' => $user['code_utilisateur']]);

            Audit::logActivity($user['code_utilisateur'], 'AUTH', 'DECONNEXION', $this->db);
        }

        Auth::logout();
        Response::success(null, 'Déconnexion réussie.');
    }

    // ──────────────────────────────────────────────
    // GET /api/auth/me
    // ──────────────────────────────────────────────

    /**
     * Retourne les informations de l'utilisateur actuellement connecté.
     */
    public function me(): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        // Recharger les permissions fraîches
        $permissions = $this->utilisateurModel->getPermissionCodes($user['code_utilisateur']);
        $menus       = $this->utilisateurModel->getMenus($user['code_utilisateur']);

        $userData = $this->utilisateurModel->findById($user['code_utilisateur']);
        unset($userData['MotDePasse']);

        Response::success([
            'utilisateur' => $userData,
            'permissions' => $permissions,
            'menus'       => $menus,
        ]);
    }

    // ──────────────────────────────────────────────
    // POST /api/auth/change-password
    // ──────────────────────────────────────────────

    /**
     * Change le mot de passe de l'utilisateur connecté.
     */
    public function changePassword(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();

        $ancienMdp   = $input['ancien_password'] ?? '';
        $nouveauMdp  = $input['nouveau_password'] ?? '';
        $confirmation = $input['confirmation'] ?? '';

        $errors = [];
        if (empty($ancienMdp))  $errors[] = 'L\'ancien mot de passe est obligatoire.';
        if (empty($nouveauMdp)) $errors[] = 'Le nouveau mot de passe est obligatoire.';
        if ($nouveauMdp !== $confirmation) $errors[] = 'Les mots de passe ne correspondent pas.';
        if (!Security::validatePasswordStrength($nouveauMdp)) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.';
        }

        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        // Vérifier l'ancien mot de passe
        $userData = $this->utilisateurModel->findById($user['code_utilisateur']);
        if (!Security::verifyPassword($ancienMdp, $userData['MotDePasse'])) {
            Response::error('L\'ancien mot de passe est incorrect.', 400);
        }

        // Mettre à jour
        $hash = Security::hashPassword($nouveauMdp);
        $this->utilisateurModel->updatePassword($user['code_utilisateur'], $hash);

        Audit::log(
            $user['code_utilisateur'],
            'AUTH',
            'CHANGEMENT_MOT_DE_PASSE',
            null,
            null,
            $this->db
        );

        Response::success(null, 'Mot de passe modifié avec succès.');
    }

    // ──────────────────────────────────────────────
    // Méthodes internes
    // ──────────────────────────────────────────────

    /**
     * Enregistre une tentative de connexion dans gpotb027.
     */
    private function logConnexion(string $codeUser, string $resultat, string $ip, string $nav): void
    {
        try {
            $code = CodeGenerator::generate('gpotb027', 'HCX', $this->db);
            $stmt = $this->db->prepare("
                INSERT INTO gpotb027
                    (CodeHistoriqueConnexion, CodeUtilisateur, DateConnexion, AdresseIP, Navigateur, Resultat)
                VALUES (:code, :usr, NOW(), :ip, :nav, :res)
            ");
            $stmt->execute([
                ':code' => $code,
                ':usr'  => $codeUser,
                ':ip'   => $ip,
                ':nav'  => $nav,
                ':res'  => $resultat,
            ]);
        } catch (Throwable $e) {
            // Silencieux
        }
    }

    /**
     * Lit et décode le corps JSON de la requête.
     */
    private function getJsonInput(): array
    {
        $raw = file_get_contents('php://input');
        return json_decode($raw, true) ?? [];
    }
}
