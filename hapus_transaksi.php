<?php
// File: hapus_transaksi.php
// Proses menghapus transaksi (Delete)

session_start();
require_once 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Cek apakah ada ID transaksi
if (!isset($_GET['id'])) {
    header('Location: riwayat.php');
    exit;
}

$trans_id = (int) $_GET['id'];

try {
    // Hapus transaksi (hanya milik user yang login)
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$trans_id, $user_id]);
    
    // Redirect ke riwayat dengan pesan sukses
    header('Location: riwayat.php?deleted=1');
    exit;
    
} catch(PDOException $e) {
    header('Location: riwayat.php?error=1');
    exit;
}
?>