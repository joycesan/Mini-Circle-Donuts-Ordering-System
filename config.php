<?php
// Basic app configuration. Copy .env.example to .env and edit values.
date_default_timezone_set('Asia/Manila');

function load_env_file(): array {
    static $env = null;
    if ($env !== null) return $env;
    $env = [];
    $file = dirname(__DIR__) . '/.env';
    if (!file_exists($file)) {
        $file = dirname(__DIR__) . '/.env.example';
    }
    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim(trim($value), "\"'");
            $env[$key] = $value;
        }
    }
    return $env;
}

function env_value(string $key, string $default = ''): string {
    $env = load_env_file();
    return $env[$key] ?? getenv($key) ?: $default;
}

define('APP_NAME', env_value('APP_NAME', 'Ukay Chic Closet'));
define('APP_URL', rtrim(env_value('APP_URL', 'http://localhost/mini-circle-ordering-system'), '/'));
define('APP_ENV', env_value('APP_ENV', 'local'));

define('DB_HOST', env_value('DB_HOST', 'localhost'));
define('DB_NAME', env_value('DB_NAME', 'mini_circle_orders'));
define('DB_USER', env_value('DB_USER', 'root'));
define('DB_PASS', env_value('DB_PASS', ''));

define('PAYMONGO_PUBLIC_KEY', env_value('PAYMONGO_PUBLIC_KEY', ''));
define('PAYMONGO_SECRET_KEY', env_value('PAYMONGO_SECRET_KEY', ''));
define('PAYMONGO_WEBHOOK_SECRET', env_value('PAYMONGO_WEBHOOK_SECRET', ''));

const MAX_UPLOAD_SIZE = 5 * 1024 * 1024; // 5 MB
const ALLOWED_IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
?>