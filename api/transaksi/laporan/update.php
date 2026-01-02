<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_laporan  = $input['id_laporan'];
$id_karyawan = $input['id_karyawan'];
$id_outlet   = $input['id_outlet'];
$tanggal     = $input['tanggal_laporan'];
$voucher     = (int)$input['jml_voucher'];
$omset       = (float)$input['omset_bruto'];
$wajib       = (float)$input['potongan_simpanan_wajib'];
$sukarela    = (float)$input['setoran_simpanan_sukarela'];
$pj          = $input['penanggung_jawab'];

// Ambil input terpisah
$status_input = $input['status_absen'];
$keterangan   = $input['keterangan'];

// Logika Status Absen
$status_final = ($voucher > 0) ? 'Hadir' : $status_input;

$sql = "UPDATE laporan_harian SET 
        id_karyawan='$id_karyawan', 
        id_outlet='$id_outlet', 
        tanggal_laporan='$tanggal', 
        jml_voucher=$voucher, 
        omset_bruto=$omset, 
        potongan_simpanan_wajib=$wajib, 
        setoran_simpanan_sukarela=$sukarela, 
        status_absen='$status_final',  
        keterangan='$keterangan',      
        penanggung_jawab='$pj',
        dirubah_kapan=NOW()
        WHERE id_laporan='$id_laporan'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>