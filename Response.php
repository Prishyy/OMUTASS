<?php
/* OMUTASS - Response.php - Classe utilitaire pour les réponses JSON uniformisées */

class Response
{
    /**
     * Définit les en-têtes CORS et Content-Type JSON.
     * À appeler en tout début de traitement.
     */
    public static function setHeaders(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

        // Répondre immédiatement aux pré-vols CORS
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
    }

    /**
     * Réponse succès.
     *
     * @param mixed  $data    Données à retourner
     * @param string $message Message descriptif
     * @param int    $code    Code HTTP (défaut 200)
     */
    public static function success($data = null, string $message = 'Opération réussie', int $code = 200): void
    {
        http_response_code($code);
        echo json_encode([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Réponse erreur.
     *
     * @param string $message Message d'erreur principal
     * @param int    $code    Code HTTP (défaut 400)
     * @param array  $errors  Détails des erreurs de validation
     */
    public static function error(string $message = 'Une erreur est survenue', int $code = 400, array $errors = []): void
    {
        http_response_code($code);
        $body = [
            'success' => false,
            'message' => $message,
        ];
        if (!empty($errors)) {
            $body['errors'] = $errors;
        }
        echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Réponse paginée.
     *
     * @param array $data     Éléments de la page courante
     * @param int   $total    Nombre total d'enregistrements
     * @param int   $page     Numéro de la page courante (1-based)
     * @param int   $perPage  Nombre d'éléments par page
     */
    public static function paginate(array $data, int $total, int $page, int $perPage): void
    {
        $totalPages = $perPage > 0 ? (int) ceil($total / $perPage) : 1;

        http_response_code(200);
        echo json_encode([
            'success'    => true,
            'message'    => 'Données récupérées avec succès',
            'data'       => $data,
            'pagination' => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'total_pages'  => $totalPages,
                'has_next'     => $page < $totalPages,
                'has_prev'     => $page > 1,
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Réponse 404 Not Found.
     */
    public static function notFound(string $message = 'Ressource introuvable'): void
    {
        self::error($message, 404);
    }

    /**
     * Réponse 401 Unauthorized.
     */
    public static function unauthorized(string $message = 'Authentification requise'): void
    {
        self::error($message, 401);
    }

    /**
     * Réponse 403 Forbidden.
     */
    public static function forbidden(string $message = 'Accès interdit'): void
    {
        self::error($message, 403);
    }

    /**
     * Réponse 500 Internal Server Error.
     */
    public static function serverError(string $message = 'Erreur interne du serveur'): void
    {
        self::error($message, 500);
    }
}
