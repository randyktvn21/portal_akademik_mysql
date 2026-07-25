<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function attempt_login(string $username, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE username = ? AND status = ? LIMIT 1');
    $stmt->execute([$username, 'aktif']);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);
    unset($user['password']);
    $_SESSION['user'] = $user;
    return true;
}

function require_login(): void
{
    if (!current_user()) {
        flash('warning', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }
}

function require_role(string|array $roles): void
{
    require_login();
    $roles = (array) $roles;
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        exit('Akses ditolak.');
    }
}

function role_home(string $role): string
{
    return match ($role) {
        'admin' => 'admin/dashboard.php',
        'dosen' => 'dosen/dashboard.php',
        default => 'mahasiswa/dashboard.php',
    };
}
