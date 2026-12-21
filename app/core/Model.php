<?php
declare(strict_types=1);

abstract class Model
{
    protected static string $table;
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    protected function findRow(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM ' . static::$table . ' WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM ' . static::$table . ' WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() === 1;
    }
}
