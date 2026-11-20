<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('wanasabadaya_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Strict',
    ]);
    session_start();
}
require_once __DIR__ . '/../config/functions.php';

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool {
    return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function destroy_admin_session(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Strict',
        ]);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function require_admin(): void {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    $now = time();
    $adminId = filter_var($_SESSION['admin_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $userAgent = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    $sessionStarted = (int)($_SESSION['admin_started_at'] ?? 0);
    $lastActivity = (int)($_SESSION['admin_last_activity'] ?? 0);

    if (!$adminId || !$sessionStarted || !$lastActivity ||
        $now - $lastActivity > 900 || $now - $sessionStarted > 28800 ||
        !hash_equals((string)($_SESSION['admin_user_agent'] ?? ''), $userAgent)) {
        destroy_admin_session();
        header('Location: login.php');
        exit;
    }

    try {
        $statement = db()->prepare('SELECT name, password FROM admins WHERE id = ? AND active = 1 LIMIT 1');
        $statement->execute([$adminId]);
        $admin = $statement->fetch();
    } catch (Throwable $exception) {
        $admin = false;
    }

    if (!is_array($admin) || !is_string($_SESSION['admin_password_hash'] ?? null) ||
        !hash_equals($admin['password'], $_SESSION['admin_password_hash'])) {
        destroy_admin_session();
        header('Location: login.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_last_activity'] = $now;
}
