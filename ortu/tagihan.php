<?php
require_once '../config.php';
requireOrtu();

$id_siswa = $_SESSION['user_id'];

// Ambil data tagihan
$stmt = $pdo->prepare("SELECT * FROM tagihan WHERE id_siswa = ? ORDER BY bulan_tahun DESC");
$stmt->execute([$id_siswa]);
$tagihan = $stmt->fetchAll();

// Hitung total
$total_tagihan = 0;
$total_dibayar = 0;
$total_belum = 0;

foreach ($tagihan as $t) {
    $total_tagihan += $t['jumlah'];
    if ($t['status'] == 'lunas') {
        $total_dibayar += $t['jumlah'];
    } else {
        $total_belum += $t['jumlah'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan - SIPAY SDIT</title>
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
                <a href="tagihan.php" class="active">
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
        <div class="card">
            <h1 class="card-title">
                <i class="fas fa-file-invoice-dollar"></i>
                Daftar Tagihan
            </h1>
            
            <div style="margin-bottom: 30px; padding: 20px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                <h3 style="color: #4f46e5; margin-bottom: 15px;">
                    <i class="fas fa-chart-bar"></i> Ringkasan Tagihan
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                    <div>
                        <p style="font-size: 14px; color: #64748b;">Total Tagihan</p>
                        <p style="font-size: 1.2rem; font-weight: bold; color: #4f46e5;"><?php echo formatRupiah($total_tagihan); ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #64748b;">Sudah Dibayar</p>
                        <p style="font-size: 1.2rem; font-weight: bold; color: #10b981;"><?php echo formatRupiah($total_dibayar); ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #64748b;">Belum Dibayar</p>
                        <p style="font-size: 1.2rem; font-weight: bold; color: #ef4444;"><?php echo formatRupiah($total_belum); ?></p>
                    </div>
                    <div>
                        <p style="font-size: 14px; color: #64748b;">Jumlah Tagihan</p>
                        <p style="font-size: 1.2rem; font-weight: bold; color: #8b5cf6;"><?php echo count($tagihan); ?></p>
                    </div>
                </div>
            </div>
            
            <?php if (count($tagihan) > 0): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Bulan/Tahun</th>
                                <th>Jumlah Tagihan</th>
                                <th>Status</th>
                                <th>Tanggal Lunas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($tagihan as $t): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong style="color: #4f46e5;"><?php echo htmlspecialchars($t['bulan_tahun']); ?></strong>
                                </td>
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
                                    <?php 
                                    if ($t['status'] == 'lunas') {
                                        // Cari tanggal pembayaran terakhir
                                        $stmt2 = $pdo->prepare("SELECT tanggal_bayar FROM pembayaran WHERE id_tagihan = ? AND status = 'sukses' ORDER BY tanggal_bayar DESC LIMIT 1");
                                        $stmt2->execute([$t['id_tagihan']]);
                                        $pembayaran = $stmt2->fetch();
                                        
                                        if ($pembayaran) {
                                            echo date('d/m/Y', strtotime($pembayaran['tanggal_bayar']));
                                        } else {
                                            echo '-';
                                        }
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($t['status'] == 'belum lunas'): ?>
                                        <div class="action-buttons">
                                            <button onclick="showPaymentModal(<?php echo $t['id_tagihan']; ?>, '<?php echo htmlspecialchars($t['bulan_tahun']); ?>', <?php echo $t['jumlah']; ?>)" 
                                                    class="btn btn-sm btn-primary">
                                                <i class="fas fa-credit-card"></i> Bayar
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span style="color: #10b981;">
                                            <i class="fas fa-check"></i> Sudah dibayar
                                        </span>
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
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h3 style="color: #64748b;">Belum ada tagihan</h3>
                    <p style="color: #94a3b8;">Tidak ada tagihan yang perlu dibayarkan saat ini</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Modal Pembayaran -->
        <div id="paymentModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
            <div style="background: white; width: 90%; max-width: 500px; border-radius: 12px; padding: 30px;">
                <h3 style="color: #4f46e5; margin-bottom: 20px;">
                    <i class="fas fa-credit-card"></i> Konfirmasi Pembayaran
                </h3>
                
                <form id="paymentForm" method="POST" action="proses_bayar.php" enctype="multipart/form-data">
                    <input type="hidden" id="tagihan_id" name="tagihan_id">
                    
                    <div class="form-group">
                        <label for="bulan_tahun">Bulan/Tahun</label>
                        <input type="text" id="bulan_tahun" class="form-control" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="jumlah">Jumlah Tagihan</label>
                        <input type="text" id="jumlah" class="form-control" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="metode_bayar">Metode Pembayaran *</label>
                        <select id="metode_bayar" name="metode_bayar" class="form-control" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Tunai">Tunai</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="bukti_bayar">Bukti Pembayaran</label>
                        <input type="file" id="bukti_bayar" name="bukti_bayar" class="form-control" accept="image/*">
                        <small style="color: #64748b;">Upload foto bukti transfer atau kwitansi (opsional)</small>
                    </div>
                    
                    <div style="display: flex; gap: 15px; margin-top: 30px;">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Kirim
                        </button>
                        <button type="button" onclick="hidePaymentModal()" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Manajemen Tagihan</p>
        </div>
    </div>
    
    <script>
    function showPaymentModal(id, bulan, jumlah) {
        document.getElementById('tagihan_id').value = id;
        document.getElementById('bulan_tahun').value = bulan;
        document.getElementById('jumlah').value = formatRupiah(jumlah);
        document.getElementById('paymentModal').style.display = 'flex';
    }
    
    function hidePaymentModal() {
        document.getElementById('paymentModal').style.display = 'none';
    }
    
    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    
    // Tutup modal saat klik di luar
    document.getElementById('paymentModal').addEventListener('click', function(e) {
        if (e.target === this) {
            hidePaymentModal();
        }
    });
    </script>
</body>
</html>