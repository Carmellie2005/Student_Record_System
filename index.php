<?php
declare(strict_types=1);

require __DIR__ . '/config/auth.php';
requireLogin();
ensureCsrfToken();

require __DIR__ . '/config/database.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$oldInput = $_SESSION['old_input'] ?? ['name' => '', 'email' => '', 'course' => ''];
unset($_SESSION['old_input']);

$stmt = $mysqli->prepare('SELECT id, name, email, course, created_at FROM students ORDER BY id DESC');
$stmt->execute();
$students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Record System</title>
    <style>
        :root {
            --card: #ffffff;
            --text: #12203a;
            --muted: #667085;
            --primary: #1d4ed8;
            --secondary: #e4e7ec;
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
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 16px 24px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 10px 20px rgba(16, 24, 40, 0.04);
        }

        h1, h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        p {
            margin-top: 0;
            margin-bottom: 12px;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
            gap: 16px;
            align-items: start;
        }

        @media (max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }

        .flash {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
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
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 15px;
        }

        button,
        .btn-link {
            border: 0;
            border-radius: 8px;
            padding: 9px 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            line-height: 1.2;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-logout {
            background: #f3f4f6;
            color: #1f2937;
        }

        .btn-view {
            background: #ecfdf3;
            color: #067647;
        }

        .btn-edit {
            background: #eff4ff;
            color: #1d4ed8;
        }

        .btn-delete {
            background: #fee4e2;
            color: var(--danger);
        }

        .table-wrap {
            overflow: auto;
            border: 1px solid var(--border);
            border-radius: 8px;
            max-height: 68vh;
            background: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
            font-size: 14px;
        }

        th {
            position: sticky;
            top: 0;
            background: #f8fafc;
            z-index: 1;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .inline-form {
            display: inline;
        }

        .empty {
            color: var(--muted);
            font-style: italic;
        }

        .modal {
            position: fixed;
            inset: 0;
            display: none;
            z-index: 1000;
        }

        .modal.open {
            display: block;
        }

        .modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.42);
        }

        .modal-dialog {
            position: relative;
            width: min(560px, calc(100% - 32px));
            margin: 8vh auto 0;
            background: #fff;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 30px rgba(15, 23, 42, 0.2);
            padding: 18px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .modal-title {
            margin: 0;
        }

        .modal-close {
            background: var(--secondary);
            color: #344054;
            border: none;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            font-size: 16px;
            line-height: 1;
            font-weight: 700;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            background: var(--secondary);
            color: #344054;
        }

        body.modal-open {
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header-row">
                <h1>Student Record System</h1>
                <a class="btn-link btn-logout" href="logout.php">Logout</a>
            </div>
            <p>Add, view, update, and delete student records using native PHP + MySQLi.</p>

            <?php if ($flash): ?>
                <div class="flash <?= htmlspecialchars($flash['type']) ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="layout">
            <div class="card">
                <h2>Students</h2>

                <?php if (!$students): ?>
                    <p class="empty">No records yet.</p>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?= (int) $student['id'] ?></td>
                                        <td><?= htmlspecialchars($student['name']) ?></td>
                                        <td><?= htmlspecialchars($student['email']) ?></td>
                                        <td><?= htmlspecialchars($student['course']) ?></td>
                                        <td><?= htmlspecialchars($student['created_at']) ?></td>
                                        <td>
                                            <div class="actions">
                                                <a class="btn-link btn-view" href="view.php?id=<?= (int) $student['id'] ?>">View</a>
                                                <button
                                                    type="button"
                                                    class="btn-link btn-edit edit-trigger"
                                                    data-id="<?= (int) $student['id'] ?>"
                                                    data-name="<?= htmlspecialchars($student['name'], ENT_QUOTES) ?>"
                                                    data-email="<?= htmlspecialchars($student['email'], ENT_QUOTES) ?>"
                                                    data-course="<?= htmlspecialchars($student['course'], ENT_QUOTES) ?>"
                                                >
                                                    Edit
                                                </button>
                                                <form class="inline-form" action="delete_student.php" method="POST" onsubmit="return confirm('Delete this student?');">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                                    <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                                                    <button class="btn-delete" type="submit">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2>Add Student</h2>
                <form action="create_student.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                    <div>
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" required value="<?= htmlspecialchars($oldInput['name']) ?>">
                    </div>

                    <div>
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required value="<?= htmlspecialchars($oldInput['email']) ?>">
                    </div>

                    <div>
                        <label for="course">Course</label>
                        <input id="course" name="course" type="text" required value="<?= htmlspecialchars($oldInput['course']) ?>">
                    </div>

                    <div>
                        <button class="btn-primary" type="submit">Save Student</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="edit-modal" class="modal" aria-hidden="true">
        <div class="modal-backdrop" data-close-modal="true"></div>
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title">
            <div class="modal-header">
                <h2 id="edit-modal-title" class="modal-title">Edit Student</h2>
                <button type="button" class="modal-close" data-close-modal="true">&times;</button>
            </div>

            <form action="update_student.php" method="POST" id="edit-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id" id="edit-id" value="">

                <div>
                    <label for="edit-name">Name</label>
                    <input id="edit-name" name="name" type="text" required>
                </div>

                <div>
                    <label for="edit-email">Email</label>
                    <input id="edit-email" name="email" type="email" required>
                </div>

                <div>
                    <label for="edit-course">Course</label>
                    <input id="edit-course" name="course" type="text" required>
                </div>

                <div class="modal-actions">
                    <button class="btn-primary" type="submit">Update Student</button>
                    <button class="btn-secondary" type="button" data-close-modal="true">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('edit-modal');
            const editId = document.getElementById('edit-id');
            const editName = document.getElementById('edit-name');
            const editEmail = document.getElementById('edit-email');
            const editCourse = document.getElementById('edit-course');
            const editButtons = document.querySelectorAll('.edit-trigger');
            const closeButtons = document.querySelectorAll('[data-close-modal="true"]');

            if (!modal || !editId || !editName || !editEmail || !editCourse) {
                return;
            }

            function openModal(student) {
                editId.value = student.id;
                editName.value = student.name;
                editEmail.value = student.email;
                editCourse.value = student.course;

                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('modal-open');
                editName.focus();
            }

            function closeModal() {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('modal-open');
            }

            editButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    openModal({
                        id: button.dataset.id || '',
                        name: button.dataset.name || '',
                        email: button.dataset.email || '',
                        course: button.dataset.course || ''
                    });
                });
            });

            closeButtons.forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal.classList.contains('open')) {
                    closeModal();
                }
            });

            const params = new URLSearchParams(window.location.search);
            const editIdFromUrl = params.get('edit_id');
            if (editIdFromUrl && /^[0-9]+$/.test(editIdFromUrl)) {
                const targetButton = document.querySelector('.edit-trigger[data-id="' + editIdFromUrl + '"]');
                if (targetButton) {
                    targetButton.click();
                }
            }
        }());
    </script>
</body>
</html>
