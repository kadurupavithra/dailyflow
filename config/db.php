<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'daily_tracker';
$port = 3307; // Change to 3306 if that is your MySQL port.
try {
    $conn = new mysqli($host, $user, $password, $database, $port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Database connection failed. Check config/db.php and make sure MySQL is running. Details: ' . htmlspecialchars($e->getMessage()));
}
