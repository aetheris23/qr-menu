<?php
$GLOBALS['_ENV_APP'] = [];
$envFile = __DIR__ . '/../.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $GLOBALS['_ENV_APP'][trim($k)] = trim($v);
    }
}
function env(string $key, $default = null) { return $GLOBALS['_ENV_APP'][$key] ?? $default; }

function detect_base_url(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $base   = rtrim(dirname(dirname($script)), '/');   // buang /public/index.php → sisa /qr-menu
    return $scheme . '://' . $host . $base;
}

spl_autoload_register(function ($class) {
    $map = ['App\\' => __DIR__ . '/../app/', 'Core\\' => __DIR__ . '/'];
    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) { require $file; return; }
        }
    }
});

define('APP_NAME', env('APP_NAME', 'MenuQR'));
$appUrl = env('APP_URL', 'auto');
define('BASE_URL', ($appUrl === '' || $appUrl === 'auto') ? detect_base_url() : rtrim($appUrl, '/'));
define('BASE_PATH', (string)parse_url(BASE_URL, PHP_URL_PATH));
define('TRIAL_DAYS', (int)env('TRIAL_DAYS', 7));
define('UPLOAD_PATH', __DIR__ . '/../public/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');

date_default_timezone_set('Asia/Jakarta');

// Hardening cookie sesi
$secure = (($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $secure]);
if (session_status() === PHP_SESSION_NONE) session_start();

require __DIR__ . '/helpers.php';

// ===== KILL SWITCH: putus total sebelum apa pun menyentuh database =====
$__path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (!str_ends_with($__path, '/panic') && Core\KillSwitch::active()) {
    Core\KillSwitch::renderLocked();   // berhenti di sini — DB tak pernah dihubungi
}
Core\Security::scan();                 // sentinel memantau setiap request