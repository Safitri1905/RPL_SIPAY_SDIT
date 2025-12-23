<?php
require_once '../config.php';
requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: siswa.php');
    exit();
}

$id = $_GET['id'];

// Cek apakah siswa ada
$stmt = $pdo->prepare("SELECT nama_siswa FROM siswa WHERE id_siswa = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    redirectWithMessage('siswa.php', 'error', 'Data siswa tidak ditemukan!');
}

// Hapus data siswa
try {
    $stmt = $pdo->prepare("DELETE FROM siswa WHERE id_siswa = ?");
    $stmt->execute([$id]);
    
    redirectWithMessage('siswa.php', 'success', 'Data siswa "' . $siswa['nama_siswa'] . '" berhasil dihapus!');
} catch (Exception $e) {
    redirectWithMessage('siswa.php', 'error', 'Gagal menghapus data siswa!');
}
?>