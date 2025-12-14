<?php
require_once __DIR__ . '/config.php';
function require_login() {
    if (!is_logged_in()) {
        $redirect = urlencode($_SERVER['REQUEST_URI'] ?? '/EstateHub/');
        header('Location: /EstateHub/login.php?redirect=' . $redirect);
        exit;
    }
}
function require_admin() {
    if (!is_logged_in() || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: /EstateHub/admin/login.php');
        exit;
    }
}
?>
