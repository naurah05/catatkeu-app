<?php
// File: dashboard.php
// Halaman dashboard utama dengan Web Semantic, UI Modern, dan Chart.js

session_start();
require_once 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// 1. Ambil data ringkasan keuangan
try {
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as total_income,
            COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as total_expense
        FROM transactions 
        WHERE user_id = ?
    ");
    $stmt->execute([$user_id]);
    $summary = $stmt->fetch();
    
    $total_income = $summary['total_income'];
    $total_expense = $summary['total_expense'];
    $balance = $total_income - $total_expense;
    
} catch(PDOException $e) {
    $total_income = 0;
    $total_expense = 0;
    $balance = 0;
}

// 2. Ambil data untuk Grafik (Pengeluaran per Kategori)
$chart_labels = [];
$chart_data = [];

try {
    $stmt_chart = $pdo->prepare("
        SELECT category, SUM(amount) as total 
        FROM transactions 
        WHERE user_id = ? AND type = 'expense' 
        GROUP BY category
    ");
    $stmt_chart->execute([$user_id]);
    
    while($row = $stmt_chart->fetch()) {
        $chart_labels[] = $row['category'];
        $chart_data[] = (float) $row['total'];
    }
} catch(PDOException $e) {
    // Biarkan kosong jika error
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Meta Tags untuk SEO (Web Semantic) -->
    <meta name="description" content="CatatKeu adalah aplikasi pencatatan keuangan pribadi untuk mengelola pemasukan dan pengeluaran harian secara efisien.">
    <meta name="author" content="Naurah - Mahasiswa Teknik Informatika">
    <meta name="keywords" content="keuangan, pencatatan, aplikasi web, php, mysql, semantic web">
    
    <title>Dashboard - CatatKeu</title>
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- JSON-LD: Structured Data untuk Mesin Pencari (Schema.org) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebApplication",
      "name": "CatatKeu",
      "description": "Aplikasi web sederhana untuk pencatatan keuangan pribadi.",
      "url": "http://localhost/catatkeu/dashboard.php",
      "applicationCategory": "FinanceApplication",
      "operatingSystem": "Web Browser",
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "IDR"
      },
      "author": {
        "@type": "Person",
        "name": "Naurah"
      }
    }
    </script>
</head>
<body>
    <!-- HEADER: Navigasi Utama -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Navigasi Utama">
            <div class="container">
                <a class="navbar-brand" href="dashboard.php">
                    <i class="bi bi-wallet2"></i> CatatKeu
                </a>
                <div class="navbar-nav ms-auto">
                    <span class="nav-link text-white">Halo, <?= htmlspecialchars($username) ?></span>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- MAIN: Konten Utama Halaman -->
    <main class="container mt-4 py-3">
        <h1 class="mb-4 fw-bold">Dashboard Keuangan</h1>
        
        <!-- SECTION: Ringkasan Saldo -->
        <section class="row" aria-label="Ringkasan Saldo">
            <article class="col-md-4 mb-4">
                <div class="card text-white bg-gradient-success h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start">
                            <h2 class="card-title h5 mb-0">Total Pemasukan</h2>
                            <i class="bi bi-arrow-down-circle fs-2 opacity-75"></i>
                        </div>
                        <p class="card-text display-6 fw-bold mt-3">Rp <?= number_format($total_income, 0, ',', '.') ?></p>
                    </div>
                </div>
            </article>
            
            <article class="col-md-4 mb-4">
                <div class="card text-white bg-gradient-danger h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start">
                            <h2 class="card-title h5 mb-0">Total Pengeluaran</h2>
                            <i class="bi bi-arrow-up-circle fs-2 opacity-75"></i>
                        </div>
                        <p class="card-text display-6 fw-bold mt-3">Rp <?= number_format($total_expense, 0, ',', '.') ?></p>
                    </div>
                </div>
            </article>
            
            <article class="col-md-4 mb-4">
                <div class="card text-white bg-gradient-info h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start">
                            <h2 class="card-title h5 mb-0">Saldo Saat Ini</h2>
                            <i class="bi bi-wallet2 fs-2 opacity-75"></i>
                        </div>
                        <p class="card-text display-6 fw-bold mt-3">Rp <?= number_format($balance, 0, ',', '.') ?></p>
                    </div>
                </div>
            </article>
        </section>

        <!-- SECTION: Visualisasi Data (Chart.js) -->
        <section class="row mt-2" aria-label="Visualisasi Data">
            <article class="col-md-8 mb-4 mx-auto">
                <div class="card p-4">
                    <h5 class="card-title mb-3 fw-bold text-center">
                        <i class="bi bi-pie-chart-fill text-primary"></i> Analisis Pengeluaran
                    </h5>
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="expenseChart"></canvas>
                    </div>
                    <?php if (empty($chart_data)): ?>
                        <p class="text-center text-muted mt-3 small">Belum ada data pengeluaran untuk ditampilkan.</p>
                    <?php endif; ?>
                </div>
            </article>
        </section>
        
        <!-- SECTION: Menu Aksi Cepat -->
        <section class="mt-2" aria-label="Menu Aksi Cepat">
            <a href="tambah_transaksi.php" class="btn btn-primary me-2">
                <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
            </a>
            <a href="riwayat.php" class="btn btn-success">
                <i class="bi bi-list-ul me-1"></i> Lihat Riwayat Transaksi
            </a>
        </section>
    </main>
    
    <!-- FOOTER: Informasi Kaki Halaman -->
    <footer class="container mt-5 py-3">
        <p class="text-center text-muted small">© 2026 CatatKeu - Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> oleh Naurah</p>
    </footer>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Cek apakah ada data pengeluaran
        <?php if (!empty($chart_data)): ?>
            const ctx = document.getElementById('expenseChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut', // Tipe grafik donat (lebih modern)
                data: {
                    labels: <?= json_encode($chart_labels) ?>, // Ambil kategori dari PHP
                    datasets: [{
                        data: <?= json_encode($chart_data) ?>, // Ambil nominal dari PHP
                        backgroundColor: [
                            '#667eea', // Ungu
                            '#11998e', // Hijau
                            '#ef473a', // Merah
                            '#f6d365', // Kuning
                            '#764ba2', // Ungu Tua
                            '#ff9a9e'  // Pink
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { family: 'Poppins', size: 12 },
                                padding: 20,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += 'Rp ' + context.parsed.toLocaleString('id-ID');
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>