<?php
declare(strict_types=1);

require __DIR__ . '/config/auth.php';
require __DIR__ . '/config/database.php';

redirectIfAuthenticated();
ensureSessionStarted();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$csrfToken = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)) {
    $_SESSION['flash_register'] = ['type' => 'error', 'message' => 'Invalid request token.'];
    header('Location: register.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$_SESSION['old_register_input'] = [
    'username' => $username,
];

if ($username === '' || $password === '' || $confirmPassword === '') {
    $_SESSION['flash_register'] = ['type' => 'error', 'message' => 'All fields are required.'];
    header('Location: register.php');
    exit;
}

if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
    $_SESSION['flash_register'] = [
        'type' => 'error',
        'message' => 'Username must be 3-30 characters and can only contain letters, numbers, and underscore.',
    ];
    header('Location: register.php');
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['flash_register'] = ['type' => 'error', 'message' => 'Password must be at least 8 characters.'];
    header('Location: register.php');
    exit;
}

if (!hash_equals($password, $confirmPassword)) {
    $_SESSION['flash_register'] = ['type' => 'error', 'message' => 'Passwords do not match.'];
    header('Location: register.php');
    exit;
}

try {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
    $stmt->bind_param('ss', $username, $passwordHash);
    $stmt->execute();
    $stmt->close();

    unset($_SESSION['old_register_input']);
    $_SESSION['flash_login'] = ['type' => 'success', 'message' => 'Registration successful. You can now log in.'];
    header('Location: login.php');
    exit;
} catch (mysqli_sql_exception $exception) {
    if ((int) $exception->getCode() === 1062) {
        $_SESSION['flash_register'] = ['type' => 'error', 'message' => 'Username is already taken.'];
    } else {
        $_SESSION['flash_register'] = ['type' => 'error', 'message' => 'Failed to register account.'];
    }
}

header('Location: register.php');
exit;
