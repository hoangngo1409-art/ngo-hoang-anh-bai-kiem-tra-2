<?php
class Product
{
    public static function all(): array
    {
        return db()->query('SELECT * FROM products ORDER BY id')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
