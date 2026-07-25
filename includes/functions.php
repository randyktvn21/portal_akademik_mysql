<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/database.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function pull_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Token keamanan tidak valid. Silakan muat ulang halaman.');
    }
}

function grade_from_score(?float $score): array
{
    if ($score === null) {
        return ['-', 0.0];
    }
    return match (true) {
        $score >= 85 => ['A', 4.00],
        $score >= 80 => ['A-', 3.75],
        $score >= 75 => ['B+', 3.50],
        $score >= 70 => ['B', 3.00],
        $score >= 65 => ['B-', 2.75],
        $score >= 60 => ['C+', 2.50],
        $score >= 55 => ['C', 2.00],
        $score >= 45 => ['D', 1.00],
        default => ['E', 0.00],
    };
}

function calculate_gpa(array $rows): float
{
    $totalQuality = 0.0;
    $totalCredits = 0;
    foreach ($rows as $row) {
        if ($row['bobot'] === null || $row['nilai_huruf'] === null) {
            continue;
        }
        $credits = (int) $row['sks'];
        $totalQuality += $credits * (float) $row['bobot'];
        $totalCredits += $credits;
    }
    return $totalCredits > 0 ? round($totalQuality / $totalCredits, 2) : 0.0;
}

function active_academic_year(): ?array
{
    $stmt = db()->query('SELECT * FROM tahun_akademik WHERE is_active = 1 LIMIT 1');
    return $stmt->fetch() ?: null;
}

function academic_label(array $row): string
{
    return $row['nama'] . ' - ' . ucfirst($row['semester']);
}
