<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// Ambil data User + Info Karyawan (Nama Panggung)
$sql = "SELECT 
            u.id_user,
            u.id_karyawan,
            u.username,
            u.level,
            u.status_aktif,
            u.created_at,
            mk.nama_panggung,
            mp.nama_lengkap_ktp
        FROM users u
        LEFT JOIN master_karyawan mk ON u.id_karyawan = mk.id_karyawan
        LEFT JOIN master_pribadi mp ON mk.nik = mp.nik
        ORDER BY u.created_at ASC";

$query = mysqli_query($koneksi, $sql);
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    // Jika user admin/owner tidak punya data karyawan, nama panggung kosong
    if(empty($row['nama_panggung'])) {
        $row['nama_panggung'] = "System/Owner"; 
    }
    $data[] = $row;
}

echo json_encode($data);
?>