<?php
require_once __DIR__ . '/DBConnection.php';

/** Entity: an aid request. */
class AidRequest
{
    private static function db(): PDO
    {
        return DBConnection::getInstance()->getConnection();
    }

    public static function createRequest(int $beneficiaryId, array $d): int
    {
        $stmt = self::db()->prepare(
            "INSERT INTO aid_requests (beneficiary_id, aid_type, quantity, notes, request_date, status)
             VALUES (?, ?, ?, ?, CURDATE(), 'Pending')");
        $stmt->execute([$beneficiaryId, $d['aidType'], $d['quantity'], $d['notes']]);
        return (int) self::db()->lastInsertId();
    }

    public static function findByBeneficiary(int $beneficiaryId): array
    {
        $stmt = self::db()->prepare(
            'SELECT * FROM aid_requests WHERE beneficiary_id = ? ORDER BY request_id DESC');
        $stmt->execute([$beneficiaryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findByStatus(string $status): array
    {
        $stmt = self::db()->prepare(
            'SELECT r.*, b.name, b.family_size FROM aid_requests r
             JOIN beneficiaries b ON b.beneficiary_id = r.beneficiary_id
             WHERE r.status = ? ORDER BY r.request_id');
        $stmt->execute([$status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $requestId): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM aid_requests WHERE request_id = ?');
        $stmt->execute([$requestId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function setStatus(int $requestId, string $status): void
    {
        $stmt = self::db()->prepare('UPDATE aid_requests SET status = ? WHERE request_id = ?');
        $stmt->execute([$status, $requestId]);
    }

    /** Quantity already promised to approved requests of one type. */
    public static function approvedQuantity(string $aidType): int
    {
        $stmt = self::db()->prepare(
            "SELECT COALESCE(SUM(quantity), 0) FROM aid_requests WHERE aid_type = ? AND status = 'Approved'");
        $stmt->execute([$aidType]);
        return (int) $stmt->fetchColumn();
    }

    public static function countByStatus(): array
    {
        return self::db()->query('SELECT status, COUNT(*) AS total FROM aid_requests GROUP BY status')
                         ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
