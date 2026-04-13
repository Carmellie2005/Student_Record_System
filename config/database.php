<?php
declare(strict_types=1);

$host = '127.0.0.1';
$port = '3306';
$dbName = 'school_db';
$username = 'root';
$password = '';

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $mysqli = new mysqli($host, $username, $password, $dbName, (int) $port);
    $mysqli->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    die('Database connection failed: ' . $exception->getMessage());
}
