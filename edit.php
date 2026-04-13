<?php
declare(strict_types=1);

require __DIR__ . '/config/auth.php';
requireLogin();
ensureCsrfToken();

require __DIR__ . '/config/database.php';

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($id === false || $id === null) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Invalid student ID.'];
    header('Location: index.php');
    exit;
}

$stmt = $mysqli->prepare('SELECT id, name, email, course FROM students WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Student record not found.'];
    header('Location: index.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$oldInput = $_SESSION['update_old_input'][$id] ?? null;
unset($_SESSION['update_old_input'][$id]);

$nameValue = $oldInput['name'] ?? $student['name'];
$emailValue = $oldInput['email'] ?? $student['email'];
$courseValue = $oldInput['course'] ?? $student['course'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        :root {
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #12203a;
            --muted: #667085;
            --primary: #1d4ed8;
            --danger: #b42318;
            --success: #067647;
            --border: #d0d5dd;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(145deg, #f8fbff 0%, #eef3f9 100%);
            color: var(--text);
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 16px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 10px 20px rgba(16, 24, 40, 0.04);
        }

        h1 {
            margin-top: 0;
        }

        .flash {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-weight: 600;
        }

        .flash.success {
            background: #ecfdf3;
            color: var(--success);
            border: 1px solid #abefc6;
        }

        .flash.error {
            background: #fef3f2;
            color: var(--danger);
            border: 1px solid #fecdca;
        }

        form {
            display: grid;
            gap: 12px;
        }

        label {
            font-size: 14px;
            color: var(--muted);
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 15px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        button,
        .btn-link {
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-secondary {
            background: #e4e7ec;
            color: #344054;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Edit Student #<?= (int) $student['id'] ?></h1>

            <?php if ($flash): ?>
                <div class="flash <?= htmlspecialchars($flash['type']) ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form action="update_student.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">

                <div>
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" required value="<?= htmlspecialchars($nameValue) ?>">
                </div>

                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" required value="<?= htmlspecialchars($emailValue) ?>">
                </div>

                <div>
                    <label for="course">Course</label>
                    <input id="course" name="course" type="text" required value="<?= htmlspecialchars($courseValue) ?>">
                </div>

                <div class="actions">
                    <button class="btn-primary" type="submit">Update Student</button>
                    <a class="btn-link btn-secondary" href="index.php">Back to List</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
