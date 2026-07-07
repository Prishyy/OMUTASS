<?php
/* OMUTASS - MessagerieController.php - GPOBE09 - Messages, notifications et annonces */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../models/NotificationModel.php';

class MessagerieController
{
    private NotificationModel $model;
    private PDO $db;

    public function __construct()
    {
        $this->db    = Database::getInstance();
        $this->model = new NotificationModel();
    }

    // ──────────────────────────────────────────────
    // GET /api/messages
    // ──────────────────────────────────────────────

    public function messages(): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $type = $_GET['type'] ?? 'recu'; // recu | envoye
        if ($type === 'envoye') {
            $msgs = $this->model->getMessagesSent($user['code_utilisateur']);
        } else {
            $msgs = $this->model->getMessages($user['code_utilisateur']);
        }

        Response::success($msgs);
    }

    // ──────────────────────────────────────────────
    // POST /api/messages
    // ──────────────────────────────────────────────

    public function sendMessage(): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = Security::sanitize($this->getJsonInput());

        $errors = [];
        if (empty($input['CodeUtilisateurDestinataire'])) $errors[] = 'Le destinataire est obligatoire.';
        if (empty($input['Contenu']))                      $errors[] = 'Le contenu est obligatoire.';

        if (!empty($errors)) {
            Response::error('Données invalides.', 400, $errors);
        }

        // Vérifier que le destinataire existe
        $stmtD = $this->db->prepare("SELECT CodeUtilisateur FROM gpotb016 WHERE CodeUtilisateur = :dest AND Actif = 1 LIMIT 1");
        $stmtD->execute([':dest' => $input['CodeUtilisateurDestinataire']]);
        if (!$stmtD->fetch()) {
            Response::error('Destinataire introuvable.', 404);
        }

        $data = [
            'CodeUtilisateurExpediteur'   => $user['code_utilisateur'],
            'CodeUtilisateurDestinataire' => $input['CodeUtilisateurDestinataire'],
            'Objet'                       => $input['Objet'] ?? null,
            'Contenu'                     => $input['Contenu'],
        ];

        $codeMsg = $this->model->sendMessage($data);
        Response::success(['CodeMessage' => $codeMsg], 'Message envoyé.', 201);
    }

    // ──────────────────────────────────────────────
    // PUT /api/messages/{code}/lu
    // ──────────────────────────────────────────────

    public function markMessageLu(string $code): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $result = $this->model->markMessageAsRead($code, $user['code_utilisateur']);
        if (!$result) {
            Response::error('Message introuvable ou déjà lu.', 404);
        }

        Response::success(null, 'Message marqué comme lu.');
    }

    // ──────────────────────────────────────────────
    // GET /api/notifications
    // ──────────────────────────────────────────────

    public function notifications(): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        Response::success($this->model->findByUtilisateur($user['code_utilisateur']));
    }

    // ──────────────────────────────────────────────
    // PUT /api/notifications/{code}/lu
    // ──────────────────────────────────────────────

    public function markNotificationLue(string $code): void
    {
        Auth::requireAuth();

        $result = $this->model->markAsRead($code);
        if (!$result) {
            Response::error('Notification introuvable ou déjà lue.', 404);
        }

        Response::success(null, 'Notification marquée comme lue.');
    }

    // ──────────────────────────────────────────────
    // GET /api/notifications/unread-count
    // ──────────────────────────────────────────────

    public function unreadCount(): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $count = $this->model->getUnreadCount($user['code_utilisateur']);
        Response::success(['count' => $count]);
    }

    // ──────────────────────────────────────────────
    // GET /api/annonces
    // ──────────────────────────────────────────────

    public function annonces(): void
    {
        Auth::requireAuth();
        $user    = Auth::getUser();
        $codeOrg = $user['code_organisation'] ?? ($_GET['organisation'] ?? null);

        if (!$codeOrg) {
            Response::error('Le code organisation est requis.', 400);
        }

        Response::success($this->model->getAnnonces($codeOrg));
    }

    private function getJsonInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
