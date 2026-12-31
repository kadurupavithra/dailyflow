
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('MYSQLHOST');
$port = (int)(getenv('MYSQLPORT') ?: 3306);
$user = getenv('MYSQLUSER');
$password = getenv('MYSQLPASSWORD');

$database = getenv('MYSQL_DATABASE');

if (!$database) {
    $database = getenv('MYSQLDATABASE');
}

if (!$host || !$user || !$database) {
    error_log("Missing database environment variable.");
    http_response_code(500);
    exit("Database configuration is incomplete.");
}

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
    error_log("Database connection error: " . $e->getMessage());
    http_response_code(500);
    exit("Database connection failed.");
}
