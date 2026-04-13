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

$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($id === false || $id === null) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Invalid student ID.'];
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$course = trim($_POST['course'] ?? '');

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
    $stmt = $mysqli->prepare(
        'UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?'
    );
    $stmt->bind_param('sssi', $name, $email, $course, $id);
    $stmt->execute();
    $updatedRows = $stmt->affected_rows;
    $stmt->close();

    if ($updatedRows > 0) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Student record updated successfully.'];
        header('Location: index.php');
        exit;
    }

    $checkStmt = $mysqli->prepare('SELECT id FROM students WHERE id = ? LIMIT 1');
    $checkStmt->bind_param('i', $id);
    $checkStmt->execute();
    $existingStudent = $checkStmt->get_result()->fetch_assoc();
    $checkStmt->close();

    if ($existingStudent) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'No changes were made.'];
        header('Location: index.php');
        exit;
    }

    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Student record not found.'];
    header('Location: index.php');
    exit;
} catch (mysqli_sql_exception $exception) {
    if ((int) $exception->getCode() === 1062) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Email already exists.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to update student record.'];
    }
}

header('Location: index.php');
exit;
