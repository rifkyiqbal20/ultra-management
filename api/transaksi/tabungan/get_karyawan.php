<?php
header('Content-Type: application/json');
include '../../../config/database.php';
$q = mysqli_query($koneksi, "SELECT id_karyawan, nama_panggung as nama_karyawan FROM master_karyawan WHERE status_karyawan='Aktif' ORDER BY nama_panggung ASC");
$data = [];
while($r = mysqli_fetch_assoc($q)) $data[] = $r;
echo json_encode($data);
?>