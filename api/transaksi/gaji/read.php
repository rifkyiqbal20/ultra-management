<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// Gabungkan data Slip Gaji dengan Nama Karyawan
$sql = "SELECT 
            sg.*,
            mk.nama_panggung AS nama_karyawan
        FROM slip_gaji sg
        LEFT JOIN master_karyawan mk ON sg.id_karyawan = mk.id_karyawan
        ORDER BY sg.tgl_generate DESC, sg.dibuat_kapan DESC";

$query = mysqli_query($koneksi, $sql);
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    // Pastikan angka dikirim sebagai number (bukan string) agar sorting JS aman
    $row['periode_bulan'] = (int)$row['periode_bulan'];
    $row['periode_tahun'] = (int)$row['periode_tahun'];
    $row['total_kehadiran'] = (int)$row['total_kehadiran'];
    $row['total_voucher'] = (float)$row['total_voucher'];
    $row['total_pendapatan_kotor'] = (float)$row['total_pendapatan_kotor'];
    $row['total_potongan'] = (float)$row['total_potongan'];
    $row['gaji_bersih'] = (float)$row['gaji_bersih'];
    
    // Buat kolom 'periode' gabungan untuk tampilan/search
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $nama_bulan = isset($bulanIndo[$row['periode_bulan']]) ? $bulanIndo[$row['periode_bulan']] : '';
    $row['periode'] = $nama_bulan . ' ' . $row['periode_tahun'];

    $data[] = $row;
}

echo json_encode($data);
?>