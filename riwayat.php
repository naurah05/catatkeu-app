<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// --- FITUR PENCARIAN (SEARCH) ---
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM transactions WHERE user_id = ?";
$params = [$user_id];

if (!empty($search)) {
    $sql .= " AND (category LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " ORDER BY date DESC, id DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $transactions = $stmt->fetchAll();
} catch(PDOException $e) {
    $transactions = [];
}

// --- FUNGSI IKON KATEGORI OTOMATIS ---
function getCategoryIcon($category) {
    $cat = strtolower($category);
    if (strpos($cat, 'makan') !== false || strpos($cat, 'minum') !== false) return 'bi-cup-hot-fill text-warning';
    if (strpos($cat, 'transport') !== false || strpos($cat, 'ojek') !== false || strpos($cat, 'bensin') !== false) return 'bi-car-front-fill text-primary';
    if (strpos($cat, 'gaji') !== false || strpos($cat, 'bonus') !== false || strpos($cat, 'hadiah') !== false) return 'bi-cash-coin text-success';
    if (strpos($cat, 'belanja') !== false || strpos($cat, 'paket') !== false) return 'bi-bag-fill text-danger';
    if (strpos($cat, 'listrik') !== false || strpos($cat, 'air') !== false || strpos($cat, 'internet') !== false) return 'bi-lightning-charge-fill text-info';
    return 'bi-tag-fill text-secondary'; // Default icon
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - CatatKeu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .table-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            margin-top: 2rem;
            overflow: hidden;
        }
        .search-box {
            position: relative;
            margin-bottom: 2rem;
        }
        .search-box input {
            border-radius: 50px;
            padding-left: 45px;
            border: 2px solid #e2e8f0;
            height: 50px;
        }
        .search-box input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .search-box i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 1.2rem;
        }
        .custom-table { border-collapse: separate; border-spacing: 0; width: 100%; }
        .custom-table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; font-weight: 600; padding: 16px; border: none;
            text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;
        }
        .custom-table thead th:first-child { border-radius: 12px 0 0 0; }
        .custom-table thead th:last-child { border-radius: 0 12px 0 0; }
        .custom-table tbody tr { transition: all 0.3s ease; }
        .custom-table tbody tr:hover { background-color: rgba(102, 126, 234, 0.05); transform: scale(1.01); }
        .custom-table tbody td { padding: 16px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        .custom-table tbody tr:last-child td { border-bottom: none; }
        .badge-category {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500;
            background: #f1f5f9; color: #475569;
        }
        .badge-income { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
        .badge-expense { background: linear-gradient(135deg, #cb2d3e 0%, #ef473a 100%); color: white; }
        .amount-text { font-weight: 700; font-size: 1.05rem; color: #2d3748; }
        .btn-action { padding: 6px 12px; font-size: 0.85rem; border-radius: 8px; margin: 0 2px; }
        .empty-state { text-align: center; padding: 3rem 1rem; color: #718096; }
        .empty-state i { font-size: 4rem; margin-bottom: 1rem; opacity: 0.5; }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Navigasi Utama">
            <div class="container">
                <a class="navbar-brand" href="dashboard.php"><i class="bi bi-wallet2"></i> CatatKeu</a>
                <div class="navbar-nav ms-auto">
                    <span class="nav-link text-white">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="container">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                <div>
                    <h1 class="fw-bold"><i class="bi bi-clock-history text-primary"></i> Riwayat Transaksi</h1>
                    <p class="text-muted mb-0">Kelola dan lacak semua transaksi keuanganmu</p>
                </div>
                <a href="tambah_transaksi.php" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
                </a>
            </div>
            
            <!-- FITUR PENCARIAN -->
            <form method="GET" action="" class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari kategori (misal: Makan) atau deskripsi..." value="<?= htmlspecialchars($search) ?>">
            </form>
            
            <?php if (empty($transactions)): ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>Tidak Ada Data Ditemukan</h4>
                    <p><?= !empty($search) ? 'Coba kata kunci pencarian lain.' : 'Mulai catat keuanganmu dengan menambah transaksi pertama!' ?></p>
                    <?php if (empty($search)): ?>
                        <a href="tambah_transaksi.php" class="btn btn-primary mt-3"><i class="bi bi-plus-lg me-1"></i> Tambah Transaksi</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th><i class="bi bi-calendar-event me-2"></i>Tanggal</th>
                                <th><i class="bi bi-tag me-2"></i>Kategori</th>
                                <th><i class="bi bi-chat-left-text me-2"></i>Deskripsi</th>
                                <th><i class="bi bi-arrow-left-right me-2"></i>Jenis</th>
                                <th class="text-end"><i class="bi bi-cash-stack me-2"></i>Nominal</th>
                                <th class="text-center"><i class="bi bi-gear me-2"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $trans): 
                                $iconClass = getCategoryIcon($trans['category']);
                            ?>
                            <tr>
                                <td><i class="bi bi-calendar3 me-2 text-muted"></i><?= date('d/m/Y', strtotime($trans['date'])) ?></td>
                                <td>
                                    <!-- IKON KATEGORI OTOMATIS -->
                                    <span class="badge-category">
                                        <i class="bi <?= $iconClass ?>"></i> <?= htmlspecialchars($trans['category']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($trans['description'] ?: '-') ?></td>
                                <td>
                                    <?php if ($trans['type'] == 'income'): ?>
                                        <span class="badge badge-income"><i class="bi bi-arrow-down-circle me-1"></i>Pemasukan</span>
                                    <?php else: ?>
                                        <span class="badge badge-expense"><i class="bi bi-arrow-up-circle me-1"></i>Pengeluaran</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end amount-text">Rp <?= number_format($trans['amount'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <a href="edit_transaksi.php?id=<?= $trans['id'] ?>" class="btn btn-warning btn-action"><i class="bi bi-pencil-fill"></i></a>
                                    <a href="hapus_transaksi.php?id=<?= $trans['id'] ?>" class="btn btn-danger btn-action" onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash-fill"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <div class="mt-4">
                <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard</a>
            </div>
        </div>
    </main>
    
    <footer class="container mt-5 py-3">
        <p class="text-center text-muted small">© 2026 CatatKeu - Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> oleh Naurah</p>
    </footer>
</body>
</html>