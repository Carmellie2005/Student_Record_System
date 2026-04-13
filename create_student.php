<?php
declare(strict_types=1);

require __DIR__ . '/config/auth.php';
requireLogin();

require __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$csrfToken = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Invalid request token.'];
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$course = trim($_POST['course'] ?? '');

$_SESSION['old_input'] = [
    'name' => $name,
    'email' => $email,
    'course' => $course,
];

if ($name === '' || $email === '' || $course === '') {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'All fields are required.'];
    header('Location: index.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Please enter a valid email address.'];
    header('Location: index.php');
    exit;
}

try {
    $stmt = $mysqli->prepare('INSERT INTO students (name, email, course) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $email, $course);
    $stmt->execute();
    $stmt->close();

    unset($_SESSION['old_input']);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Student record added successfully.'];
} catch (mysqli_sql_exception $exception) {
    if ((int) $exception->getCode() === 1062) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Email already exists.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to add student record.'];
    }
}

header('Location: index.php');
exit;
