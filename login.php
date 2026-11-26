<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = "Username atau password salah!";
            }
        } catch(PDOException $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CatatKeu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Layout 2 kolom khusus login */
        .auth-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        
        .auth-left {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: white;
        }
        
        .auth-right {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }
        
        /* Decorative circles di sisi kanan */
        .auth-right::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .auth-right::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -150px;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }
        
        .auth-right-content {
            text-align: center;
            color: white;
            position: relative;
            z-index: 1;
        }
        
        .auth-right-content i {
            font-size: 8rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .auth-right-content h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .auth-right-content p {
            font-size: 1.2rem;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .auth-form-container {
            max-width: 450px;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .auth-right {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Kolom Kiri: Form Login -->
        <div class="auth-left">
            <div class="auth-form-container">
                <div class="auth-logo" style="text-align: left; margin-bottom: 2rem;">
                    <h1 style="font-size: 2rem;"><i class="bi bi-wallet2"></i> CatatKeu</h1>
                    <p style="color: #718096; margin-top: 0.5rem;">Kelola keuanganmu dengan mudah</p>
                </div>
                
                <h2 style="font-weight: 600; color: #2d3748; margin-bottom: 0.5rem;">Selamat Datang Kembali</h2>
                <p style="color: #718096; margin-bottom: 2rem;">Silakan login untuk melanjutkan</p>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="username" name="username" 
                                   placeholder="Masukkan username" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" class="form-control border-start-0" id="password" name="password" 
                                   placeholder="Masukkan password" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </form>
                
                <div style="text-align: center; margin-top: 1.5rem; color: #718096; font-size: 0.9rem;">
                    Belum punya akun? <a href="register.php" style="color: #667eea; font-weight: 600; text-decoration: none;">Daftar di sini</a>
                </div>
            </div>
        </div>
        
        <!-- Kolom Kanan: Ilustrasi/Branding -->
        <div class="auth-right">
            <div class="auth-right-content">
                <i class="bi bi-pie-chart-fill"></i>
                <h2>Kelola Keuangan dengan Cerdas</h2>
                <p>Catat pemasukan dan pengeluaranmu, lihat analisis visual, dan capai target keuanganmu bersama CatatKeu.</p>
            </div>
        </div>
    </div>
</body>
</html>