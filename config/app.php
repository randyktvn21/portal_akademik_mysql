<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function env_value(string $key, ?string $default = null): ?string
{
    static $loaded = false;
    static $values = [];

    if (!$loaded) {
        $envFile = dirname(__DIR__) . '/.env';
        if (is_file($envFile)) {
            foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }
                [$name, $value] = array_map('trim', explode('=', $line, 2));
                $values[$name] = trim($value, "\"'");
            }
        }
        $loaded = true;
    }

    $runtime = getenv($key);
    if ($runtime !== false) {
        return $runtime;
    }
    return $values[$key] ?? $default;
}

define('APP_NAME', env_value('APP_NAME', 'KAMPUSKU Academic'));
define('APP_URL', rtrim((string) env_value('APP_URL', 'http://localhost/portal_akademik_mysql'), '/'));
define('APP_ENV', env_value('APP_ENV', 'production'));

date_default_timezone_set('Asia/Jakarta');
