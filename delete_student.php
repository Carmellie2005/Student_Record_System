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

try {
    $stmt = $mysqli->prepare('DELETE FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $deletedRows = $stmt->affected_rows;
    $stmt->close();

    if ($deletedRows > 0) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Student record deleted successfully.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Student record not found.'];
    }
} catch (mysqli_sql_exception $exception) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to delete student record.'];
}

header('Location: index.php');
exit;
