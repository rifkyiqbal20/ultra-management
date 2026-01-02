<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
include '../../../config/database.php';

// Query JOIN untuk menggabungkan data Kontrak (Karyawan) & Data Diri (Pribadi)
// $sql = "SELECT 
//             mk.id_karyawan,
//             mk.nik,
//             mk.nama_panggung,
//             mk.jabatan,
//             mk.biaya_adm,
//             mk.biaya_salon,
//             mk.tanggal_bergabung,
//             mk.tanggal_resign,
//             mk.status_karyawan,
//             mk.dibuat_kapan,
//             mk.dirubah_kapan,
//             mk.dibuat_oleh,
//             mp.nama_lengkap_ktp,
//             mp.tempat_lahir,
//             mp.tanggal_lahir,
//             mp.alamat_ktp,
//             mp.domisili,
//             mp.file_foto,
//             mp.file_ktp,
//             mp.file_kk,
//             mp.file_cv,
//             mp.file_lamaran
//         FROM master_karyawan mk
//         JOIN master_pribadi mp ON mk.nik = mp.nik
//         ORDER BY mk.dibuat_kapan ASC";
$sql = "SELECT 
            mk.id_karyawan,
            mk.nik,
            mk.nama_panggung,
            mk.jabatan,
            mk.biaya_adm,
            mk.biaya_salon,
            mk.tanggal_bergabung,
            mk.tanggal_resign,
            mk.status_karyawan,
            mk.dibuat_kapan,
            mk.dirubah_kapan,
            mk.dibuat_oleh,
            mk.id_outlet,          -- TAMBAHAN 1: Ambil ID Outlet
            mo.nama_outlet,        -- TAMBAHAN 2: Ambil Nama Outlet
            mp.nama_lengkap_ktp,
            mp.tempat_lahir,
            mp.tanggal_lahir,
            mp.alamat_ktp,
            mp.domisili,
            mp.file_foto,
            mp.file_ktp,
            mp.file_kk,
            mp.file_cv,
            mp.file_lamaran
        FROM master_karyawan mk
        JOIN master_pribadi mp ON mk.nik = mp.nik
        LEFT JOIN master_outlet mo ON mk.id_outlet = mo.id_outlet  -- TAMBAHAN 3: Join ke tabel outlet
        ORDER BY mk.dibuat_kapan ASC";

$query = mysqli_query($koneksi, $sql);
$data = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>