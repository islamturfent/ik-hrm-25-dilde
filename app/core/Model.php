<?php
/**
 * Base Model
 * Provides common CRUD operations via PDO.
 * All models extend this class and set $table.
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
class Model
{
    protected string $table      = '';
    protected string $primaryKey = 'id';

    /** Get the PDO instance */
    protected function db(): PDO
    {
        return Database::getInstance();
    }

    /** The company_id for multi-tenancy scoping */
    protected function companyId(): int
    {
        return Auth::companyId() ?? 0;
    }

    // ── Queries ────────────────────────────────────────────────────────────

    /** Find a single record by PK, scoped to current company */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ? AND company_id = ? LIMIT 1";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$id, $this->companyId()]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Find without company scoping (for super_admin or cross-company lookups) */
    public function findGlobal(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ? LIMIT 1";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Fetch all rows for current company (optional extra WHERE conditions) */
    public function all(array $conditions = [], string $orderBy = '', int $limit = 0, int $offset = 0): array
    {
        [$where, $bindings] = $this->buildWhere(array_merge(['company_id' => $this->companyId()], $conditions));
        $sql = "SELECT * FROM {$this->table}{$where}";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        if ($limit)   $sql .= " LIMIT {$limit}";
        if ($offset)  $sql .= " OFFSET {$offset}";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($bindings);
        return $stmt->fetchAll();
    }

    /** Count rows matching conditions (company-scoped) */
    public function count(array $conditions = []): int
    {
        [$where, $bindings] = $this->buildWhere(array_merge(['company_id' => $this->companyId()], $conditions));
        $stmt = $this->db()->prepare("SELECT COUNT(*) FROM {$this->table}{$where}");
        $stmt->execute($bindings);
        return (int) $stmt->fetchColumn();
    }

    /** Find rows by a single column value (company-scoped) */
    public function where(string $column, mixed $value): array
    {
        return $this->all([$column => $value]);
    }

    /** Find first row matching a column value */
    public function firstWhere(string $column, mixed $value): ?array
    {
        [$where, $bindings] = $this->buildWhere([
            'company_id' => $this->companyId(),
            $column      => $value,
        ]);
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table}{$where} LIMIT 1");
        $stmt->execute($bindings);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Alias for firstWhere */
    public function findBy(string $column, mixed $value): ?array
    {
        return $this->firstWhere($column, $value);
    }

    /** Find first row matching conditions (company-scoped) */
    public function first(array $conditions = []): ?array
    {
        $rows = $this->all($conditions, '', 1);
        return $rows[0] ?? null;
    }

    /** Run a custom SELECT query and return all rows */
    public function query(string $sql, array $bindings = []): array
    {
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($bindings);
        return $stmt->fetchAll();
    }

    /** Run a custom SELECT query and return the first row */
    public function queryFirst(string $sql, array $bindings = []): ?array
    {
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($bindings);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // ── Mutations ─────────────────────────────────────────────────────────

    /** Insert a new row; auto-adds company_id and timestamps */
    public function create(array $data): int
    {
        $data['company_id']  = $data['company_id'] ?? $this->companyId();
        $data['created_at']  = $data['created_at']  ?? date('Y-m-d H:i:s');
        $data['updated_at']  = $data['updated_at']  ?? date('Y-m-d H:i:s');

        $columns  = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $stmt = $this->db()->prepare(
            "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})"
        );
        $stmt->execute(array_values($data));
        return (int) $this->db()->lastInsertId();
    }

    /** Update a row by PK (company-scoped) */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        unset($data[$this->primaryKey], $data['company_id'], $data['created_at']);

        $set = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $sql = "UPDATE {$this->table} SET {$set} WHERE {$this->primaryKey} = ? AND company_id = ?";

        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([...array_values($data), $id, $this->companyId()]);
    }

    /** Delete a row by PK (company-scoped) */
    public function delete(int $id): bool
    {
        $stmt = $this->db()->prepare(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ? AND company_id = ?"
        );
        return $stmt->execute([$id, $this->companyId()]);
    }

    // ── Pagination ────────────────────────────────────────────────────────

    /** Return paginated results and pagination meta */
    public function paginate(int $page = 1, array $conditions = [], string $orderBy = ''): array
    {
        $perPage = ITEMS_PER_PAGE;
        $offset  = ($page - 1) * $perPage;
        $total   = $this->count($conditions);
        $rows    = $this->all($conditions, $orderBy, $perPage, $offset);

        return [
            'data'         => $rows,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => max(1, (int) ceil($total / $perPage)),
        ];
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    /** Build WHERE clause from key-value conditions */
    private function buildWhere(array $conditions): array
    {
        if (empty($conditions)) return ['', []];

        $parts    = [];
        $bindings = [];
        foreach ($conditions as $col => $val) {
            if ($val === null) {
                $parts[] = "{$col} IS NULL";
            } else {
                $parts[]    = "{$col} = ?";
                $bindings[] = $val;
            }
        }
        return [' WHERE ' . implode(' AND ', $parts), $bindings];
    }
}
