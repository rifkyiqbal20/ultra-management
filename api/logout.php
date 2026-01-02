<?php
session_start();

// Hapus semua data session
session_destroy();

// Panggil config untuk ambil base_url (opsional, tapi bagus untuk redirect absolute)
include '../config/database.php'; 

// Kembalikan ke halaman login
header("Location: " . $base_url);
exit;
?>