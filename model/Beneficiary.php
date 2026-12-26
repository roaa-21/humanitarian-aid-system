<?php
require_once __DIR__ . '/DBConnection.php';

/** Entity: a person who needs aid. */
class Beneficiary
{
    public static function findByUserId(int $userId): ?array
    {
        $db = DBConnection::getInstance()->getConnection();
        $stmt = $db->prepare('SELECT * FROM beneficiaries WHERE user_id = ?');
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private static function db(): PDO
    {
        return DBConnection::getInstance()->getConnection();
    }

    public static function findByNationalId(string $nationalId): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM beneficiaries WHERE national_id = ?');
        $stmt->execute([$nationalId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function getAll(): array
    {
        return self::db()->query('SELECT * FROM beneficiaries ORDER BY beneficiary_id')
                         ->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Beneficiary accounts that are free, or already linked to this record. */
    public static function availableAccounts(int $beneficiaryId): array
    {
        $stmt = self::db()->prepare(
            "SELECT u.user_id, u.username FROM users u
             LEFT JOIN beneficiaries b ON b.user_id = u.user_id
             WHERE u.role = 'Beneficiary' AND (b.beneficiary_id IS NULL OR b.beneficiary_id = ?)");
        $stmt->execute([$beneficiaryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function values(array $d): array
    {
        return [$d['userId'] ?: null, $d['name'], $d['nationalId'], $d['phone'], $d['address'], $d['familySize']];
    }

    public static function createBeneficiary(array $d): void
    {
        self::db()->prepare(
            'INSERT INTO beneficiaries (user_id, name, national_id, phone, address, family_size)
             VALUES (?, ?, ?, ?, ?, ?)')->execute(self::values($d));
    }

    public static function updateBeneficiary(int $id, array $d): void
    {
        self::db()->prepare(
            'UPDATE beneficiaries SET user_id = ?, name = ?, national_id = ?, phone = ?, address = ?,
             family_size = ? WHERE beneficiary_id = ?')->execute(array_merge(self::values($d), [$id]));
    }
}
