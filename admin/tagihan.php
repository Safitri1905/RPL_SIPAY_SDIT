<?php
require_once '../config.php';
requireAdmin();

// Tambah tagihan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $id_siswa = $_POST['id_siswa'];
    $bulan_tahun = $_POST['bulan_tahun'];
    $jumlah = $_POST['jumlah'];
    
    // Validasi
    if (empty($id_siswa) || empty($bulan_tahun) || empty($jumlah)) {
        redirectWithMessage('tagihan.php', 'error', 'Semua field harus diisi!');
    }
    
    // Cek apakah tagihan sudah ada untuk siswa dan bulan tertentu
    $stmt = $pdo->prepare("SELECT id_tagihan FROM tagihan WHERE id_siswa = ? AND bulan_tahun = ?");
    $stmt->execute([$id_siswa, $bulan_tahun]);
    
    if ($stmt->rowCount() > 0) {
        redirectWithMessage('tagihan.php', 'error', 'Tagihan untuk bulan tersebut sudah ada!');
    }
    
    // Simpan tagihan
    $stmt = $pdo->prepare("INSERT INTO tagihan (id_siswa, bulan_tahun, jumlah) VALUES (?, ?, ?)");
    
    if ($stmt->execute([$id_siswa, $bulan_tahun, $jumlah])) {
        redirectWithMessage('tagihan.php', 'success', 'Tagihan berhasil ditambahkan!');
    } else {
        redirectWithMessage('tagihan.php', 'error', 'Gagal menambahkan tagihan!');
    }
}

// Ambil data tagihan
$stmt = $pdo->query("SELECT t.*, s.nis, s.nama_siswa, s.kelas 
                     FROM tagihan t 
                     JOIN siswa s ON t.id_siswa = s.id_siswa 
                     ORDER BY t.bulan_tahun DESC, s.kelas, s.nama_siswa");
$tagihan = $stmt->fetchAll();

// Ambil data siswa untuk dropdown
$stmt = $pdo->query("SELECT * FROM siswa ORDER BY kelas, nama_siswa");
$siswa_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tagihan - SIPAY SDIT</title>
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
                <a href="tagihan.php" class="active">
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
                <i class="fas fa-file-invoice-dollar"></i>
                Kelola Tagihan
            </h1>
            
            <div style="margin-bottom: 30px;">
                <h3 style="color: #4f46e5; margin-bottom: 20px;">
                    <i class="fas fa-plus-circle"></i> Tambah Tagihan Baru
                </h3>
                
                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                        <div class="form-group">
                            <label for="id_siswa">Pilih Siswa *</label>
                            <select id="id_siswa" name="id_siswa" class="form-control" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php foreach ($siswa_list as $s): ?>
                                <option value="<?php echo $s['id_siswa']; ?>">
                                    <?php echo htmlspecialchars($s['nama_siswa']); ?> (<?php echo htmlspecialchars($s['kelas']); ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="bulan_tahun">Bulan/Tahun *</label>
                            <input type="text" id="bulan_tahun" name="bulan_tahun" class="form-control" 
                                   placeholder="Contoh: Januari 2024" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="jumlah">Jumlah Tagihan *</label>
                            <input type="number" id="jumlah" name="jumlah" class="form-control" 
                                   placeholder="500000" required min="1000" step="1000">
                        </div>
                    </div>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <button type="submit" name="tambah" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Tagihan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-list"></i>
                Daftar Tagihan
            </h2>
            
            <?php if (count($tagihan) > 0): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Bulan/Tahun</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($tagihan as $t): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($t['nama_siswa']); ?></strong><br>
                                    <small style="color: #64748b;">NIS: <?php echo htmlspecialchars($t['nis']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($t['kelas']); ?></td>
                                <td><?php echo htmlspecialchars($t['bulan_tahun']); ?></td>
                                <td><?php echo formatRupiah($t['jumlah']); ?></td>
                                <td>
                                    <?php if ($t['status'] == 'lunas'): ?>
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle"></i> LUNAS
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock"></i> BELUM LUNAS
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($t['status'] == 'belum lunas'): ?>
                                            <a href="pembayaran.php?action=mark_paid&id=<?php echo $t['id_tagihan']; ?>" 
                                               class="btn btn-sm btn-success"
                                               onclick="return confirm('Tandai tagihan sebagai lunas?')">
                                                <i class="fas fa-check"></i> Lunas
                                            </a>
                                        <?php endif; ?>
                                        <a href="tagihan.php?action=hapus&id=<?php echo $t['id_tagihan']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Hapus tagihan ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 8px;">
                    <?php
                    $total_tagihan = count($tagihan);
                    $lunas = array_filter($tagihan, function($t) {
                        return $t['status'] == 'lunas';
                    });
                    $belum_lunas = $total_tagihan - count($lunas);
                    $total_dana = array_sum(array_column($tagihan, 'jumlah'));
                    $total_lunas = array_sum(array_column($lunas, 'jumlah'));
                    ?>
                    
                    <h4 style="color: #4f46e5; margin-bottom: 10px;">
                        <i class="fas fa-chart-pie"></i> Statistik Tagihan
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                        <div>
                            <p style="font-size: 14px; color: #64748b;">Total Tagihan</p>
                            <p style="font-size: 1.2rem; font-weight: bold; color: #4f46e5;"><?php echo $total_tagihan; ?></p>
                        </div>
                        <div>
                            <p style="font-size: 14px; color: #64748b;">Lunas</p>
                            <p style="font-size: 1.2rem; font-weight: bold; color: #10b981;"><?php echo count($lunas); ?></p>
                        </div>
                        <div>
                            <p style="font-size: 14px; color: #64748b;">Belum Lunas</p>
                            <p style="font-size: 1.2rem; font-weight: bold; color: #f59e0b;"><?php echo $belum_lunas; ?></p>
                        </div>
                        <div>
                            <p style="font-size: 14px; color: #64748b;">Total Dana</p>
                            <p style="font-size: 1.2rem; font-weight: bold; color: #8b5cf6;"><?php echo formatRupiah($total_lunas); ?></p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <div style="font-size: 4rem; color: #e2e8f0; margin-bottom: 20px;">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h3 style="color: #64748b;">Belum ada data tagihan</h3>
                    <p style="color: #94a3b8;">Silakan tambahkan tagihan terlebih dahulu</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Manajemen Tagihan</p>
        </div>
    </div>
</body>
</html>