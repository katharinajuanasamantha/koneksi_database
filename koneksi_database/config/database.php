<?php
// File: config/database.php
// Koneksi ke MySQL menggunakan PDO + membuat database dan tabel otomatis

$host = 'localhost';
$user = 'root';       // ganti sesuai username MySQL kamu
$pass = '';           // ganti sesuai password MySQL kamu
$dbname = 'my_app_db'; // nama database yang akan dibuat

try {
    // Koneksi awal tanpa memilih database (untuk membuat database)
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Buat database jika belum ada
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    echo "Database `$dbname` berhasil dibuat atau sudah ada.<br>";

    // Koneksi ulang ke database yang baru dibuat
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Buat tabel contoh: users
    $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ";
    $pdo->exec($sql);
    echo "Tabel `users` berhasil dibuat atau sudah ada.<br>";

} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
