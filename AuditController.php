<?php
/* OMUTASS - AuditController.php - GPOBE10 - Journaux d'audit, activités et connexions */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';

class AuditController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ──────────────────────────────────────────────
    // GET /api/audit/journal
    // ──────────────────────────────────────────────

    /**
     * Journal d'audit paginé — réservé à l'administrateur plateforme.
     */
    public function journal(): void
    {
        Auth::requireAuth();

        $page    = max(1, (int) ($_GET['page']     ?? 1));
        $perPage = min((int) ($_GET['per_page']  ?? 20), 100);
        $module  = $_GET['module']  ?? null;
        $user    = $_GET['utilisateur'] ?? null;
        $offset  = ($page - 1) * $perPage;

        $whereParts = [];
        $params     = [];

        if ($module) {
            $whereParts[] = 'j.Module = :module';
            $params[':module'] = $module;
        }
        if ($user) {
            $whereParts[] = 'j.CodeUtilisateur = :usr';
            $params[':usr'] = $user;
        }

        $where = !empty($whereParts) ? 'WHERE ' . implode(' AND ', $whereParts) : '';

        // Total
        $stmtCount = $this->db->prepare("SELECT COUNT(*) AS total FROM gpotb028 j {$where}");
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

        // Données
        $sql = "
            SELECT j.*, u.Nom AS NomUtilisateur, u.Prenoms AS PrenomsUtilisateur
            FROM gpotb028 j
            LEFT JOIN gpotb016 u ON u.CodeUtilisateur = j.CodeUtilisateur
            {$where}
            ORDER BY j.DateAction DESC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        Response::paginate($data, $total, $page, $perPage);
    }

    // ──────────────────────────────────────────────
    // GET /api/audit/activites
    // ──────────────────────────────────────────────

    public function activites(): void
    {
        Auth::requireAuth();
        $user = Auth::getUser();

        $page    = max(1, (int) ($_GET['page']    ?? 1));
        $perPage = min((int) ($_GET['per_page'] ?? 20), 100);
        $offset  = ($page - 1) * $perPage;

        $whereParts = [];
        $params     = [];

        // Un utilisateur sans organisation (admin) voit tout ; sinon filtre par utilisateur
        $codeOrg = $user['code_organisation'];
        if ($codeOrg) {
            $whereParts[] = 'u.CodeOrganisation = :org';
            $params[':org'] = $codeOrg;
        }

        $where = !empty($whereParts) ? 'WHERE ' . implode(' AND ', $whereParts) : '';

        $stmtCount = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM gpotb115 j
            LEFT JOIN gpotb016 u ON u.CodeUtilisateur = j.CodeUtilisateur
            {$where}
        ");
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

        $sql = "
            SELECT j.*, u.Nom AS NomUtilisateur, u.Prenoms AS PrenomsUtilisateur
            FROM gpotb115 j
            LEFT JOIN gpotb016 u ON u.CodeUtilisateur = j.CodeUtilisateur
            {$where}
            ORDER BY j.DateAction DESC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        Response::paginate($stmt->fetchAll(PDO::FETCH_ASSOC), $total, $page, $perPage);
    }

    // ──────────────────────────────────────────────
    // GET /api/audit/erreurs
    // ──────────────────────────────────────────────

    public function erreurs(): void
    {
        Auth::requireAuth();

        $page    = max(1, (int) ($_GET['page']     ?? 1));
        $perPage = min((int) ($_GET['per_page']  ?? 20), 100);
        $niveau  = $_GET['niveau']  ?? null;
        $offset  = ($page - 1) * $perPage;

        $where  = $niveau ? 'WHERE NiveauErreur = :niveau' : '';
        $params = $niveau ? [':niveau' => strtoupper($niveau)] : [];

        $stmtCount = $this->db->prepare("SELECT COUNT(*) AS total FROM gpotb121 {$where}");
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

        $sql = "SELECT * FROM gpotb121 {$where} ORDER BY DateErreur DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        Response::paginate($stmt->fetchAll(PDO::FETCH_ASSOC), $total, $page, $perPage);
    }

    // ──────────────────────────────────────────────
    // GET /api/audit/connexions
    // ──────────────────────────────────────────────

    public function connexions(): void
    {
        Auth::requireAuth();
        $user    = Auth::getUser();
        $page    = max(1, (int) ($_GET['page']    ?? 1));
        $perPage = min((int) ($_GET['per_page'] ?? 20), 100);
        $offset  = ($page - 1) * $perPage;

        $whereParts = [];
        $params     = [];

        // Filtre par organisation si l'utilisateur n'est pas super admin
        $codeOrg = $user['code_organisation'];
        if ($codeOrg) {
            $whereParts[] = 'u.CodeOrganisation = :org';
            $params[':org'] = $codeOrg;
        }
        if (!empty($_GET['utilisateur'])) {
            $whereParts[] = 'h.CodeUtilisateur = :usr';
            $params[':usr'] = $_GET['utilisateur'];
        }
        if (!empty($_GET['resultat'])) {
            $whereParts[] = 'h.Resultat = :res';
            $params[':res'] = strtoupper($_GET['resultat']);
        }

        $where = !empty($whereParts) ? 'WHERE ' . implode(' AND ', $whereParts) : '';

        $stmtCount = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM gpotb027 h
            LEFT JOIN gpotb016 u ON u.CodeUtilisateur = h.CodeUtilisateur
            {$where}
        ");
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetch(PDO::FETCH_ASSOC)['total'];

        $sql = "
            SELECT h.*, u.Nom AS NomUtilisateur, u.Prenoms AS PrenomsUtilisateur
            FROM gpotb027 h
            LEFT JOIN gpotb016 u ON u.CodeUtilisateur = h.CodeUtilisateur
            {$where}
            ORDER BY h.DateConnexion DESC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        Response::paginate($stmt->fetchAll(PDO::FETCH_ASSOC), $total, $page, $perPage);
    }
}
