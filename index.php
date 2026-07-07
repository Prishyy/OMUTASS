<?php
/* OMUTASS - index.php - Routeur principal REST API */

// ──────────────────────────────────────────────
// Bootstrap : configuration et helpers
// ──────────────────────────────────────────────
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/Response.php';
require_once __DIR__ . '/helpers/Security.php';
require_once __DIR__ . '/helpers/Auth.php';
require_once __DIR__ . '/helpers/Audit.php';
require_once __DIR__ . '/helpers/CodeGenerator.php';

// En-têtes CORS et Content-Type
Response::setHeaders();

// Gestion globale des exceptions non rattrapées
set_exception_handler(function (Throwable $e) {
    if (defined('APP_DEBUG') && APP_DEBUG) {
        Response::serverError($e->getMessage() . ' [' . $e->getFile() . ':' . $e->getLine() . ']');
    } else {
        // Logger l'erreur en base si possible
        try {
            $db = Database::getInstance();
            require_once __DIR__ . '/helpers/Audit.php';
            Audit::logError(
                'ROUTER',
                'CRITICAL',
                $e->getMessage(),
                $db,
                $e->getTraceAsString()
            );
        } catch (Throwable $inner) {
            error_log('[OMUTASS] Exception non gérée : ' . $e->getMessage());
        }
        Response::serverError('Une erreur inattendue est survenue. Veuillez réessayer.');
    }
});

// ──────────────────────────────────────────────
// Parsing de l'URL
// ──────────────────────────────────────────────
$requestUri    = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// Supprimer le préfixe du projet et le query string
$basePath = '/OMUTASS/api';
$path     = parse_url($requestUri, PHP_URL_PATH);

// Normaliser le chemin : enlever le basePath s'il est présent
if (strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}
$path = rtrim($path, '/') ?: '/';

// Découper le chemin en segments
$segments = array_values(array_filter(explode('/', $path)));

// ──────────────────────────────────────────────
// Table de routage
// ──────────────────────────────────────────────
// Format : [METHOD, pattern_regex, controller_class, method, [param_groups]]
// Les groupes de capture () dans la regex correspondent aux paramètres passés à la méthode.

$routes = [
    // ── Authentification (GPOBE01) ──
    ['POST',   '#^/api/auth/login$#',           'AuthController',         'login'],
    ['POST',   '#^/api/auth/logout$#',          'AuthController',         'logout'],
    ['GET',    '#^/api/auth/me$#',              'AuthController',         'me'],
    ['POST',   '#^/api/auth/change-password$#', 'AuthController',         'changePassword'],

    // ── Dashboard (GPOBE02) ──
    ['GET',    '#^/api/dashboard/admin$#',                          'DashboardController', 'admin'],
    ['GET',    '#^/api/dashboard/organisation/([^/]+)$#',           'DashboardController', 'organisation', [1]],

    // ── Organisations (GPOBE04) ──
    ['GET',    '#^/api/organisations/reference$#',                  'OrganisationController', 'reference'],
    ['GET',    '#^/api/organisations$#',                            'OrganisationController', 'index'],
    ['GET',    '#^/api/organisations/([^/]+)$#',                    'OrganisationController', 'show',         [1]],
    ['POST',   '#^/api/organisations$#',                            'OrganisationController', 'store'],
    ['PUT',    '#^/api/organisations/([^/]+)$#',                    'OrganisationController', 'update',       [1]],
    ['PUT',    '#^/api/organisations/([^/]+)/statut$#',             'OrganisationController', 'updateStatut', [1]],
    ['DELETE', '#^/api/organisations/([^/]+)$#',                    'OrganisationController', 'destroy',      [1]],

    // ── Membres (GPOBE05) ──
    ['GET',    '#^/api/membres/reference$#',                        'MembreController', 'reference'],
    ['GET',    '#^/api/membres$#',                                  'MembreController', 'index'],
    ['GET',    '#^/api/membres/([^/]+)$#',                          'MembreController', 'show',           [1]],
    ['POST',   '#^/api/membres$#',                                  'MembreController', 'store'],
    ['PUT',    '#^/api/membres/([^/]+)$#',                          'MembreController', 'update',         [1]],
    ['PUT',    '#^/api/membres/([^/]+)/statut$#',                   'MembreController', 'updateStatut',   [1]],
    ['POST',   '#^/api/membres/([^/]+)/beneficiaires$#',            'MembreController', 'addBeneficiaire',[1]],
    ['POST',   '#^/api/membres/([^/]+)/pieces$#',                   'MembreController', 'addPiece',       [1]],

    // ── Cotisations (GPOBE06) ──
    ['GET',    '#^/api/cotisations/stats$#',                        'CotisationController', 'stats'],
    ['GET',    '#^/api/cotisations$#',                              'CotisationController', 'index'],
    ['GET',    '#^/api/cotisations/([^/]+)$#',                      'CotisationController', 'show',          [1]],
    ['POST',   '#^/api/cotisations$#',                              'CotisationController', 'store'],
    ['PUT',    '#^/api/cotisations/([^/]+)$#',                      'CotisationController', 'update',        [1]],
    ['GET',    '#^/api/cotisations/([^/]+)/paiements$#',            'CotisationController', 'paiements',     [1]],
    ['POST',   '#^/api/cotisations/([^/]+)/paiements$#',            'CotisationController', 'addPaiement',   [1]],
    ['GET',    '#^/api/cotisations/([^/]+)/retardataires$#',        'CotisationController', 'retardataires', [1]],

    // ── Décaissements (GPOBE07) ──
    ['GET',    '#^/api/decaissements/stats$#',                      'DecaissementController', 'stats'],
    ['GET',    '#^/api/decaissements$#',                            'DecaissementController', 'index'],
    ['GET',    '#^/api/decaissements/([^/]+)$#',                    'DecaissementController', 'show',            [1]],
    ['POST',   '#^/api/decaissements$#',                            'DecaissementController', 'store'],
    ['PUT',    '#^/api/decaissements/([^/]+)/valider$#',            'DecaissementController', 'valider',         [1]],
    ['POST',   '#^/api/decaissements/([^/]+)/effectuer$#',          'DecaissementController', 'effectuer',       [1]],
    ['POST',   '#^/api/decaissements/([^/]+)/justificatifs$#',      'DecaissementController', 'addJustificatif', [1]],

    // ── Opportunités (GPOBE08) ──
    ['GET',    '#^/api/opportunites$#',                             'OpportuniteController', 'index'],
    ['GET',    '#^/api/opportunites/([^/]+)$#',                     'OpportuniteController', 'show',              [1]],
    ['POST',   '#^/api/opportunites$#',                             'OpportuniteController', 'store'],
    ['PUT',    '#^/api/opportunites/([^/]+)$#',                     'OpportuniteController', 'update',            [1]],
    ['PUT',    '#^/api/opportunites/([^/]+)/statut$#',              'OpportuniteController', 'updateStatut',      [1]],
    ['POST',   '#^/api/opportunites/([^/]+)/candidatures$#',        'OpportuniteController', 'postuler',          [1]],
    ['PUT',    '#^/api/opportunites/([^/]+)/candidatures/([^/]+)$#','OpportuniteController', 'updateCandidature', [1, 2]],

    // ── Messagerie (GPOBE09) ──
    ['GET',    '#^/api/messages$#',                                 'MessagerieController', 'messages'],
    ['POST',   '#^/api/messages$#',                                 'MessagerieController', 'sendMessage'],
    ['PUT',    '#^/api/messages/([^/]+)/lu$#',                      'MessagerieController', 'markMessageLu',      [1]],
    ['GET',    '#^/api/notifications/unread-count$#',               'MessagerieController', 'unreadCount'],
    ['GET',    '#^/api/notifications$#',                            'MessagerieController', 'notifications'],
    ['PUT',    '#^/api/notifications/([^/]+)/lu$#',                 'MessagerieController', 'markNotificationLue',[1]],
    ['GET',    '#^/api/annonces$#',                                 'MessagerieController', 'annonces'],

    // ── Audit (GPOBE10) ──
    ['GET',    '#^/api/audit/journal$#',                            'AuditController', 'journal'],
    ['GET',    '#^/api/audit/activites$#',                          'AuditController', 'activites'],
    ['GET',    '#^/api/audit/erreurs$#',                            'AuditController', 'erreurs'],
    ['GET',    '#^/api/audit/connexions$#',                         'AuditController', 'connexions'],

    // ── Paramètres (GPOBE11) ──
    ['GET',    '#^/api/parametres/systeme$#',                       'ParametreController', 'systeme'],
    ['PUT',    '#^/api/parametres/systeme/([^/]+)$#',               'ParametreController', 'updateSysteme',      [1]],
    ['GET',    '#^/api/parametres/organisation/([^/]+)$#',          'ParametreController', 'organisation',       [1]],
    ['PUT',    '#^/api/parametres/organisation/([^/]+)/([^/]+)$#',  'ParametreController', 'updateOrganisation', [1, 2]],
    ['GET',    '#^/api/reference/([^/]+)$#',                        'ParametreController', 'reference',          [1]],

    // ── Utilisateurs (GPOBE12) ──
    ['GET',    '#^/api/utilisateurs$#',                             'UtilisateurController', 'index'],
    ['GET',    '#^/api/utilisateurs/([^/]+)$#',                     'UtilisateurController', 'show',                   [1]],
    ['POST',   '#^/api/utilisateurs$#',                             'UtilisateurController', 'store'],
    ['PUT',    '#^/api/utilisateurs/([^/]+)$#',                     'UtilisateurController', 'update',                 [1]],
    ['PUT',    '#^/api/utilisateurs/([^/]+)/statut$#',              'UtilisateurController', 'updateStatut',           [1]],
    ['PUT',    '#^/api/utilisateurs/([^/]+)/groupes$#',             'UtilisateurController', 'updateGroupes',          [1]],
    ['GET',    '#^/api/groupes$#',                                  'UtilisateurController', 'groupes'],
    ['POST',   '#^/api/groupes$#',                                  'UtilisateurController', 'createGroupe'],
    ['PUT',    '#^/api/groupes/([^/]+)/permissions$#',              'UtilisateurController', 'updateGroupePermissions',[1]],
];

// ──────────────────────────────────────────────
// Dispatch
// ──────────────────────────────────────────────

// Reconstruire le chemin complet pour la correspondance (inclut /api)
$fullPath = '/api' . (isset($segments[0]) ? '/' . implode('/', $segments) : '');
// Ou utiliser le path déjà extrait avec le préfixe /api
$matchPath = (strpos($path, '/api') === 0) ? $path : '/api/' . ltrim($path, '/');

$matched       = false;
$methodAllowed = false;

foreach ($routes as $route) {
    [$routeMethod, $pattern, $controllerClass, $action] = $route;
    $paramGroups = $route[4] ?? [];

    if (!preg_match($pattern, $matchPath, $matches)) {
        continue;
    }

    // Le pattern correspond
    $methodAllowed = true;

    if ($requestMethod !== $routeMethod) {
        continue;
    }

    $matched = true;

    // Chargement du contrôleur
    $controllerFile = __DIR__ . '/controllers/' . $controllerClass . '.php';
    if (!file_exists($controllerFile)) {
        Response::serverError("Contrôleur '{$controllerClass}' introuvable.");
    }
    require_once $controllerFile;

    if (!class_exists($controllerClass)) {
        Response::serverError("Classe '{$controllerClass}' non définie.");
    }

    $controller = new $controllerClass();

    if (!method_exists($controller, $action)) {
        Response::serverError("Méthode '{$action}' introuvable dans '{$controllerClass}'.");
    }

    // Extraire les paramètres capturés
    $params = [];
    foreach ($paramGroups as $groupIndex) {
        $params[] = $matches[$groupIndex] ?? null;
    }

    // Appel de la méthode du contrôleur
    call_user_func_array([$controller, $action], $params);
    return; // call_user_func_array + Response::* font exit ; cette ligne est préventive
}

// Aucune route trouvée
if ($methodAllowed) {
    Response::error(
        "Méthode '{$requestMethod}' non autorisée pour cette ressource.",
        405
    );
} else {
    Response::notFound("Route '{$requestMethod} {$matchPath}' introuvable.");
}
