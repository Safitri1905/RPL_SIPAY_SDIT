<?php
require_once '../config.php';
requireAdmin();

// Tambah data siswa
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $nis = trim($_POST['nis']);
    $nama_siswa = trim($_POST['nama_siswa']);
    $kelas = trim($_POST['kelas']);
    $nama_ortu = trim($_POST['nama_ortu']);
    $no_hp_ortu = trim($_POST['no_hp_ortu']);
    
    // Validasi
    if (empty($nis) || empty($nama_siswa) || empty($kelas) || empty($nama_ortu) || empty($no_hp_ortu)) {
        redirectWithMessage('siswa.php', 'error', 'Semua field harus diisi!');
    }
    
    // Cek NIS apakah sudah ada
    $stmt = $pdo->prepare("SELECT id_siswa FROM siswa WHERE nis = ?");
    $stmt->execute([$nis]);
    
    if ($stmt->rowCount() > 0) {
        redirectWithMessage('siswa.php', 'error', 'NIS sudah terdaftar!');
    }
    
    // Simpan data
    $stmt = $pdo->prepare("INSERT INTO siswa (nis, nama_siswa, kelas, nama_ortu, no_hp_ortu) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$nis, $nama_siswa, $kelas, $nama_ortu, $no_hp_ortu])) {
        redirectWithMessage('siswa.php', 'success', 'Data siswa berhasil ditambahkan!');
    } else {
        redirectWithMessage('siswa.php', 'error', 'Gagal menambahkan data siswa!');
    }
}

// Ambil data siswa
$stmt = $pdo->query("SELECT * FROM siswa ORDER BY kelas, nama_siswa");
$siswa = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIPAY SDIT</title>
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
                <a href="siswa.php" class="active">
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
                <i class="fas fa-users"></i>
                Data Siswa
            </h1>
            <p style="color: #64748b; margin-bottom: 20px;">
                Kelola data siswa, orang tua, dan informasi kelas.
            </p>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h3 style="color: #4f46e5;">
                    <i class="fas fa-user-plus"></i> Tambah Siswa Baru
                </h3>
                <span class="badge badge-info">
                    Total: <?php echo count($siswa); ?> Siswa
                </span>
            </div>
            
            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label for="nis">NIS *</label>
                        <input type="text" id="nis" name="nis" class="form-control" 
                               placeholder="Contoh: 2025001" required maxlength="20">
                    </div>
                    
                    <div class="form-group">
                        <label for="nama_siswa">Nama Siswa *</label>
                        <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" 
                               placeholder="Nama lengkap siswa" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="kelas">Kelas *</label>
                        <select id="kelas" name="kelas" class="form-control" required>
                            <option value="">Pilih Kelas</option>
                            <?php 
                            $kelas_options = ['1A', '1B', '1C', '2A', '2B', '2C', '3A', '3B', '3C', 
                                              '4A', '4B', '4C', '5A', '5B', '5C', '6A', '6B', '6C'];
                            foreach ($kelas_options as $kelas_opt) {
                                echo "<option value='$kelas_opt'>$kelas_opt</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="nama_ortu">Nama Orang Tua *</label>
                        <input type="text" id="nama_ortu" name="nama_ortu" class="form-control" 
                               placeholder="Nama lengkap orang tua" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="no_hp_ortu">No HP Orang Tua *</label>
                        <input type="text" id="no_hp_ortu" name="no_hp_ortu" class="form-control" 
                               placeholder="0812xxxxxxx" required maxlength="15">
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <button type="submit" name="tambah" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan Data Siswa
                    </button>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-list"></i>
                Daftar Siswa
            </h2>
            
            <?php if (count($siswa) > 0): ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Nama Orang Tua</th>
                                <th>No HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($siswa as $s): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong style="color: #4f46e5;"><?php echo htmlspecialchars($s['nis']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($s['nama_siswa']); ?></td>
                                <td>
                                    <span class="badge badge-info"><?php echo htmlspecialchars($s['kelas']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($s['nama_ortu']); ?></td>
                                <td><?php echo htmlspecialchars($s['no_hp_ortu']); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit_siswa.php?id=<?php echo $s['id_siswa']; ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="hapus_siswa.php?id=<?php echo $s['id_siswa']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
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
                    <h4 style="color: #4f46e5; margin-bottom: 10px;">
                        <i class="fas fa-info-circle"></i> Informasi
                    </h4>
                    <p style="color: #64748b; font-size: 14px;">
                        <strong>Total siswa:</strong> <?php echo count($siswa); ?> orang | 
                        <strong>Login orang tua:</strong> Username = NIS, Password = NIS
                    </p>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <div style="font-size: 4rem; color: #e2e8f0; margin-bottom: 20px;">
                        <i class="fas fa-users-slash"></i>
                    </div>
                    <h3 style="color: #64748b;">Belum ada data siswa</h3>
                    <p style="color: #94a3b8;">Silakan tambahkan data siswa terlebih dahulu</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Manajemen Data Siswa</p>
        </div>
    </div>
</body>
</html>