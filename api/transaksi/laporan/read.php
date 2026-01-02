<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$username = $_SESSION['id_karyawan'] ?? '';
$level    = $_SESSION['level'] ?? '';

// Base Query
$sql = "SELECT 
            lh.*,
            mk.nama_panggung AS nama_karyawan,
            mo.nama_outlet
        FROM laporan_harian lh
        LEFT JOIN master_karyawan mk ON lh.id_karyawan = mk.id_karyawan
        LEFT JOIN master_outlet mo ON lh.id_outlet = mo.id_outlet";

// LOGIC FILTER: Jika BUKAN Owner/Super Admin, batasi data
if ($level !== 'Owner' && $level !== 'Super Admin') {
    // Admin hanya bisa melihat data dimana dia adalah Penanggung Jawab (PJ)
    // ATAU data yang dia buat sendiri (dibuat_oleh)
    $sql .= " WHERE lh.penanggung_jawab = '$username' OR lh.dibuat_oleh = '$username'";
}

$sql .= " ORDER BY lh.tanggal_laporan DESC, lh.dibuat_kapan DESC";

$query = mysqli_query($koneksi, $sql);
$data = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $row['jml_voucher'] = (int)$row['jml_voucher'];
        $row['omset_bruto'] = (float)$row['omset_bruto'];
        $row['potongan_simpanan_wajib'] = (float)$row['potongan_simpanan_wajib'];
        $row['setoran_simpanan_sukarela'] = (float)$row['setoran_simpanan_sukarela'];
        $row['penanggung_jawab'] = $row['penanggung_jawab'] ?? '-';
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>