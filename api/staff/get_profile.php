<?php
header('Content-Type: application/json');
include '../../config/database.php';

// Cek Session
if (!isset($_SESSION['id_karyawan'])) {
    echo json_encode(['status' => 'error', 'message' => 'Sesi habis']);
    exit;
}

$id_karyawan = $_SESSION['id_karyawan'];

// Query Data Karyawan
$query = mysqli_query($koneksi, "SELECT * FROM master_karyawan WHERE id_karyawan = '$id_karyawan'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    // Ambil inisial nama (2 huruf depan)
    $nama = $data['nama_panggung'] ?: $data['nama_lengkap_ktp'];
    $words = explode(" ", $nama);
    $initials = "";
    foreach ($words as $w) {
        $initials .= substr($w, 0, 1);
    }
    $initials = strtoupper(substr($initials, 0, 2));

    echo json_encode([
        'status' => 'success',
        'data' => [
            'nama' => $nama,
            'id' => $data['id_karyawan'],
            'jabatan' => $data['jabatan'],
            'initials' => $initials,
            'email' => strtolower(str_replace(' ', '.', $nama)) . '@company.com' // Dummy email generator
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
}
?>