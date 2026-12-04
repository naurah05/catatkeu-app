<?php
// File: config.example.php
// CONTOH konfigurasi database - SALIN file ini menjadi config.php dan sesuaikan

$host = 'localhost';
$dbname = 'catatkeu_db';
$username = 'root';
$password = ''; // Ganti dengan password database kamu

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>
