
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('MYSQLHOST');
$port = (int)(getenv('MYSQLPORT') ?: 3306);
$user = getenv('MYSQLUSER');
$password = getenv('MYSQLPASSWORD');
$database = getenv('MYSQLDATABASE');

try {
    $conn = new mysqli(
        $host,
        $user,
        $password,
        $database,
        $port
    );

    $conn->set_charset('utf8mb4');

} catch (Throwable $e) {
    error_log('Database error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed.');
}
