<?php
/**
 * Company Model
 */
class Company extends Model
{
    protected string $table = 'companies';

    public function find(int $id): ?array
    {
        return $this->findGlobal($id);
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
        $data['updated_at'] = $data['updated_at'] ?? date('Y-m-d H:i:s');

        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $stmt = $this->db()->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));
        return (int) $this->db()->lastInsertId();
    }

    public function updateCompany(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        unset($data['id'], $data['created_at']);

        $set = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $sql = "UPDATE {$this->table} SET {$set} WHERE id = ?";

        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([...array_values($data), $id]);
    }
}
