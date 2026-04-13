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

$stmt = $mysqli->prepare(
    'SELECT id, name, email, course, created_at, updated_at
     FROM students
     WHERE id = ?
     LIMIT 1'
);
$stmt->bind_param('i', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Student record not found.'];
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student</title>
    <style>
        :root {
            --card: #ffffff;
            --text: #12203a;
            --muted: #667085;
            --primary: #1d4ed8;
            --danger: #b42318;
            --border: #d0d5dd;
            --label: #344054;
            --value-bg: #f8fafc;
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
            max-width: 760px;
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
            margin-bottom: 16px;
        }

        .sub {
            margin: 0 0 20px;
            color: var(--muted);
        }

        .details {
            display: grid;
            gap: 10px;
            margin-bottom: 20px;
        }

        .row {
            display: grid;
            grid-template-columns: minmax(120px, 160px) 1fr;
            gap: 10px;
            align-items: center;
        }

        .label {
            color: var(--label);
            font-weight: 600;
        }

        .value {
            background: var(--value-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            word-break: break-word;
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

        .btn-delete {
            background: #fee4e2;
            color: var(--danger);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>View Student #<?= (int) $student['id'] ?></h1>
            <p class="sub">Student record details</p>

            <div class="details">
                <div class="row">
                    <div class="label">Name</div>
                    <div class="value"><?= htmlspecialchars($student['name']) ?></div>
                </div>
                <div class="row">
                    <div class="label">Email</div>
                    <div class="value"><?= htmlspecialchars($student['email']) ?></div>
                </div>
                <div class="row">
                    <div class="label">Course</div>
                    <div class="value"><?= htmlspecialchars($student['course']) ?></div>
                </div>
                <div class="row">
                    <div class="label">Created At</div>
                    <div class="value"><?= htmlspecialchars($student['created_at']) ?></div>
                </div>
                <div class="row">
                    <div class="label">Updated At</div>
                    <div class="value"><?= htmlspecialchars($student['updated_at']) ?></div>
                </div>
            </div>

            <div class="actions">
                <a class="btn-link btn-secondary" href="index.php">Back to List</a>
                <a class="btn-link btn-primary" href="index.php?edit_id=<?= (int) $student['id'] ?>">Edit</a>
                <form action="delete_student.php" method="POST" onsubmit="return confirm('Delete this student?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                    <button class="btn-delete" type="submit">Delete</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
