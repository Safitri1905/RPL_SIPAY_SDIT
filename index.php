<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPAY SDIT - Sistem Pembayaran Sekolah</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">
                <i class="fas fa-graduation-cap"></i>
                SIPAY SDIT
            </a>
            <div class="nav-links">
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="admin/siswa.php">
                            <i class="fas fa-users"></i> Data Siswa
                        </a>
                    <?php else: ?>
                        <a href="ortu/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="ortu/tagihan.php">
                            <i class="fas fa-file-invoice"></i> Tagihan
                        </a>
                    <?php endif; ?>
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['nama']); ?>
                    </div>
                    <a href="logout.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                <?php endif; ?>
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
                <i class="fas fa-graduation-cap"></i>
                Selamat Datang di SIPAY SDIT
            </h1>
            <p style="font-size: 1.1rem; color: #475569; margin-bottom: 20px;">
                Sistem Informasi Pembayaran SDIT Terpadu
            </p>
            
            <?php if (!isLoggedIn()): ?>
                <div style="text-align: center; padding: 30px 0;">
                    <h2 style="color: #4f46e5; margin-bottom: 20px;">Silakan Login Untuk Mengakses Sistem</h2>
                    <a href="login.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                        <i class="fas fa-sign-in-alt"></i> Login Sekarang
                    </a>
                </div>
                    <div class="dashboard-card">
                        <div style="font-size: 5rem; color: #f59e0b; margin-bottom: 15px;">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h1>Informasi Sistem</h1>
                        <p style="font-size: 1.4rem; margin-top: 25px; color: #64748b;">
                            Sistem ini memudahkan admin mengelola data siswa dan tagihan, 
                            serta memudahkan orang tua dalam melihat dan membayar tagihan sekolah.
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 30px 0;">
                    <h2 style="color: #4f46e5; margin-bottom: 20px;">
                        Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!
                    </h2>
                    <p style="font-size: 1.1rem; color: #475569; margin-bottom: 30px;">
                        Anda login sebagai <strong><?php echo isAdmin() ? 'Admin' : 'Orang Tua'; ?></strong>
                    </p>
                    
                    <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                            <i class="fas fa-tachometer-alt"></i> Buka Dashboard Admin
                        </a>
                    <?php else: ?>
                        <a href="ortu/dashboard.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                            <i class="fas fa-tachometer-alt"></i> Buka Dashboard Orang Tua
                        </a>
                    <?php endif; ?>
                </div>
                
                <!-- Informasi singkat berdasarkan role -->
                <?php if (isAdmin()): ?>
                    <div class="dashboard-cards">
                        <div class="dashboard-card">
                            <div style="font-size: 3rem; color: #4f46e5; margin-bottom: 15px;">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3>Data Siswa</h3>
                            <p style="color: #64748b; margin-top: 10px;">
                                Kelola data siswa, orang tua, dan informasi kelas
                            </p>
                        </div>
                        
                        <div class="dashboard-card">
                            <div style="font-size: 3rem; color: #10b981; margin-bottom: 15px;">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <h3>Kelola Tagihan</h3>
                            <p style="color: #64748b; margin-top: 10px;">
                                Buat dan kelola tagihan sekolah untuk setiap siswa
                            </p>
                        </div>
                        
                        <div class="dashboard-card">
                            <div style="font-size: 3rem; color: #f59e0b; margin-bottom: 15px;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h3>Verifikasi Pembayaran</h3>
                            <p style="color: #64748b; margin-top: 10px;">
                                Verifikasi pembayaran yang dilakukan oleh orang tua
                            </p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="dashboard-cards">
                        <div class="dashboard-card">
                            <div style="font-size: 3rem; color: #4f46e5; margin-bottom: 15px;">
                                <i class="fas fa-eye"></i>
                            </div>
                            <h3>Lihat Tagihan</h3>
                            <p style="color: #64748b; margin-top: 10px;">
                                Lihat daftar tagihan yang harus dibayarkan
                            </p>
                        </div>
                        
                        <div class="dashboard-card">
                            <div style="font-size: 3rem; color: #10b981; margin-bottom: 15px;">
                                <i class="fas fa-history"></i>
                            </div>
                            <h3>Riwayat Pembayaran</h3>
                            <p style="color: #64748b; margin-top: 10px;">
                                Lihat riwayat pembayaran yang sudah dilakukan
                            </p>
                        </div>
                        
                        <div class="dashboard-card">
                            <div style="font-size: 3rem; color: #f59e0b; margin-bottom: 15px;">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h3>Profil Siswa</h3>
                            <p style="color: #64748b; margin-top: 10px;">
                                Informasi lengkap tentang siswa dan orang tua
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> SIPAY SDIT - Sistem Pembayaran Sekolah. All rights reserved.</p>
            <p style="font-size: 15px; margin-top: 5px;">v1.0.0</p>
        </div>
    </div>
</body>
</html>