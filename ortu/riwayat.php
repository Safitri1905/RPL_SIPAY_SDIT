<?php
require_once '../config.php';
requireOrtu();

$id_siswa = $_SESSION['user_id'];

// Ambil riwayat pembayaran
$stmt = $pdo->prepare("SELECT p.*, t.bulan_tahun, t.jumlah 
                       FROM pembayaran p 
                       JOIN tagihan t ON p.id_tagihan = t.id_tagihan 
                       WHERE t.id_siswa = ? 
                       ORDER BY p.tanggal_bayar DESC");
$stmt->execute([$id_siswa]);
$riwayat = $stmt->fetchAll();

// Hitung statistik
$total_pembayaran = count($riwayat);
$sukses = array_filter($riwayat, function($r) {
    return $r['status'] == 'sukses';
});
$pending = array_filter($riwayat, function($r) {
    return $r['status'] == 'pending';
});
$gagal = array_filter($riwayat, function($r) {
    return $r['status'] == 'gagal';
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembayaran - SIPAY SDIT</title>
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
                <a href="tagihan.php">
                    <i class="fas fa-file-invoice"></i> Tagihan
                </a>
                <a href="riwayat.php" class="active">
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
        <div class="card">
            <h1 class="card-title">
                <i class="fas fa-history"></i>
                Riwayat Pembayaran
            </h1>
            
            <div style="margin-bottom: 30px; padding: 20px; background: #f8fafc; border-radius: 8px;">
                <h3 style="color: #4f46e5; margin-bottom: 15px;">
                    <i class="fas fa-chart-pie"></i> Statistik Pembayaran
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                    <div>
                        <p style="font-size: 14px; color: #64748b;">Total Transaksi</p>
                        <p style="font-size: 1.2rem; font-weight: bold; color: #4f46e5;"><?php echo $total_pembayaran; ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #64748b;">Sukses</p>
                        <p style="font-size: 1.2rem; font-weight: bold; color: #10b981;"><?php echo count($sukses); ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #64748b;">Pending</p>
                        <p style="font-size: 1.2rem; font-weight: bold; color: #f59e0b;"><?php echo count($pending); ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #64748b;">Gagal</p>
                        <p style="font-size: 1.2rem; font-weight: bold; color: #ef4444;"><?php echo count($gagal); ?></p>
                    </div>
                </div>
            </div>
            
            <?php if (count($riwayat) > 0): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Bulan/Tahun</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($riwayat as $r): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($r['tanggal_bayar'])); ?><br>
                                    <small style="color: #64748b;"><?php echo date('H:i', strtotime($r['tanggal_bayar'])); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($r['bulan_tahun']); ?></td>
                                <td><?php echo formatRupiah($r['jumlah']); ?></td>
                                <td>
                                    <span class="badge badge-info"><?php echo htmlspecialchars($r['metode_bayar']); ?></span>
                                </td>
                                <td>
                                    <?php if ($r['status'] == 'sukses'): ?>
                                        <span class="badge badge-success">SUKSES</span>
                                    <?php elseif ($r['status'] == 'pending'): ?>
                                        <span class="badge badge-warning">PENDING</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">GAGAL</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($r['bukti_bayar'])): ?>
                                        <button onclick="showBukti('<?php echo $r['bukti_bayar']; ?>')" 
                                                class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Lihat Bukti
                                        </button>
                                    <?php else: ?>
                                        <span style="color: #64748b; font-size: 12px;">Tidak ada bukti</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <div style="font-size: 4rem; color: #e2e8f0; margin-bottom: 20px;">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3 style="color: #64748b;">Belum ada riwayat pembayaran</h3>
                    <p style="color: #94a3b8;">Anda belum melakukan pembayaran apapun</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Modal untuk melihat bukti -->
        <div id="buktiModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center;">
            <div style="background: white; padding: 20px; border-radius: 10px; max-width: 90%; max-height: 90%;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="color: #4f46e5;">
                        <i class="fas fa-image"></i> Bukti Pembayaran
                    </h3>
                    <button onclick="hideBukti()" style="background: none; border: none; font-size: 1.5rem; color: #64748b; cursor: pointer;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <img id="buktiImage" src="" alt="Bukti Pembayaran" style="max-width: 100%; max-height: 70vh; border-radius: 8px;">
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Riwayat Pembayaran</p>
        </div>
    </div>
    
    <script>
    function showBukti(filename) {
        document.getElementById('buktiImage').src = '../uploads/' + filename;
        document.getElementById('buktiModal').style.display = 'flex';
    }
    
    function hideBukti() {
        document.getElementById('buktiModal').style.display = 'none';
    }
    
    // Tutup modal saat klik di luar
    document.getElementById('buktiModal').addEventListener('click', function(e) {
        if (e.target === this) {
            hideBukti();
        }
    });
    </script>
</body>
</html>