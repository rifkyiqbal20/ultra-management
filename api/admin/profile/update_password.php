<?php
session_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);
ob_start();

header('Content-Type: application/json');

try {
    include '../../../config/database.php';

    if (!isset($_SESSION['id_karyawan'])) {
        throw new Exception("Sesi login berakhir.");
    }
    
    $username = $_SESSION['id_karyawan'];
    $input = json_decode(file_get_contents('php://input'), true);

    $oldPass = $input['old_password'] ?? '';
    $newPass = $input['new_password'] ?? '';
    $confirmPass = $input['confirm_password'] ?? '';

    // Validasi Input
    if (empty($oldPass) || empty($newPass)) {
        throw new Exception("Password lama dan baru wajib diisi.");
    }
    if ($newPass !== $confirmPass) {
        throw new Exception("Konfirmasi password baru tidak cocok.");
    }
    if (strlen($newPass) < 6) {
        throw new Exception("Password baru minimal 6 karakter.");
    }

    // Cek Password Lama
    $cekQuery = mysqli_query($koneksi, "SELECT password FROM users WHERE username = '$username'");
    $userData = mysqli_fetch_assoc($cekQuery);

    // Asumsi password di database menggunakan MD5 (sesuai script login sebelumnya)
    // Jika pakai password_hash(), ganti md5() dengan password_verify()
    if (md5($oldPass) !== $userData['password']) {
        throw new Exception("Password lama salah.");
    }

    // Update Password
    $newHash = md5($newPass);
    $update = mysqli_query($koneksi, "UPDATE users SET password = '$newHash' WHERE username = '$username'");

    if ($update) {
        ob_end_clean();
        echo json_encode(['status' => 'success', 'message' => 'Password berhasil diubah.']);
    } else {
        throw new Exception("Gagal update database: " . mysqli_error($koneksi));
    }

} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>