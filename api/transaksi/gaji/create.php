<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_karyawan = $input['id_karyawan'];
$bulan       = $input['periode_bulan'];
$tahun       = $input['periode_tahun'];
$tgl_gen     = $input['tgl_generate']; 
$dibuat_oleh = $_SESSION['username'] ?? 'Admin';

// --- PERBAIKAN TANGGAL CASH FLOW ---
// Membuat tanggal otomatis ke akhir bulan periode gaji
$tgl_cash_flow = date("Y-m-t", strtotime("$tahun-$bulan-01")); 

$id_outlet_default = 'OUT-0001'; 

// Ambil Nama Panggung dan ID Outlet asli karyawan
$qKaryawan = mysqli_query($koneksi, "SELECT nama_panggung, id_outlet FROM master_karyawan WHERE id_karyawan = '$id_karyawan'");
$dataK = mysqli_fetch_assoc($qKaryawan);
$nama_panggung = $dataK['nama_panggung'] ?? 'Karyawan';
$id_outlet_asli = $dataK['id_outlet'] ?? $id_outlet_default;

// Data untuk tabel slip_gaji
$hadir       = $input['total_kehadiran'];
$voucher     = $input['total_voucher']; 
$gaji_kotor  = $input['total_pendapatan_kotor'];
$potongan    = $input['total_potongan'];
$bersih      = (float)$input['gaji_bersih'];

// Detail Potongan untuk Cash Flow
$detail_pot  = $input['detail_potongan'];
$pot_adm     = (float)($detail_pot['potongan_adm'] ?? 0);
$pot_salon   = (float)($detail_pot['potongan_salon'] ?? 0);
$pot_kasbon  = (float)($detail_pot['total_kasbon'] ?? 0);
$pot_charge  = (float)($detail_pot['potongan_charge'] ?? 0); // Charge Absensi

mysqli_begin_transaction($koneksi);

try {
    // 1. Simpan Slip Gaji (Data lengkap dimasukkan ke sini)
    $sqlSlip = "INSERT INTO slip_gaji (id_karyawan, periode_bulan, periode_tahun, tgl_generate, total_kehadiran, total_voucher, total_pendapatan_kotor, total_potongan, gaji_bersih, json_detail_harian, json_detail_potongan, dibuat_oleh, dibuat_kapan)
                VALUES ('$id_karyawan', '$bulan', '$tahun', '$tgl_gen', '$hadir', '$voucher', '$gaji_kotor', '$potongan', '$bersih', '".json_encode($input['detail_harian'])."', '".json_encode($detail_pot)."', '$dibuat_oleh', NOW())";
    
    if (!mysqli_query($koneksi, $sqlSlip)) {
        throw new Exception("Gagal simpan slip: " . mysqli_error($koneksi));
    }
    $id_slip_baru = mysqli_insert_id($koneksi);

    // 2. TRIGGER CASH FLOW PEMASUKAN: Refund & Charge (Masuk ke Kantor Pusat)
    $items = [
        ['Refund Adm', $pot_adm, "Potongan Adm"],
        ['Refund Salon', $pot_salon, "Potongan Salon"],
        ['Pelunasan Kasbon', $pot_kasbon, "Pelunasan Kasbon"],
        ['Potongan Charge', $pot_charge, "Charge Absensi"]
    ];

    foreach ($items as $item) {
        if ($item[1] > 0) {
            $keterangan = "{$item[2]}: $nama_panggung (Periode $bulan/$tahun) [SLIP:#$id_slip_baru]";
            $sqlIn = "INSERT INTO keuangan_management (tanggal, jenis, kategori, nominal, keterangan, id_outlet, dibuat_oleh) 
                      VALUES ('$tgl_cash_flow', 'Pemasukan', '{$item[0]}', {$item[1]}, '$keterangan', '$id_outlet_default', '$dibuat_oleh')";
            mysqli_query($koneksi, $sqlIn);
        }
    }

    // 3. TRIGGER CASH FLOW PENGELUARAN: Gaji Bersih (Keluar dari Outlet Asli Karyawan)
    if ($bersih > 0) {
        $ket_gaji = "Gaji Bersih Staff: $nama_panggung (Periode $bulan/$tahun) [SLIP:#$id_slip_baru]";
        $sqlOut = "INSERT INTO keuangan_management (tanggal, jenis, kategori, nominal, keterangan, id_outlet, dibuat_oleh) 
                   VALUES ('$tgl_cash_flow', 'Pengeluaran', 'Gaji Staff', $bersih, '$ket_gaji', '$id_outlet_asli', '$dibuat_oleh')";
        
        if (!mysqli_query($koneksi, $sqlOut)) {
            throw new Exception("Gagal catat pengeluaran gaji: " . mysqli_error($koneksi));
        }
    }

    // 4. Update Status Kasbon Jadi Lunas
    $sqlLunas = "UPDATE kasbon SET status_pelunasan = 'Lunas', dirubah_kapan = NOW() 
                 WHERE id_karyawan = '$id_karyawan' AND status_pelunasan = 'Belum' 
                 AND MONTH(tanggal_kasbon) = '$bulan' AND YEAR(tanggal_kasbon) = '$tahun'";
    mysqli_query($koneksi, $sqlLunas);

    mysqli_commit($koneksi);
    echo json_encode(['status' => 'success', 'id_slip' => $id_slip_baru]);
} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}