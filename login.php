<?php
declare(strict_types=1);

require __DIR__ . '/config/auth.php';

redirectIfAuthenticated();
ensureCsrfToken();

$flash = $_SESSION['flash_login'] ?? null;
unset($_SESSION['flash_login']);

$oldUsername = $_SESSION['old_login_username'] ?? '';
unset($_SESSION['old_login_username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Record System</title>
    <style>
        :root {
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
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(145deg, #f8fbff 0%, #eef3f9 100%);
            color: var(--text);
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 430px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 10px 20px rgba(16, 24, 40, 0.04);
        }

        h1 {
            margin: 0 0 8px;
        }

        p {
            margin-top: 0;
            color: var(--muted);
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

        button {
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            font-weight: 600;
            cursor: pointer;
            background: var(--primary);
            color: #fff;
        }

        .hint {
            margin-top: 14px;
            font-size: 13px;
            color: var(--muted);
        }

        .hint a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .hint a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Student Login</h1>
        <p>Log in to access the Student Record System.</p>

        <?php if ($flash): ?>
            <div class="flash <?= htmlspecialchars($flash['type']) ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div>
                <label for="username">Username</label>
                <input id="username" name="username" type="text" required value="<?= htmlspecialchars($oldUsername) ?>">
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>

            <button type="submit">Log In</button>
        </form>

        <p class="hint">No account yet? <a href="register.php">Create one here</a>.</p>
        <p class="hint"><strong>Optional default:</strong> username <code>admin</code>, password <code>admin123</code>.</p>
    </div>
</body>
</html>
