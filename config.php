<?php
session_start();

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'peminjaman_hiking';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die('Database connection failed: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

function is_logged_in() {
    return isset($_SESSION['user']);
}
function is_admin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}
function redirect($path) {
    header('Location: ' . $path);
    exit;
}
function ensure_login() {
    if (!is_logged_in()) {
        $_SESSION['flash'] = 'Silakan login terlebih dahulu.';
        redirect('login.php');
    }
}
function flash_message() {
    if (!empty($_SESSION['flash'])) {
        $m = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="alert">' . htmlspecialchars($m) . '</div>';
    }
    return '';
}
function rupiah($number) {
    return 'Rp ' . number_format($number, 0, ',', '.');
}

define('UPLOADS_EQUIPMENT', __DIR__ . '/uploads/equipment');
define('UPLOADS_PAYMENTS', __DIR__ . '/uploads/payments');
if (!is_dir(UPLOADS_EQUIPMENT)) { @mkdir(UPLOADS_EQUIPMENT, 0777, true); }
if (!is_dir(UPLOADS_PAYMENTS)) { @mkdir(UPLOADS_PAYMENTS, 0777, true); }

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = []; // equipment_id => ['id','name','price','qty']
}