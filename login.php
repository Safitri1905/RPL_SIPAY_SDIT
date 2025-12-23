<?php
require_once 'config.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: ortu/dashboard.php');
    }
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    
    if (empty($username) || empty($password) || empty($role)) {
        $error = "Semua field harus diisi!";
    } else {
        if ($role == 'admin') {
            // Login admin
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
            $stmt->execute([$username, $password]);
            $user = $stmt->fetch();
            
            if ($user) {
                $_SESSION['user_id'] = $user['id_admin'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama'] = $user['nama_length'];
                $_SESSION['role'] = 'admin';
                
                redirectWithMessage('admin/dashboard.php', 'success', 'Login berhasil! Selamat datang ' . $user['nama_length']);
            } else {
                $error = "Username atau password salah!";
            }
        } elseif ($role == 'ortu') {
            // Login orang tua (password = NIS)
            $stmt = $pdo->prepare("SELECT * FROM siswa WHERE nis = ?");
            $stmt->execute([$username]);
            $siswa = $stmt->fetch();
            
            if ($siswa && $password == $siswa['nis']) {
                $_SESSION['user_id'] = $siswa['id_siswa'];
                $_SESSION['username'] = $siswa['nis'];
                $_SESSION['nama'] = $siswa['nama_ortu'];
                $_SESSION['siswa_nama'] = $siswa['nama_siswa'];
                $_SESSION['kelas'] = $siswa['kelas'];
                $_SESSION['role'] = 'ortu';
                
                redirectWithMessage('ortu/dashboard.php', 'success', 'Login berhasil! Selamat datang ' . $siswa['nama_ortu']);
            } else {
                $error = "NIS atau password salah!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPAY SDIT</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div style="text-align: center; margin-bottom: 30px;">
                <div style="font-size: 3rem; color: #4f46e5; margin-bottom: 10px;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h2 class="login-title">SIPAY SDIT</h2>
                <p class="login-subtitle">Sistem Pembayaran Sekolah</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username / NIS
                    </label>
                    <input type="text" id="username" name="username" class="form-control" 
                           placeholder="Masukkan username atau NIS" required>
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" id="password" name="password" class="form-control" 
                           placeholder="Masukkan password" required>
                </div>
                
                <div class="form-group">
                    <label for="role">
                        <i class="fas fa-user-tag"></i> Login Sebagai
                    </label>
                    <select id="role" name="role" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Administrator</option>
                        <option value="ortu">Orang Tua Siswa</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
                <div style="margin-top: 15px; text-align: center;">
                    <a href="index.php" class="btn btn-secondary" style="width: 100%;">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>