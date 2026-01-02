<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$query = mysqli_query($koneksi, "SELECT id_karyawan, nama_panggung AS nama_karyawan FROM master_karyawan WHERE status_karyawan='Aktif' AND jabatan='Staff' ORDER BY nama_panggung ASC");
$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}
echo json_encode($data);
?>