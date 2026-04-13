<?php
declare(strict_types=1);

require __DIR__ . '/config/auth.php';
require __DIR__ . '/config/database.php';

ensureSessionStarted();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$csrfToken = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)) {
    $_SESSION['flash_login'] = ['type' => 'error', 'message' => 'Invalid request token.'];
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$_SESSION['old_login_username'] = $username;

if ($username === '' || $password === '') {
    $_SESSION['flash_login'] = ['type' => 'error', 'message' => 'Username and password are required.'];
    header('Location: login.php');
    exit;
}

try {
    $stmt = $mysqli->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} catch (mysqli_sql_exception $exception) {
    $_SESSION['flash_login'] = [
        'type' => 'error',
        'message' => 'Login is unavailable. Please run database/setup.sql to create the users table.',
    ];
    header('Location: login.php');
    exit;
}

if (!$user || !password_verify($password, (string) $user['password_hash'])) {
    $_SESSION['flash_login'] = ['type' => 'error', 'message' => 'Invalid username or password.'];
    header('Location: login.php');
    exit;
}

if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $userId = (int) $user['id'];

    $rehashStmt = $mysqli->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
    $rehashStmt->bind_param('si', $passwordHash, $userId);
    $rehashStmt->execute();
    $rehashStmt->close();
}

unset($_SESSION['old_login_username']);
loginUser((int) $user['id'], (string) $user['username']);
ensureCsrfToken();

$_SESSION['flash'] = ['type' => 'success', 'message' => 'Welcome, ' . (string) $user['username'] . '.'];

header('Location: index.php');
exit;
