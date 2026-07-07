<?php
/* OMUTASS - ParametreController.php - GPOBE11 - Paramètres système, organisation et référentiels */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Security.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Audit.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';

class ParametreController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ──────────────────────────────────────────────
    // GET /api/parametres/systeme
    // ──────────────────────────────────────────────

    public function systeme(): void
    {
        Auth::requireAuth();

        $stmt = $this->db->query("SELECT * FROM gpotb113 ORDER BY CleParametre");
        Response::success($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // ──────────────────────────────────────────────
    // PUT /api/parametres/systeme/{cle}
    // ──────────────────────────────────────────────

    public function updateSysteme(string $cle): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();
        $val   = Security::sanitize($input['ValeurParametre'] ?? '');

        $stmt = $this->db->prepare("SELECT * FROM gpotb113 WHERE CleParametre = :cle LIMIT 1");
        $stmt->execute([':cle' => $cle]);
        $param = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$param) {
            Response::notFound("Paramètre '{$cle}' introuvable.");
        }

        $stmt2 = $this->db->prepare("
            UPDATE gpotb113 SET ValeurParametre = :val, DateModification = NOW()
            WHERE CleParametre = :cle
        ");
        $stmt2->execute([':val' => $val, ':cle' => $cle]);

        Audit::log($user['code_utilisateur'], 'PARAMETRE_SYSTEME', 'MODIFICATION',
            ['cle' => $cle, 'valeur' => $param['ValeurParametre']],
            ['cle' => $cle, 'valeur' => $val],
            $this->db);

        Response::success(null, "Paramètre '{$cle}' mis à jour.");
    }

    // ──────────────────────────────────────────────
    // GET /api/parametres/organisation/{code}
    // ──────────────────────────────────────────────

    public function organisation(string $codeOrg): void
    {
        Auth::requireAuth();

        $stmt = $this->db->prepare("
            SELECT * FROM gpotb030 WHERE CodeOrganisation = :org ORDER BY CleParametre
        ");
        $stmt->execute([':org' => $codeOrg]);
        Response::success($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // ──────────────────────────────────────────────
    // PUT /api/parametres/organisation/{code}/{cle}
    // ──────────────────────────────────────────────

    public function updateOrganisation(string $codeOrg, string $cle): void
    {
        Auth::requireAuth();
        $user  = Auth::getUser();
        $input = $this->getJsonInput();
        $val   = Security::sanitize($input['ValeurParametre'] ?? '');

        // Vérifier si le paramètre existe déjà (upsert)
        $stmt = $this->db->prepare("
            SELECT CodeParametreOrganisation FROM gpotb030
            WHERE CodeOrganisation = :org AND CleParametre = :cle LIMIT 1
        ");
        $stmt->execute([':org' => $codeOrg, ':cle' => $cle]);
        $existant = $stmt->fetchColumn();

        if ($existant) {
            $stmt2 = $this->db->prepare("
                UPDATE gpotb030 SET ValeurParametre = :val
                WHERE CodeOrganisation = :org AND CleParametre = :cle
            ");
            $stmt2->execute([':val' => $val, ':org' => $codeOrg, ':cle' => $cle]);
        } else {
            $code = CodeGenerator::generate('gpotb030', 'POR', $this->db);
            $stmt2 = $this->db->prepare("
                INSERT INTO gpotb030 (CodeParametreOrganisation, CodeOrganisation, CleParametre, ValeurParametre)
                VALUES (:code, :org, :cle, :val)
            ");
            $stmt2->execute([':code' => $code, ':org' => $codeOrg, ':cle' => $cle, ':val' => $val]);
        }

        Audit::log($user['code_utilisateur'], 'PARAMETRE_ORGANISATION', 'MODIFICATION',
            ['cle' => $cle], ['cle' => $cle, 'valeur' => $val], $this->db);

        Response::success(null, "Paramètre '{$cle}' mis à jour pour l'organisation.");
    }

    // ──────────────────────────────────────────────
    // GET /api/reference/{type}
    // ──────────────────────────────────────────────

    /**
     * Retourne une table de référence selon son type.
     * Types supportés : pays, regions, departements, communes, villes, quartiers,
     *                   devises, langues, modes_paiement, modes_decaissement, etc.
     */
    public function reference(string $type): void
    {
        $tables = [
            'pays'                    => ['table' => 'gpotb001', 'order' => 'Nom'],
            'regions'                 => ['table' => 'gpotb002', 'order' => 'Nom'],
            'departements'            => ['table' => 'gpotb003', 'order' => 'Nom'],
            'communes'                => ['table' => 'gpotb004', 'order' => 'Nom'],
            'villes'                  => ['table' => 'gpotb005', 'order' => 'Nom'],
            'quartiers'               => ['table' => 'gpotb006', 'order' => 'Nom'],
            'devises'                 => ['table' => 'gpotb008', 'order' => 'Libelle'],
            'langues'                 => ['table' => 'gpotb009', 'order' => 'Libelle'],
            'types_organisation'      => ['table' => 'gpotb011', 'order' => 'Libelle', 'actif' => true],
            'categories_organisation' => ['table' => 'gpotb012', 'order' => 'Libelle', 'actif' => true],
            'statuts_organisation'    => ['table' => 'gpotb013', 'order' => 'Libelle', 'actif' => true],
            'secteurs_activite'       => ['table' => 'gpotb014', 'order' => 'Libelle', 'actif' => true],
            'groupes'                 => ['table' => 'gpotb017', 'order' => 'Libelle', 'actif' => true],
            'profils'                 => ['table' => 'gpotb019', 'order' => 'Libelle', 'actif' => true],
            'roles'                   => ['table' => 'gpotb020', 'order' => 'Libelle', 'actif' => true],
            'permissions'             => ['table' => 'gpotb021', 'order' => 'Libelle', 'actif' => true],
            'types_membre'            => ['table' => 'gpotb033', 'order' => 'Libelle', 'actif' => true],
            'sexes'                   => ['table' => 'gpotb034', 'order' => 'Libelle'],
            'situations_matrimoniales'=> ['table' => 'gpotb035', 'order' => 'Libelle'],
            'professions'             => ['table' => 'gpotb036', 'order' => 'Libelle'],
            'niveaux_instruction'     => ['table' => 'gpotb037', 'order' => 'Libelle'],
            'types_piece'             => ['table' => 'gpotb038', 'order' => 'Libelle'],
            'liens_parente'           => ['table' => 'gpotb041', 'order' => 'Libelle', 'actif' => true],
            'statuts_membre'          => ['table' => 'gpotb042', 'order' => 'Libelle', 'actif' => true],
            'fonctions_membre'        => ['table' => 'gpotb043', 'order' => 'Libelle', 'actif' => true],
            'types_cotisation'        => ['table' => 'gpotb045', 'order' => 'Libelle', 'actif' => true],
            'modes_paiement'          => ['table' => 'gpotb048', 'order' => 'Libelle', 'actif' => true],
            'types_decaissement'      => ['table' => 'gpotb053', 'order' => 'Libelle', 'actif' => true],
            'modes_decaissement'      => ['table' => 'gpotb059', 'order' => 'Libelle', 'actif' => true],
            'types_opportunite'       => ['table' => 'gpotb061', 'order' => 'Libelle', 'actif' => true],
            'domaines_opportunite'    => ['table' => 'gpotb062', 'order' => 'Libelle', 'actif' => true],
            'statuts_candidature'     => ['table' => 'gpotb067', 'order' => 'Libelle', 'actif' => true],
            'types_notification'      => ['table' => 'gpotb105', 'order' => 'Libelle', 'actif' => true],
        ];

        if (!isset($tables[$type])) {
            Response::error("Type de référence inconnu : '{$type}'. Types disponibles : " . implode(', ', array_keys($tables)), 404);
        }

        $config    = $tables[$type];
        $tableName = $config['table'];
        $order     = $config['order'];
        $filtreActif = !empty($config['actif']);

        $sql = "SELECT * FROM `{$tableName}`";
        if ($filtreActif) {
            $sql .= " WHERE Actif = 1";
        }

        // Filtre parent optionnel (ex: regions?parent=PAYS001)
        $parent = $_GET['parent'] ?? null;
        if ($parent) {
            $colonneParent = $this->getParentColumn($tableName);
            if ($colonneParent) {
                $sql .= ($filtreActif ? ' AND' : ' WHERE') . " `{$colonneParent}` = :parent";
            }
        }

        $sql .= " ORDER BY {$order}";

        $stmt = $this->db->prepare($sql);
        $params = [];
        if ($parent && $this->getParentColumn($tableName)) {
            $params[':parent'] = $parent;
        }
        $stmt->execute($params);

        Response::success($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // ──────────────────────────────────────────────
    // Utilitaire : colonne parente
    // ──────────────────────────────────────────────

    private function getParentColumn(string $table): ?string
    {
        $map = [
            'gpotb002' => 'CodePays',
            'gpotb003' => 'CodeRegion',
            'gpotb004' => 'CodeDepartement',
            'gpotb005' => 'CodeCommune',
            'gpotb006' => 'CodeVille',
        ];
        return $map[$table] ?? null;
    }

    private function getJsonInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
