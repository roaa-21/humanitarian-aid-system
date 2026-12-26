<?php
require_once __DIR__ . '/DBConnection.php';

/** Entity: a system user account. */
class User
{
    public int $userId;
    public string $username;
    public string $passwordHash;
    public string $role;

    public static function findByUsername(string $username): ?User
    {
        $db = DBConnection::getInstance()->getConnection();
        // Prepared statement: protects against SQL injection.
        $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $user = new User();
        $user->userId = (int) $row['user_id'];
        $user->username = $row['username'];
        $user->passwordHash = $row['password_hash'];
        $user->role = $row['role'];
        return $user;
    }

    public static function getAll(): array
    {
        return DBConnection::getInstance()->getConnection()
            ->query('SELECT user_id, username, role FROM users ORDER BY user_id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function createUser(array $d): void
    {
        $stmt = DBConnection::getInstance()->getConnection()
            ->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
        $stmt->execute([$d['username'], password_hash($d['password'], PASSWORD_DEFAULT), $d['role']]);
    }

    public static function updateUser(int $userId, array $d): void
    {
        $db = DBConnection::getInstance()->getConnection();
        $db->prepare('UPDATE users SET username = ?, role = ? WHERE user_id = ?')
           ->execute([$d['username'], $d['role'], $userId]);
        if ($d['password'] !== '') {   // empty field = keep the old password
            $db->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')
               ->execute([password_hash($d['password'], PASSWORD_DEFAULT), $userId]);
        }
    }

    public static function deleteUser(int $userId): void
    {
        DBConnection::getInstance()->getConnection()
            ->prepare('DELETE FROM users WHERE user_id = ?')->execute([$userId]);
    }
}
