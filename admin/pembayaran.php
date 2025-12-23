<?php
require_once '../config.php';
requireAdmin();

// Proses verifikasi pembayaran
if (isset($_GET['action']) && $_GET['action'] == 'verify') {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("UPDATE pembayaran SET status = 'sukses' WHERE id_pembayaran = ?");
    $stmt->execute([$id]);
    
    redirectWithMessage('pembayaran.php', 'success', 'Pembayaran berhasil diverifikasi!');
}

// Tandai tagihan sebagai lunas
if (isset($_GET['action']) && $_GET['action'] == 'mark_paid') {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("UPDATE tagihan SET status = 'lunas' WHERE id_tagihan = ?");
    $stmt->execute([$id]);
    
    redirectWithMessage('tagihan.php', 'success', 'Tagihan berhasil ditandai sebagai lunas!');
}

// Ambil data pembayaran
$stmt = $pdo->query("SELECT p.*, t.bulan_tahun, t.jumlah, s.nis, s.nama_siswa, s.kelas 
                     FROM pembayaran p 
                     JOIN tagihan t ON p.id_tagihan = t.id_tagihan 
                     JOIN siswa s ON t.id_siswa = s.id_siswa 
                     ORDER BY p.tanggal_bayar DESC");
$pembayaran = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - SIPAY SDIT</title>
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
                <a href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="siswa.php">
                    <i class="fas fa-users"></i> Data Siswa
                </a>
                <a href="tagihan.php">
                    <i class="fas fa-file-invoice"></i> Tagihan
                </a>
                <a href="pembayaran.php" class="active">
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
                <i class="fas fa-credit-card"></i>
                Verifikasi Pembayaran
            </h1>
            <p style="color: #64748b; margin-bottom: 20px;">
                Verifikasi pembayaran yang dilakukan oleh orang tua siswa.
            </p>
            
            <?php if (count($pembayaran) > 0): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>Bulan/Tahun</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Tanggal Bayar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($pembayaran as $p): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($p['nama_siswa']); ?></strong><br>
                                    <small style="color: #64748b;"><?php echo htmlspecialchars($p['kelas']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($p['bulan_tahun']); ?></td>
                                <td><?php echo formatRupiah($p['jumlah']); ?></td>
                                <td>
                                    <span class="badge badge-info"><?php echo htmlspecialchars($p['metode_bayar']); ?></span>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y H:i', strtotime($p['tanggal_bayar'])); ?>
                                </td>
                                <td>
                                    <?php if ($p['status'] == 'sukses'): ?>
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle"></i> SUCCESS
                                        </span>
                                    <?php elseif ($p['status'] == 'pending'): ?>
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock"></i> PENDING
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">
                                            <i class="fas fa-times-circle"></i> GAGAL
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($p['status'] == 'pending'): ?>
                                            <a href="pembayaran.php?action=verify&id=<?php echo $p['id_pembayaran']; ?>" 
                                               class="btn btn-sm btn-success"
                                               onclick="return confirm('Verifikasi pembayaran ini?')">
                                                <i class="fas fa-check"></i> Verifikasi
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($p['bukti_bayar'])): ?>
                                            <a href="../uploads/<?php echo $p['bukti_bayar']; ?>" 
                                               target="_blank" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Bukti
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <div style="font-size: 4rem; color: #e2e8f0; margin-bottom: 20px;">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3 style="color: #64748b;">Belum ada data pembayaran</h3>
                    <p style="color: #94a3b8;">Belum ada pembayaran yang perlu diverifikasi</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Verifikasi Pembayaran</p>
        </div>
    </div>
</body>
</html>