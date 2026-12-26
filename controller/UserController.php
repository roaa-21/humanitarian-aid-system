<?php
require_once __DIR__ . '/../model/User.php';

/** Control: user account logic. */
class UserController
{
    public const ROLES = ['Administrator', 'Aid Worker', 'Beneficiary'];

    /** Adds a new user. Returns 'ok', 'invalid' or 'exists'. */
    public function addUser(array $data): string
    {
        if (!$this->validateData(0, $data)) {
            return 'invalid';
        }
        if (User::findByUsername($data['username']) !== null) {
            return 'exists';
        }
        User::createUser($data);
        return 'ok';
    }

    /** Updates an existing user. Returns 'ok', 'invalid' or 'exists'. */
    public function updateUser(int $id, array $data): string
    {
        if (!$this->validateData($id, $data)) {
            return 'invalid';
        }
        $found = User::findByUsername($data['username']);
        if ($found !== null && $found->userId !== $id) {
            return 'exists';
        }
        User::updateUser($id, $data);
        return 'ok';
    }

    /** An administrator cannot delete his own account. */
    public function deleteUser(int $userId, int $currentUserId): bool
    {
        if ($userId === $currentUserId) {
            return false;
        }
        User::deleteUser($userId);
        return true;
    }

    public function getAllUsers(): array
    {
        return User::getAll();
    }

    private function validateData(int $id, array $d): bool
    {
        $passwordOk = strlen($d['password']) >= 6 || ($id > 0 && $d['password'] === '');
        return $d['username'] !== '' && $passwordOk && in_array($d['role'], self::ROLES, true);
    }
}
