<?php
declare(strict_types=1);

function ensureSessionStarted(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_strict_mode', '1');
        session_start();
    }
}

function ensureCsrfToken(): void
{
    ensureSessionStarted();

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function requireLogin(): void
{
    ensureSessionStarted();

    if (empty($_SESSION['auth_user'])) {
        $_SESSION['flash_login'] = ['type' => 'error', 'message' => 'Please log in first.'];
        header('Location: login.php');
        exit;
    }
}

function redirectIfAuthenticated(): void
{
    ensureSessionStarted();

    if (!empty($_SESSION['auth_user'])) {
        header('Location: index.php');
        exit;
    }
}

function loginUser(int $userId, string $username): void
{
    ensureSessionStarted();
    session_regenerate_id(true);

    $_SESSION['auth_user'] = [
        'id' => $userId,
        'username' => $username,
        'logged_in_at' => date('Y-m-d H:i:s'),
    ];
}

function logoutUser(): void
{
    ensureSessionStarted();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
}
