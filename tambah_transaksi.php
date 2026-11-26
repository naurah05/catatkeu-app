<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $amount = (float) $_POST['amount'];
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $date = $_POST['date'];
    
    if (empty($type) || empty($amount) || empty($category) || empty($date)) {
        $error = "Semua field wajib diisi!";
    } elseif ($amount <= 0) {
        $error = "Nominal harus lebih dari 0!";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO transactions (user_id, type, amount, category, description, date) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$user_id, $type, $amount, $category, $description, $date]);
            
            $success = "Transaksi berhasil ditambahkan!";
            $_POST = array();
        } catch(PDOException $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}

$type = $_POST['type'] ?? 'income';
$amount = $_POST['amount'] ?? '';
$category = $_POST['category'] ?? '';
$description = $_POST['description'] ?? '';
$date = $_POST['date'] ?? date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - CatatKeu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
            margin-top: 2rem;
        }
        
        .form-card h1 {
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .form-card .subtitle {
            color: #718096;
            margin-bottom: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
        }
        
        .input-icon .form-control {
            padding-left: 45px;
        }
        
        .btn-group-custom {
            display: flex;
            gap: 12px;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Navigasi Utama">
            <div class="container">
                <a class="navbar-brand" href="dashboard.php">
                    <i class="bi bi-wallet2"></i> CatatKeu
                </a>
                <div class="navbar-nav ms-auto">
                    <span class="nav-link text-white">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="container">
        <div class="form-card">
            <h1><i class="bi bi-plus-circle-fill text-primary"></i> Tambah Transaksi</h1>
            <p class="subtitle">Catat pemasukan atau pengeluaranmu di sini</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i><?= $success ?>
                    <a href="dashboard.php" class="alert-link">Kembali ke Dashboard</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label for="type" class="form-label">
                        <i class="bi bi-tag-fill"></i> Jenis Transaksi
                    </label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="income" <?= $type == 'income' ? 'selected' : '' ?>>💰 Pemasukan</option>
                        <option value="expense" <?= $type == 'expense' ? 'selected' : '' ?>>💸 Pengeluaran</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label for="amount" class="form-label">
                        <i class="bi bi-cash-stack"></i> Nominal (Rp)
                    </label>
                    <div class="input-icon">
                        <i class="bi bi-currency-dollar"></i>
                        <input type="number" class="form-control" id="amount" name="amount" 
                               value="<?= htmlspecialchars($amount) ?>" min="0" step="100" 
                               placeholder="Masukkan nominal" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="category" class="form-label">
                        <i class="bi bi-folder-fill"></i> Kategori
                    </label>
                    <div class="input-icon">
                        <i class="bi bi-tag"></i>
                        <input type="text" class="form-control" id="category" name="category" 
                               value="<?= htmlspecialchars($category) ?>" 
                               placeholder="Contoh: Makan, Transport, Gaji, Bonus" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="form-label">
                        <i class="bi bi-chat-left-text-fill"></i> Deskripsi (Opsional)
                    </label>
                    <div class="input-icon">
                        <i class="bi bi-pencil"></i>
                        <input type="text" class="form-control" id="description" name="description" 
                               value="<?= htmlspecialchars($description) ?>" 
                               placeholder="Catatan singkat tentang transaksi">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="date" class="form-label">
                        <i class="bi bi-calendar-fill"></i> Tanggal
                    </label>
                    <div class="input-icon">
                        <i class="bi bi-calendar-event"></i>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="<?= htmlspecialchars($date) ?>" required>
                    </div>
                </div>
                
                <div class="btn-group-custom">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-check-lg me-2"></i>Simpan Transaksi
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-x-lg me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </main>
    
    <footer class="container mt-5 py-3">
        <p class="text-center text-muted small">© 2026 CatatKeu - Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> oleh Naurah</p>
    </footer>
</body>
</html>