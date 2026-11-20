<?php
declare(strict_types=1);

function database_config(): array {
    static $config = null;
    if ($config !== null) return $config;

    $envFile = __DIR__ . '/../.env';
    $envValues = [];
    if (is_file($envFile)) {
        $parsedValues = parse_ini_file($envFile, false, INI_SCANNER_RAW);
        if (!is_array($parsedValues)) {
            throw new RuntimeException('File .env tidak dapat dibaca. Periksa format konfigurasi.');
        }
        $envValues = $parsedValues;
    }

    $readValue = static function (string $key, string $default) use ($envValues): string {
        $environmentValue = getenv($key);
        if ($environmentValue !== false) return $environmentValue;
        $fileValue = $envValues[$key] ?? $default;
        if (!is_string($fileValue)) {
            throw new RuntimeException('Nilai ' . $key . ' pada .env harus berupa teks.');
        }
        return $fileValue;
    };

    $config = [
        'host' => $readValue('DB_HOST', 'localhost'),
        'port' => $readValue('DB_PORT', '3306'),
        'name' => $readValue('DB_NAME', 'desa_wanasaba_daya'),
        'user' => $readValue('DB_USER', 'root'),
        'pass' => $readValue('DB_PASS', ''),
    ];
    return $config;
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $config = database_config();
    $dsn = 'mysql:host=' . $config['host'] . ';port=' . $config['port'] . ';dbname=' . $config['name'] . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
