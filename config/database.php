<?php

declare(strict_types=1);

require_once __DIR__ . '/app.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = env_value('DB_HOST', '127.0.0.1');
    $port = env_value('DB_PORT', '3306');
    $name = env_value('DB_DATABASE', 'kampusku_akademik');
    $user = env_value('DB_USERNAME', 'root');
    $pass = env_value('DB_PASSWORD', '');
    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        $detail = APP_ENV === 'development' ? '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>' : '';
        exit('<h2>Koneksi MySQL gagal</h2><p>Periksa konfigurasi file <code>.env</code>, ekstensi <code>pdo_mysql</code>, serta layanan MySQL.</p>' . $detail);
    }
}
