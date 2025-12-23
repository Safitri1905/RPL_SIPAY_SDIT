<?php
// config.php
// Cek apakah session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
$host = 'localhost';
$dbname = 'sipay_sdit';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8");
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// ===============================
// FUNGSI AUTHENTICATION
// ===============================

// Cek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Cek apakah user adalah admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Cek apakah user adalah orang tua
function isOrtu() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'ortu';
}

// Redirect jika belum login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit();
    }
}

// Redirect jika bukan admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ../ortu/dashboard.php');
        exit();
    }
}

// Redirect jika bukan orang tua
function requireOrtu() {
    requireLogin();
    if (!isOrtu()) {
        header('Location: ../admin/dashboard.php');
        exit();
    }
}

// ===============================
// FUNGSI HELPER
// ===============================

// Format angka ke Rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Tampilkan pesan alert
function showAlert($type, $message) {
    $classes = [
        'success' => 'alert-success',
        'error' => 'alert-error',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    
    $class = isset($classes[$type]) ? $classes[$type] : $classes['info'];
    
    return "<div class='alert $class'>$message</div>";
}

// Redirect dengan pesan
function redirectWithMessage($url, $type, $message) {
    $_SESSION['alert_type'] = $type;
    $_SESSION['alert_message'] = $message;
    header("Location: $url");
    exit();
}
?>