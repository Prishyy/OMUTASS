<?php
/* OMUTASS - BaseModel.php - Classe abstraite de base pour tous les modèles */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/CodeGenerator.php';

abstract class BaseModel
{
    /** @var PDO Instance de la base de données */
    protected PDO $db;

    /** @var string Nom de la table (à définir dans chaque sous-classe) */
    protected string $table;

    /** @var string Nom de la clé primaire */
    protected string $primaryKey;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ──────────────────────────────────────────────
    // Lecture
    // ──────────────────────────────────────────────

    /**
     * Retourne tous les enregistrements avec filtres optionnels.
     *
     * @param array       $conditions  ['champ' => 'valeur', ...]
     * @param string|null $orderBy     Ex: 'Nom ASC'
     * @param int|null    $limit
     * @param int|null    $offset
     * @return array
     */
    public function findAll(
        array $conditions = [],
        ?string $orderBy = null,
        ?int $limit = null,
        ?int $offset = null
    ): array {
        [$whereClause, $params] = $this->buildWhere($conditions);

        $sql = "SELECT * FROM `{$this->table}`" . $whereClause;

        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
        }
        if ($offset !== null) {
            $sql .= " OFFSET {$offset}";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trouve un enregistrement par sa clé primaire.
     *
     * @param string $code
     * @return array|null
     */
    public function findById(string $code): ?array
    {
        $sql  = "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = :code LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => $code]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Trouve des enregistrements par un champ donné.
     *
     * @param string $field
     * @param mixed  $value
     * @return array
     */
    public function findBy(string $field, $value): array
    {
        $sql  = "SELECT * FROM `{$this->table}` WHERE `{$field}` = :val";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':val' => $value]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trouve un seul enregistrement par un champ donné.
     *
     * @param string $field
     * @param mixed  $value
     * @return array|null
     */
    public function findOneBy(string $field, $value): ?array
    {
        $sql  = "SELECT * FROM `{$this->table}` WHERE `{$field}` = :val LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':val' => $value]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // ──────────────────────────────────────────────
    // Écriture
    // ──────────────────────────────────────────────

    /**
     * Insère un nouvel enregistrement.
     *
     * @param array $data  Tableau associatif [colonne => valeur]
     * @return string      Code primaire généré
     */
    public function create(array $data): string
    {
        // Génère le code primaire si absent
        if (!isset($data[$this->primaryKey])) {
            $prefix = CodeGenerator::getPrefix($this->table) ?? 'GEN';
            $data[$this->primaryKey] = CodeGenerator::generate($this->table, $prefix, $this->db);
        }

        $columns      = array_keys($data);
        $placeholders = array_map(fn($c) => ":{$c}", $columns);
        $params       = [];

        foreach ($data as $col => $val) {
            $params[":{$col}"] = $val;
        }

        $colList   = implode(', ', array_map(fn($c) => "`{$c}`", $columns));
        $valList   = implode(', ', $placeholders);
        $sql       = "INSERT INTO `{$this->table}` ({$colList}) VALUES ({$valList})";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $data[$this->primaryKey];
    }

    /**
     * Met à jour un enregistrement par sa clé primaire.
     *
     * @param string $code
     * @param array  $data  Tableau associatif [colonne => valeur]
     * @return bool
     */
    public function update(string $code, array $data): bool
    {
        // Retire la clé primaire du tableau si présente
        unset($data[$this->primaryKey]);

        if (empty($data)) {
            return false;
        }

        $setParts = [];
        $params   = [':pk' => $code];

        foreach ($data as $col => $val) {
            $setParts[]        = "`{$col}` = :{$col}";
            $params[":{$col}"] = $val;
        }

        $setClause = implode(', ', $setParts);
        $sql = "UPDATE `{$this->table}` SET {$setClause} WHERE `{$this->primaryKey}` = :pk";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->rowCount() > 0;
    }

    /**
     * Suppression physique (soft delete recommandé : update Actif=0).
     *
     * @param string $code
     * @return bool
     */
    public function delete(string $code): bool
    {
        $sql  = "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = :code";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => $code]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Soft delete : met Actif = 0.
     *
     * @param string $code
     * @return bool
     */
    public function softDelete(string $code): bool
    {
        return $this->update($code, ['Actif' => 0]);
    }

    // ──────────────────────────────────────────────
    // Comptage / Pagination
    // ──────────────────────────────────────────────

    /**
     * Compte les enregistrements avec filtres optionnels.
     *
     * @param array $conditions
     * @return int
     */
    public function count(array $conditions = []): int
    {
        [$whereClause, $params] = $this->buildWhere($conditions);
        $sql  = "SELECT COUNT(*) AS total FROM `{$this->table}`" . $whereClause;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /**
     * Retourne une page de résultats avec le total.
     *
     * @param int         $page        Numéro de page (1-based)
     * @param int         $perPage     Éléments par page
     * @param array       $conditions  Filtres
     * @param string|null $orderBy
     * @return array ['data' => [...], 'total' => int]
     */
    public function paginate(
        int $page,
        int $perPage,
        array $conditions = [],
        ?string $orderBy = null
    ): array {
        $page    = max(1, $page);
        $perPage = max(1, min($perPage, defined('MAX_PAGE_SIZE') ? MAX_PAGE_SIZE : 100));
        $offset  = ($page - 1) * $perPage;

        $total = $this->count($conditions);
        $data  = $this->findAll($conditions, $orderBy, $perPage, $offset);

        return [
            'data'  => $data,
            'total' => $total,
        ];
    }

    // ──────────────────────────────────────────────
    // Utilitaires internes
    // ──────────────────────────────────────────────

    /**
     * Construit la clause WHERE et les paramètres PDO à partir d'un tableau de conditions.
     *
     * @param array $conditions  ['champ' => valeur] ou ['champ' => ['op' => '>=', 'val' => x]]
     * @return array [string $whereClause, array $params]
     */
    protected function buildWhere(array $conditions): array
    {
        if (empty($conditions)) {
            return ['', []];
        }

        $parts  = [];
        $params = [];
        $i      = 0;

        foreach ($conditions as $field => $value) {
            $key = ":w{$i}";

            if (is_array($value) && isset($value['op'])) {
                // Condition avec opérateur custom : ['op' => '>=', 'val' => 500]
                $parts[]       = "`{$field}` {$value['op']} {$key}";
                $params[$key]  = $value['val'];
            } elseif (is_null($value)) {
                $parts[] = "`{$field}` IS NULL";
            } else {
                $parts[]       = "`{$field}` = {$key}";
                $params[$key]  = $value;
            }

            $i++;
        }

        return [' WHERE ' . implode(' AND ', $parts), $params];
    }

    /**
     * Exécute une requête SQL brute avec paramètres.
     *
     * @param string $sql
     * @param array  $params
     * @return array
     */
    protected function rawQuery(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Exécute une requête SQL brute (INSERT/UPDATE/DELETE) et retourne le rowCount.
     *
     * @param string $sql
     * @param array  $params
     * @return int
     */
    protected function rawExecute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}
