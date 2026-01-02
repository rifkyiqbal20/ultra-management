<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$dataLaporan = $input['data'];

if (empty($dataLaporan)) {
    echo json_encode(['status' => 'error', 'message' => 'Tidak ada data']);
    exit;
}

$successCount = 0;
$skippedCount = 0;
$skippedNames = [];

foreach ($dataLaporan as $row) {
    // 1. Validasi Skip baris kosong (Voucher 0 & Status Kosong)
    if ($row['jml_voucher'] == 0 && empty($row['status_absen'])) {
        continue; 
    }

    $id_karyawan = $row['id_karyawan'];
    $tanggal     = $row['tanggal_laporan'];

    // 2. CEK DUPLIKAT: Apakah karyawan ini SUDAH ADA laporan di tanggal ini?
    $check = mysqli_query($koneksi, "SELECT id_laporan FROM laporan_harian WHERE id_karyawan='$id_karyawan' AND tanggal_laporan='$tanggal'");
    if (mysqli_num_rows($check) > 0) {
        $skippedCount++;
        // Kita simpan ID-nya untuk laporan error (bisa diganti nama jika mau query lagi)
        $skippedNames[] = $id_karyawan; 
        continue; // Skip loop ini, jangan insert
    }

    // Ambil data lainnya
    $id_outlet   = $row['id_outlet'];
    $voucher     = (int)$row['jml_voucher'];
    $omset       = (float)$row['omset_bruto'];
    $wajib       = (float)$row['potongan_simpanan_wajib'];
    $sukarela    = (float)$row['setoran_simpanan_sukarela'];
    $status_input = $row['status_absen'];
    $keterangan  = $row['keterangan'] ?? ''; 
    $pj          = $row['penanggung_jawab'];
    $dibuat_oleh = $_SESSION['level'] ?? 'Admin'; 

    $status_final = ($voucher > 0) ? 'Hadir' : $status_input;

    $sql = "INSERT INTO laporan_harian 
            (id_karyawan, id_outlet, tanggal_laporan, jml_voucher, omset_bruto, potongan_simpanan_wajib, setoran_simpanan_sukarela, status_absen, keterangan, penanggung_jawab, dibuat_oleh, dibuat_kapan, dirubah_kapan)
            VALUES 
            ('$id_karyawan', '$id_outlet', '$tanggal', $voucher, $omset, $wajib, $sukarela, '$status_final', '$keterangan', '$pj', '$dibuat_oleh', NOW(), NOW())";

    if (mysqli_query($koneksi, $sql)) {
        $successCount++;
    }
}

// Respon Balikan
if ($successCount > 0) {
    $msg = "$successCount data berhasil disimpan.";
    if ($skippedCount > 0) {
        $msg .= " Namun $skippedCount data GAGAL karena sudah ada (Duplikat).";
    }
    echo json_encode(['status' => 'success', 'message' => $msg]);
} elseif ($skippedCount > 0) {
    echo json_encode(['status' => 'error', 'message' => "Semua data ($skippedCount) gagal disimpan karena sudah ada laporan di tanggal tersebut."]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data (SQL Error/Data Kosong).']);
}
?>