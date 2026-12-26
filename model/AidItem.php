<?php
require_once __DIR__ . '/DBConnection.php';

/** Entity: an available aid item. */
class AidItem
{
    public const TYPES = ['Food', 'Medicine', 'Clothes', 'Blankets', 'Hygiene Kit'];

    private static function db(): PDO
    {
        return DBConnection::getInstance()->getConnection();
    }

    public static function createAidItem(array $d): void
    {
        $stmt = self::db()->prepare(
            'INSERT INTO aid_items (item_name, item_type, quantity) VALUES (?, ?, ?)');
        $stmt->execute([$d['name'], $d['type'], $d['quantity']]);
    }

    public static function updateAidItem(int $itemId, array $d): void
    {
        $stmt = self::db()->prepare(
            'UPDATE aid_items SET item_name = ?, item_type = ?, quantity = ? WHERE item_id = ?');
        $stmt->execute([$d['name'], $d['type'], $d['quantity'], $itemId]);
    }

    public static function getAll(): array
    {
        return self::db()->query('SELECT * FROM aid_items ORDER BY item_type, item_name')
                         ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function stockByType(string $type): int
    {
        $stmt = self::db()->prepare('SELECT COALESCE(SUM(quantity), 0) FROM aid_items WHERE item_type = ?');
        $stmt->execute([$type]);
        return (int) $stmt->fetchColumn();
    }

    public static function getStockLevels(): array
    {
        return self::db()->query('SELECT item_type, SUM(quantity) AS total FROM aid_items GROUP BY item_type')
                         ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
