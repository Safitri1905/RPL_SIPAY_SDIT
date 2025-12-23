<?php
require_once '../config.php';
requireOrtu();

$id_siswa = $_SESSION['user_id'];

// Ambil data tagihan siswa
$stmt = $pdo->prepare("SELECT * FROM tagihan WHERE id_siswa = ? ORDER BY bulan_tahun DESC");
$stmt->execute([$id_siswa]);
$tagihan = $stmt->fetchAll();

// Hitung statistik
$total_tagihan = count($tagihan);
$tagihan_lunas = 0;
$tagihan_belum_lunas = 0;
$total_dibayar = 0;

foreach ($tagihan as $t) {
    if ($t['status'] == 'lunas') {
        $tagihan_lunas++;
        $total_dibayar += $t['jumlah'];
    } else {
        $tagihan_belum_lunas++;
    }
}

// Ambil riwayat pembayaran terbaru
$stmt = $pdo->prepare("SELECT p.*, t.bulan_tahun 
                       FROM pembayaran p 
                       JOIN tagihan t ON p.id_tagihan = t.id_tagihan 
                       WHERE t.id_siswa = ? 
                       ORDER BY p.tanggal_bayar DESC 
                       LIMIT 5");
$stmt->execute([$id_siswa]);
$riwayat_pembayaran = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - SIPAY SDIT</title>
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
                <a href="tagihan.php">
                    <i class="fas fa-file-invoice"></i> Tagihan
                </a>
                <a href="riwayat.php">
                    <i class="fas fa-history"></i> Riwayat
                </a>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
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
                Dashboard Orang Tua
            </h1>
            
            <div style="margin-bottom: 30px; padding: 20px; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; border-radius: 10px;">
                <h3 style="margin-bottom: 10px;">
                    <i class="fas fa-user-graduate"></i> Informasi Siswa
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <p style="font-size: 14px; color: #e2e8f0;">Nama Siswa</p>
                        <p style="font-size: 1.2rem; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['siswa_nama']); ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #e2e8f0;">Kelas</p>
                        <p style="font-size: 1.2rem; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['kelas']); ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #e2e8f0;">Nama Orang Tua</p>
                        <p style="font-size: 1.2rem; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['nama']); ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #e2e8f0;">NIS</p>
                        <p style="font-size: 1.2rem; font-weight: bold;"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <div style="font-size: 3rem; color: #4f46e5; margin-bottom: 15px;">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3>Total Tagihan</h3>
                    <div class="number"><?php echo $total_tagihan; ?></div>
                    <p class="description">Semua tagihan</p>
                </div>
                
                <div class="dashboard-card">
                    <div style="font-size: 3rem; color: #10b981; margin-bottom: 15px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Lunas</h3>
                    <div class="number"><?php echo $tagihan_lunas; ?></div>
                    <p class="description">Tagihan sudah dibayar</p>
                </div>
                
                <div class="dashboard-card">
                    <div style="font-size: 3rem; color: #ef4444; margin-bottom: 15px;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Belum Lunas</h3>
                    <div class="number"><?php echo $tagihan_belum_lunas; ?></div>
                    <p class="description">Perlu pembayaran</p>
                </div>
                
                <div class="dashboard-card">
                    <div style="font-size: 3rem; color: #f59e0b; margin-bottom: 15px;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Total Dibayar</h3>
                    <div class="number"><?php echo formatRupiah($total_dibayar); ?></div>
                    <p class="description">Total sudah dibayar</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-file-invoice-dollar"></i>
                Tagihan Terbaru
            </h2>
            
            <?php if (count($tagihan) > 0): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Bulan/Tahun</th>
                                <th>Jumlah Tagihan</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tagihan as $t): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($t['bulan_tahun']); ?></td>
                                <td><?php echo formatRupiah($t['jumlah']); ?></td>
                                <td>
                                    <?php if ($t['status'] == 'lunas'): ?>
                                        <span class="badge badge-success">LUNAS</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">BELUM LUNAS</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($t['status'] == 'belum lunas'): ?>
                                        <a href="tagihan.php?bayar=<?php echo $t['id_tagihan']; ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-credit-card"></i> Bayar Sekarang
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #10b981; font-weight: 500;">
                                            <i class="fas fa-check"></i> Sudah dibayar
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="tagihan.php" class="btn btn-primary">
                        <i class="fas fa-list"></i> Lihat Semua Tagihan
                    </a>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 30px;">
                    <div style="font-size: 4rem; color: #e2e8f0; margin-bottom: 20px;">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h3 style="color: #64748b;">Belum ada tagihan</h3>
                    <p style="color: #94a3b8;">Tidak ada tagihan yang perlu dibayarkan saat ini</p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (count($riwayat_pembayaran) > 0): ?>
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-history"></i>
                Riwayat Pembayaran Terbaru
            </h2>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Bulan/Tahun</th>
                            <th>Metode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat_pembayaran as $rp): ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($rp['tanggal_bayar'])); ?></td>
                            <td><?php echo htmlspecialchars($rp['bulan_tahun']); ?></td>
                            <td><?php echo htmlspecialchars($rp['metode_bayar']); ?></td>
                            <td>
                                <?php if ($rp['status'] == 'sukses'): ?>
                                    <span class="badge badge-success">SUKSES</span>
                                <?php elseif ($rp['status'] == 'pending'): ?>
                                    <span class="badge badge-warning">PENDING</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">GAGAL</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="riwayat.php" class="btn btn-secondary">
                    <i class="fas fa-history"></i> Lihat Semua Riwayat
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Dashboard Orang Tua</p>
        </div>
    </div>
</body>
</html>