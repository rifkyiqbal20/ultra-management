<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// Terima Input JSON
$input = json_decode(file_get_contents('php://input'), true);

$id_karyawan = $input['id_karyawan'] ?? '';
$tanggal     = $input['tanggal_penarikan'] ?? date('Y-m-d');
$nominal     = (float)($input['nominal'] ?? 0);
$keterangan  = $input['keterangan'] ?? '';
$dibuat_oleh = 'Admin'; // Bisa diganti session username

if (empty($id_karyawan) || $nominal <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap atau nominal nol']);
    exit;
}

// Cek Saldo Dulu (Optional tapi Recommended)
// Hitung Total Masuk
$qMasuk = mysqli_query($koneksi, "SELECT SUM(potongan_simpanan_wajib) as total FROM laporan_harian WHERE id_karyawan='$id_karyawan'");
$dMasuk = mysqli_fetch_assoc($qMasuk);
$totalMasuk = (float)$dMasuk['total'];

// Hitung Total Keluar
$qKeluar = mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM penarikan_tabungan WHERE id_karyawan='$id_karyawan'");
$dKeluar = mysqli_fetch_assoc($qKeluar);
$totalKeluar = (float)$dKeluar['total'];

$saldoSaatIni = $totalMasuk - $totalKeluar;

if ($nominal > $saldoSaatIni) {
    echo json_encode(['status' => 'error', 'message' => 'Saldo tidak mencukupi! Saldo saat ini: ' . number_format($saldoSaatIni)]);
    exit;
}

// Proses Simpan
$sql = "INSERT INTO penarikan_tabungan (id_karyawan, tanggal_penarikan, nominal, keterangan, dibuat_oleh) 
        VALUES ('$id_karyawan', '$tanggal', '$nominal', '$keterangan', '$dibuat_oleh')";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Penarikan berhasil disimpan']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>