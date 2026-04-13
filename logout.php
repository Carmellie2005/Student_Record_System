<?php
declare(strict_types=1);

require __DIR__ . '/config/auth.php';

logoutUser();
ensureSessionStarted();

$_SESSION['flash_login'] = ['type' => 'success', 'message' => 'You have been logged out.'];

header('Location: login.php');
exit;
