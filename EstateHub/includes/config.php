<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'estatehub';
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    exit('Database connection error');
}
function db() {
    global $mysqli;
    return $mysqli;
}
function e($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf() {
    $t = $_POST['csrf_token'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $t);
}
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}
function current_user() {
    if (!is_logged_in()) return null;
    $stmt = db()->prepare('SELECT id,name,email,phone,role FROM users WHERE id=?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->fetch_assoc();
}
function require_role($role) {
    if (!is_logged_in() || ($_SESSION['role'] ?? '') !== $role) {
        header('Location: /EstateHub/login.php');
        exit;
    }
}
function compute_token_amount($property) {
    if (!empty($property['token_amount']) && (float)$property['token_amount'] > 0) {
        return (float)$property['token_amount'];
    }
    $rs = db()->query('SELECT default_token_amount,is_percentage,percentage_value FROM token_settings ORDER BY id DESC LIMIT 1');
    $row = $rs ? $rs->fetch_assoc() : null;
    if (!$row) return 0.0;
    if ((int)$row['is_percentage'] === 1) {
        $p = (float)$property['main_price'];
        $pct = (float)$row['percentage_value'];
        return round($p * ($pct / 100.0), 2);
    }
    return (float)$row['default_token_amount'];
}
?>
