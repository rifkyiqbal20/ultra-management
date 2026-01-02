<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_karyawan = $input['id_karyawan'];
$tanggal     = $input['tanggal_kasbon'];
$kategori    = $input['kategori'];
$nominal     = (float)$input['nominal'];
$status      = $input['status_pelunasan'];
$keterangan  = $input['keterangan'];
$dibuat_oleh = $_SESSION['username'] ?? 'Admin';

// Ambil Nama Karyawan untuk Keterangan di Cash Flow
$sqlKaryawan = "SELECT nama_panggung, id_outlet FROM master_karyawan WHERE id_karyawan = '$id_karyawan'";
$queryKaryawan = mysqli_query($koneksi, $sqlKaryawan);
$dataKaryawan = mysqli_fetch_assoc($queryKaryawan);
$nama_panggung = $dataKaryawan['nama_panggung'] ?? 'Karyawan';
$id_outlet = "OUT-0001" ?? null; // Id Outlet Hard Code

mysqli_begin_transaction($koneksi);

try {
    // 1. Simpan Data Kasbon
    $sql = "INSERT INTO kasbon 
            (id_karyawan, tanggal_kasbon, kategori, nominal, status_pelunasan, keterangan, dibuat_oleh, dibuat_kapan, dirubah_kapan)
            VALUES 
            ('$id_karyawan', '$tanggal', '$kategori', $nominal, '$status', '$keterangan', '$dibuat_oleh', NOW(), NOW())";

    if (!mysqli_query($koneksi, $sql)) {
        throw new Exception("Gagal simpan kasbon: " . mysqli_error($koneksi));
    }

    // 2. TRIGGER OTOMATIS: Insert ke Cash Flow sebagai Pengeluaran
    // Kita gunakan kategori 'Kasbon Karyawan' agar mudah difilter
    $id_kasbon_baru = mysqli_insert_id($koneksi); // Ambil ID yang baru saja dibuat

    // Masukkan ke Cash Flow dengan menyertakan ID sebagai penanda (identifier)
    $keterangan_cf = "Kasbon: $nama_panggung ($kategori - $keterangan) [ID:$id_kasbon_baru]";

    $sqlCashFlow = "INSERT INTO keuangan_management 
                    (tanggal, jenis, kategori, nominal, keterangan, id_outlet, dibuat_oleh) 
                    VALUES 
                    ('$tanggal', 'Pengeluaran', 'Kasbon Karyawan', $nominal, '$keterangan_cf', '$id_outlet', '$dibuat_oleh')";

    if (!mysqli_query($koneksi, $sqlCashFlow)) {
        throw new Exception("Gagal catat pengeluaran cash flow: " . mysqli_error($koneksi));
    }

    mysqli_commit($koneksi);
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>