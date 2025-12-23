<?php
require_once '../config.php';
requireAdmin();

// Hitung statistik
$stmt = $pdo->query("SELECT COUNT(*) as total FROM siswa");
$total_siswa = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM tagihan WHERE status = 'belum lunas'");
$tagihan_belum = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM tagihan WHERE status = 'lunas'");
$tagihan_lunas = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT SUM(jumlah) as total FROM tagihan WHERE status = 'lunas'");
$total_dana = $stmt->fetch()['total'];

// Ambil data tagihan terbaru
$stmt = $pdo->query("SELECT t.*, s.nama_siswa, s.kelas 
                     FROM tagihan t 
                     JOIN siswa s ON t.id_siswa = s.id_siswa 
                     ORDER BY t.bulan_tahun DESC LIMIT 5");
$tagihan_terbaru = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIPAY SDIT</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="../index.php" class="logo">
                <i class="fas fa-graduation-cap"></i>
                SIPAY SDIT
            </a>
            <div class="nav-links">
                <a href="dashboard.php" class="active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="siswa.php">
                    <i class="fas fa-users"></i> Data Siswa
                </a>
                <a href="tagihan.php">
                    <i class="fas fa-file-invoice"></i> Tagihan
                </a>
                <a href="pembayaran.php">
                    <i class="fas fa-credit-card"></i> Pembayaran
                </a>
                <div class="user-info">
                    <i class="fas fa-user-shield"></i>
                    <?php echo htmlspecialchars($_SESSION['nama']); ?>
                </div>
                <a href="../logout.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </nav>
    </header>
    
    <div class="container">
        <?php
        // Tampilkan alert jika ada
        if (isset($_SESSION['alert_message'])) {
            $type = $_SESSION['alert_type'] ?? 'info';
            $message = $_SESSION['alert_message'];
            echo "<div class='alert alert-$type'>$message</div>";
            unset($_SESSION['alert_type'], $_SESSION['alert_message']);
        }
        ?>
        
        <div class="card">
            <h1 class="card-title">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard Admin
            </h1>
            <p style="color: #64748b; margin-bottom: 20px;">
                Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>! 
                Berikut adalah ringkasan sistem.
            </p>
            
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <div style="font-size: 3rem; color: #4f46e5; margin-bottom: 15px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Total Siswa</h3>
                    <div class="number"><?php echo $total_siswa; ?></div>
                    <p class="description">Siswa terdaftar</p>
                </div>
                
                <div class="dashboard-card">
                    <div style="font-size: 3rem; color: #ef4444; margin-bottom: 15px;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Belum Lunas</h3>
                    <div class="number"><?php echo $tagihan_belum; ?></div>
                    <p class="description">Tagihan tertunggak</p>
                </div>
                
                <div class="dashboard-card">
                    <div style="font-size: 3rem; color: #10b981; margin-bottom: 15px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Sudah Lunas</h3>
                    <div class="number"><?php echo $tagihan_lunas; ?></div>
                    <p class="description">Tagihan lunas</p>
                </div>
                
                <div class="dashboard-card">
                    <div style="font-size: 3rem; color: #f59e0b; margin-bottom: 15px;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Total Dana</h3>
                    <div class="number"><?php echo formatRupiah($total_dana ?? 0); ?></div>
                    <p class="description">Dana terkumpul</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-file-invoice-dollar"></i>
                Tagihan Terbaru
            </h2>
            
            <?php if (count($tagihan_terbaru) > 0): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Bulan/Tahun</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tagihan_terbaru as $t): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($t['nama_siswa']); ?></td>
                                <td><?php echo htmlspecialchars($t['kelas']); ?></td>
                                <td><?php echo htmlspecialchars($t['bulan_tahun']); ?></td>
                                <td><?php echo formatRupiah($t['jumlah']); ?></td>
                                <td>
                                    <?php if ($t['status'] == 'lunas'): ?>
                                        <span class="badge badge-success">LUNAS</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">BELUM LUNAS</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #64748b; padding: 30px;">
                    <i class="fas fa-info-circle" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                    Belum ada data tagihan
                </p>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="tagihan.php" class="btn btn-primary">
                    <i class="fas fa-list"></i> Lihat Semua Tagihan
                </a>
            </div>
        </div>
        
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-bolt"></i>
                Menu Cepat
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
                <a href="siswa.php" class="dashboard-card" style="text-decoration: none; color: inherit;">
                    <div style="font-size: 2rem; color: #4f46e5; margin-bottom: 10px;">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h4>Tambah Siswa</h4>
                    <p style="font-size: 13px; color: #64748b;">Tambah data siswa baru</p>
                </a>
                
                <a href="tagihan.php?action=tambah" class="dashboard-card" style="text-decoration: none; color: inherit;">
                    <div style="font-size: 2rem; color: #10b981; margin-bottom: 10px;">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h4>Buat Tagihan</h4>
                    <p style="font-size: 13px; color: #64748b;">Buat tagihan baru</p>
                </a>
                
                <a href="pembayaran.php" class="dashboard-card" style="text-decoration: none; color: inherit;">
                    <div style="font-size: 2rem; color: #f59e0b; margin-bottom: 10px;">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <h4>Verifikasi</h4>
                    <p style="font-size: 13px; color: #64748b;">Verifikasi pembayaran</p>
                </a>
                
                <a href="siswa.php" class="dashboard-card" style="text-decoration: none; color: inherit;">
                    <div style="font-size: 2rem; color: #8b5cf6; margin-bottom: 10px;">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h4>Laporan</h4>
                    <p style="font-size: 13px; color: #64748b;">Lihat laporan keuangan</p>
                </a>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Dashboard Admin</p>
        </div>
    </div>
</body>
</html>