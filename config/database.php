<?php
session_start();

// Deteksi apakah sedang berjalan di Localhost atau Live Server (Hostinger)
// Jika domain adalah localhost, 127.0.0.1, atau IP lokal (192.168.x.x)
$is_local = ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1' || strpos($_SERVER['HTTP_HOST'], '192.168.') !== false);

if ($is_local) {
    // === KONFIGURASI LOKAL (XAMPP) ===
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "ultra_group_management";
    
    // Base URL Otomatis untuk Local
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    // Ambil path folder project secara otomatis (misal: /ultra_management)
    // Menghapus subfolder system jika script dipanggil dari dalam
    $path = str_replace(['/page', '/api', '/config'], '', dirname($_SERVER['SCRIPT_NAME']));
    // Pastikan path menggunakan forward slash
    $path = str_replace('\\', '/', $path);
    
    $base_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . $path;

} else {
    // === KONFIGURASI HOSTINGER / LIVE ===
    // ⚠️ PENTING: ISI DENGAN DATA DARI HOSTINGER ANDA SETELAH UPLOAD
    $host = "localhost";        
    $user = "u123456789_user";  // Ganti dengan User Database dari Hostinger
    $pass = "PasswordDBAnda";   // Ganti dengan Password Database
    $db   = "u123456789_db";    // Ganti dengan Nama Database
    
    // Base URL Otomatis untuk Live
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $base_url = $protocol . "://" . $_SERVER['HTTP_HOST'];
}

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) { 
    die("Gagal koneksi Database: " . mysqli_connect_error()); 
}
?>