<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_kasbon   = $input['id_kasbon'];
$id_karyawan = $input['id_karyawan'];
$tanggal     = $input['tanggal_kasbon'];
$kategori    = $input['kategori'];
$nominal     = (float)$input['nominal'];
$status      = $input['status_pelunasan'];
$keterangan  = $input['keterangan'];
$diubah_oleh = $_SESSION['username'] ?? 'Admin';

// Ambil Nama Karyawan terbaru untuk update keterangan Cash Flow
$sqlKaryawan = "SELECT nama_panggung FROM master_karyawan WHERE id_karyawan = '$id_karyawan'";
$queryKaryawan = mysqli_query($koneksi, $sqlKaryawan);
$dataKaryawan = mysqli_fetch_assoc($queryKaryawan);
$nama_panggung = $dataKaryawan['nama_panggung'] ?? 'Karyawan';

mysqli_begin_transaction($koneksi);

try {
    // 1. Update Data Kasbon
    $sql = "UPDATE kasbon SET 
            id_karyawan='$id_karyawan', 
            tanggal_kasbon='$tanggal', 
            kategori='$kategori', 
            nominal=$nominal, 
            status_pelunasan='$status', 
            keterangan='$keterangan',
            dirubah_kapan=NOW()
            WHERE id_kasbon='$id_kasbon'";

    if (!mysqli_query($koneksi, $sql)) {
        throw new Exception("Gagal update kasbon: " . mysqli_error($koneksi));
    }

    // 2. TRIGGER OTOMATIS: Update juga di tabel keuangan_management
    // Kita cari transaksi yang keterangannya mengandung ID Kasbon ini
    $keterangan_baru = "Kasbon: $nama_panggung ($kategori - $keterangan) [ID:$id_kasbon]";

    $sqlUpdateCF = "UPDATE keuangan_management SET 
                    tanggal = '$tanggal',
                    nominal = $nominal,
                    keterangan = '$keterangan_baru',
                    dibuat_oleh = '$diubah_oleh'
                    WHERE keterangan LIKE '%[ID:$id_kasbon]%' 
                    AND kategori = 'Kasbon Karyawan'";

    if (!mysqli_query($koneksi, $sqlUpdateCF)) {
        throw new Exception("Gagal sinkronisasi ke Cash Flow: " . mysqli_error($koneksi));
    }

    mysqli_commit($koneksi);
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>