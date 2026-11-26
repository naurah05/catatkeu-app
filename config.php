<?php
// File: config.php
// Konfigurasi koneksi database menggunakan PDO

$host = 'localhost';
$dbname = 'catatkeu_db';
$username = 'root';
$password = '';

try {
    // Membuat koneksi PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set mode error PDO ke exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Koneksi berhasil - tidak perlu echo lagi
    
} catch(PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>