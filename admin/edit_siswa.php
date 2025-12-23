<?php
require_once '../config.php';
requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: siswa.php');
    exit();
}

$id = $_GET['id'];

// Ambil data siswa
$stmt = $pdo->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    redirectWithMessage('siswa.php', 'error', 'Data siswa tidak ditemukan!');
}

// Update data siswa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = trim($_POST['nis']);
    $nama_siswa = trim($_POST['nama_siswa']);
    $kelas = trim($_POST['kelas']);
    $nama_ortu = trim($_POST['nama_ortu']);
    $no_hp_ortu = trim($_POST['no_hp_ortu']);
    
    // Validasi
    if (empty($nis) || empty($nama_siswa) || empty($kelas) || empty($nama_ortu) || empty($no_hp_ortu)) {
        redirectWithMessage("edit_siswa.php?id=$id", 'error', 'Semua field harus diisi!');
    }
    
    // Cek NIS apakah sudah ada (kecuali untuk siswa ini)
    $stmt = $pdo->prepare("SELECT id_siswa FROM siswa WHERE nis = ? AND id_siswa != ?");
    $stmt->execute([$nis, $id]);
    
    if ($stmt->rowCount() > 0) {
        redirectWithMessage("edit_siswa.php?id=$id", 'error', 'NIS sudah digunakan oleh siswa lain!');
    }
    
    // Update data
    $stmt = $pdo->prepare("UPDATE siswa SET nis = ?, nama_siswa = ?, kelas = ?, nama_ortu = ?, no_hp_ortu = ? WHERE id_siswa = ?");
    
    if ($stmt->execute([$nis, $nama_siswa, $kelas, $nama_ortu, $no_hp_ortu, $id])) {
        redirectWithMessage('siswa.php', 'success', 'Data siswa berhasil diperbarui!');
    } else {
        redirectWithMessage("edit_siswa.php?id=$id", 'error', 'Gagal memperbarui data siswa!');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa - SIPAY SDIT</title>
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
        <div class="card">
            <h1 class="card-title">
                <i class="fas fa-user-edit"></i>
                Edit Data Siswa
            </h1>
            
            <div style="margin-bottom: 30px; padding: 15px; background: #f0f9ff; border-radius: 8px; border-left: 4px solid #0ea5e9;">
                <h4 style="color: #0369a1; margin-bottom: 10px;">
                    <i class="fas fa-info-circle"></i> Mengedit data: <?php echo htmlspecialchars($siswa['nama_siswa']); ?>
                </h4>
                <p style="color: #475569; font-size: 14px;">
                    ID: <?php echo $siswa['id_siswa']; ?> | 
                    NIS: <?php echo htmlspecialchars($siswa['nis']); ?> | 
                    Kelas: <?php echo htmlspecialchars($siswa['kelas']); ?>
                </p>
            </div>
            
            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label for="nis">NIS *</label>
                        <input type="text" id="nis" name="nis" class="form-control" 
                               value="<?php echo htmlspecialchars($siswa['nis']); ?>" required maxlength="20">
                    </div>
                    
                    <div class="form-group">
                        <label for="nama_siswa">Nama Siswa *</label>
                        <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" 
                               value="<?php echo htmlspecialchars($siswa['nama_siswa']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="kelas">Kelas *</label>
                        <select id="kelas" name="kelas" class="form-control" required>
                            <option value="">Pilih Kelas</option>
                            <?php 
                            $kelas_options = ['1A', '1B', '1C', '2A', '2B', '2C', '3A', '3B', '3C', 
                                              '4A', '4B', '4C', '5A', '5B', '5C', '6A', '6B', '6C'];
                            foreach ($kelas_options as $kelas_opt) {
                                $selected = ($kelas_opt == $siswa['kelas']) ? 'selected' : '';
                                echo "<option value='$kelas_opt' $selected>$kelas_opt</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="nama_ortu">Nama Orang Tua *</label>
                        <input type="text" id="nama_ortu" name="nama_ortu" class="form-control" 
                               value="<?php echo htmlspecialchars($siswa['nama_ortu']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="no_hp_ortu">No HP Orang Tua *</label>
                        <input type="text" id="no_hp_ortu" name="no_hp_ortu" class="form-control" 
                               value="<?php echo htmlspecialchars($siswa['no_hp_ortu']); ?>" required maxlength="15">
                    </div>
                </div>
                
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="siswa.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Edit Data Siswa</p>
        </div>
    </div>
</body>
</html>