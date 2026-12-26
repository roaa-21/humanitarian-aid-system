<?php
/** Shared helpers for the pages (session, permissions, layout). */
session_start();

function requireRole(string $role): void
{
    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: dashboard.php');
        exit;
    }
}

function requireAnyRole(array $roles): void
{
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        header('Location: dashboard.php');
        exit;
    }
}

function h($value): string
{
    return htmlspecialchars((string) $value);
}

function pageStart(string $title): void
{
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . h($title) . '</title><link rel="stylesheet" href="style.css"></head>'
       . '<body><main class="card wide"><a href="dashboard.php">Back to dashboard</a>'
       . '<h1>' . h($title) . '</h1>';
}

function pageEnd(): void
{
    echo '</main></body></html>';
}

function showMessage(string $text, bool $success = false): void
{
    if ($text !== '') {
        echo '<p class="' . ($success ? 'success' : 'error') . '">' . h($text) . '</p>';
    }
}
