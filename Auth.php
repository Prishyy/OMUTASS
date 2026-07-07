<?php
/* OMUTASS - Auth.php - Gestion de l'authentification et des sessions PHP */

require_once __DIR__ . '/Response.php';

class Auth
{
    /** Durée de vie de session en secondes (depuis app.php ou valeur par défaut) */
    private static function getSessionLifetime(): int
    {
        return defined('SESSION_LIFETIME') ? SESSION_LIFETIME : 7200;
    }

    // ──────────────────────────────────────────────
    // Session
    // ──────────────────────────────────────────────

    /**
     * Démarre une session PHP sécurisée.
     * Configure les paramètres de cookie pour éviter XSS/CSRF.
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $lifetime = self::getSessionLifetime();

            session_set_cookie_params([
                'lifetime' => $lifetime,
                'path'     => '/',
                'domain'   => '',
                'secure'   => false,   // Mettre true en HTTPS/production
                'httponly' => true,
                'samesite' => 'Strict',
            ]);

            ini_set('session.gc_maxlifetime', $lifetime);
            session_name('OMUTASS_SESSION');
            session_start();
        }
    }

    // ──────────────────────────────────────────────
    // Connexion / Déconnexion
    // ──────────────────────────────────────────────

    /**
     * Enregistre les informations de l'utilisateur en session après connexion.
     *
     * @param string $codeUtilisateur
     * @param array  $data  Données utilisateur (nom, email, profil, permissions, menus…)
     */
    public static function login(string $codeUtilisateur, array $data): void
    {
        self::startSession();

        // Régénère l'ID de session pour prévenir la fixation de session
        session_regenerate_id(true);

        $_SESSION['auth'] = [
            'code_utilisateur' => $codeUtilisateur,
            'nom'              => $data['Nom'] ?? '',
            'prenoms'          => $data['Prenoms'] ?? '',
            'email'            => $data['Email'] ?? '',
            'login'            => $data['Login'] ?? '',
            'code_organisation'=> $data['CodeOrganisation'] ?? null,
            'code_profil'      => $data['CodeProfil'] ?? null,
            'statut'           => $data['Statut'] ?? 'ACTIF',
            'permissions'      => $data['permissions'] ?? [],
            'menus'            => $data['menus'] ?? [],
            'connecte_le'      => time(),
            'expire_le'        => time() + self::getSessionLifetime(),
        ];
    }

    /**
     * Détruit la session et le cookie de session.
     */
    public static function logout(): void
    {
        self::startSession();

        $_SESSION = [];

        // Supprime le cookie de session côté client
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }

        session_destroy();
    }

    // ──────────────────────────────────────────────
    // Vérifications
    // ──────────────────────────────────────────────

    /**
     * Vérifie si un utilisateur est actuellement connecté et si sa session n'a pas expiré.
     */
    public static function isLoggedIn(): bool
    {
        self::startSession();

        if (empty($_SESSION['auth'])) {
            return false;
        }

        // Vérification expiration
        if (time() > ($_SESSION['auth']['expire_le'] ?? 0)) {
            self::logout();
            return false;
        }

        // Renouvellement glissant de l'expiration
        $_SESSION['auth']['expire_le'] = time() + self::getSessionLifetime();

        return true;
    }

    /**
     * Retourne les informations de l'utilisateur connecté.
     *
     * @return array|null
     */
    public static function getUser(): ?array
    {
        if (!self::isLoggedIn()) {
            return null;
        }
        return $_SESSION['auth'];
    }

    /**
     * Retourne le code de l'utilisateur connecté.
     */
    public static function getUserCode(): ?string
    {
        return $_SESSION['auth']['code_utilisateur'] ?? null;
    }

    /**
     * Retourne le code organisation de l'utilisateur connecté.
     */
    public static function getOrganisationCode(): ?string
    {
        return $_SESSION['auth']['code_organisation'] ?? null;
    }

    /**
     * Vérifie si l'utilisateur possède une permission donnée.
     *
     * @param string $permission  Code ou libellé de la permission
     */
    public static function hasPermission(string $permission): bool
    {
        if (!self::isLoggedIn()) {
            return false;
        }

        $permissions = $_SESSION['auth']['permissions'] ?? [];
        return in_array($permission, $permissions, true);
    }

    // ──────────────────────────────────────────────
    // Middlewares (arrêtent l'exécution si non autorisé)
    // ──────────────────────────────────────────────

    /**
     * Middleware : vérifie que l'utilisateur est connecté.
     * Retourne 401 et stoppe si non.
     */
    public static function requireAuth(): void
    {
        if (!self::isLoggedIn()) {
            Response::unauthorized('Authentification requise. Veuillez vous connecter.');
        }
    }

    /**
     * Middleware : vérifie qu'un utilisateur possède la permission demandée.
     * Retourne 403 et stoppe si non.
     *
     * @param string $permission
     */
    public static function requirePermission(string $permission): void
    {
        self::requireAuth();

        if (!self::hasPermission($permission)) {
            Response::forbidden("Vous n'avez pas la permission : {$permission}");
        }
    }

    /**
     * Middleware : réservé à un utilisateur sans organisation (admin plateforme).
     */
    public static function requireSuperAdmin(): void
    {
        self::requireAuth();

        $user = self::getUser();
        if (!empty($user['code_organisation'])) {
            Response::forbidden("Accès réservé aux administrateurs de la plateforme.");
        }
    }
}
