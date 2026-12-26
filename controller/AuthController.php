<?php
require_once __DIR__ . '/../model/User.php';

/** Control: login and logout logic. */
class AuthController
{
    public function login(string $username, string $password): ?User
    {
        $user = User::findByUsername($username);
        if ($user !== null && $this->verifyPassword($password, $user->passwordHash)) {
            return $user;
        }
        return null;
    }

    private function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
