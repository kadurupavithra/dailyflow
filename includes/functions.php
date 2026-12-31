<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403); exit('Invalid request token. Please go back and try again.');
    }
}
function flash($message) { $_SESSION['flash'] = $message; }
function redirect_to($url='index.php') { header("Location: $url"); exit; }
function log_for_today($conn, $activityId, $completed) {
    $date = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO activity_logs (activity_id, activity_date, is_completed, completed_at)
        VALUES (?, ?, ?, IF(?=1,NOW(),NULL))
        ON DUPLICATE KEY UPDATE is_completed=VALUES(is_completed), completed_at=IF(VALUES(is_completed)=1,NOW(),NULL)");
    $stmt->bind_param('isii', $activityId, $date, $completed, $completed);
    $stmt->execute();
}
