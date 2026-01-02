<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// 1. Ambil Parameter Filter Tanggal
$start = $_GET['start_date'] ?? date('Y-m-01');
$end   = $_GET['end_date'] ?? date('Y-m-t');

// Ambil bulan dan tahun untuk filter data periodik (Kasbon/Slip)
$bulan = date('n', strtotime($start));
$tahun = date('Y', strtotime($start));

try {
    // =================================================================
    // SECTION 1: PENDAPATAN (INCOME)
    // =================================================================

    // A. Total Voucher & Omset (Voucher * 225.000)
    $sqlVoucher = "SELECT IFNULL(SUM(jml_voucher), 0) as total FROM laporan_harian 
                   WHERE tanggal_laporan BETWEEN '$start' AND '$end'";
    $qVoucher = mysqli_query($koneksi, $sqlVoucher);
    $total_voucher = (int)mysqli_fetch_assoc($qVoucher)['total'];
    $income_voucher = $total_voucher * 225000;

    // B. Pemasukan Internal (Otomatis dari Cash Flow saat Generate Gaji)
    $sqlInternal = "SELECT 
        SUM(CASE WHEN kategori = 'Refund Adm' THEN nominal ELSE 0 END) as total_adm,
        SUM(CASE WHEN kategori = 'Refund Salon' THEN nominal ELSE 0 END) as total_salon,
        SUM(CASE WHEN kategori = 'Pelunasan Kasbon' THEN nominal ELSE 0 END) as total_kasbon,
        SUM(CASE WHEN kategori = 'Potongan Charge' THEN nominal ELSE 0 END) as total_charge
        FROM keuangan_management 
        WHERE jenis = 'Pemasukan' AND tanggal BETWEEN '$start' AND '$end'";
    $qInternal = mysqli_query($koneksi, $sqlInternal);
    $dInternal = mysqli_fetch_assoc($qInternal);

    // C. Pemasukan Lain-lain (Manual di Cash Flow)
    $sqlManualIn = "SELECT IFNULL(SUM(nominal), 0) as total FROM keuangan_management 
                    WHERE jenis = 'Pemasukan' 
                    AND kategori NOT IN ('Refund Adm', 'Refund Salon', 'Pelunasan Kasbon', 'Potongan Charge')
                    AND tanggal BETWEEN '$start' AND '$end'";
    $qManualIn = mysqli_query($koneksi, $sqlManualIn);
    $income_other = (float)mysqli_fetch_assoc($qManualIn)['total'];

    $total_income = $income_voucher + (float)$dInternal['total_adm'] + (float)$dInternal['total_salon'] + 
                    (float)$dInternal['total_kasbon'] + (float)$dInternal['total_charge'] + $income_other;

    // =================================================================
    // SECTION 2: BEBAN POKOK (COGS)
    // =================================================================

    // A. Gaji Staff (Gaji Bersih yang terinput otomatis di Cash Flow)
    $sqlGaji = "SELECT IFNULL(SUM(nominal), 0) as total FROM keuangan_management 
                WHERE jenis = 'Pengeluaran' AND kategori = 'Gaji Staff' 
                AND tanggal BETWEEN '$start' AND '$end'";
    $qGaji = mysqli_query($koneksi, $sqlGaji);
    $total_gaji_bersih = (float)mysqli_fetch_assoc($qGaji)['total'];

    // B. Pemberian Kasbon (Uang Keluar saat karyawan meminjam)
    // Diambil dari transaksi 'Kasbon Karyawan' jenis Pengeluaran di Cash Flow
    $sqlKasbonOut = "SELECT IFNULL(SUM(nominal), 0) as total FROM keuangan_management 
                     WHERE jenis = 'Pengeluaran' AND kategori = 'Kasbon Karyawan' 
                     AND tanggal BETWEEN '$start' AND '$end'";
    $qKasbonOut = mysqli_query($koneksi, $sqlKasbonOut);
    $total_kasbon_out = (float)mysqli_fetch_assoc($qKasbonOut)['total'];

    $total_cogs = $total_gaji_bersih + $total_kasbon_out;

    // =================================================================
    // SECTION 3: BEBAN OPERASIONAL (EXPENSES)
    // =================================================================

    // A. Biaya Berbasis Voucher (Rumus Fix)
    $exp_ciwox     = $total_voucher * 27500;
    $exp_naura     = $total_voucher * 27500;
    $exp_kas       = $total_voucher * 5000;
    $exp_pengawas  = $total_voucher * 15000;

    // B. Biaya Operasional Management (Pengeluaran Manual)
    // Mengecualikan Gaji Staff & Kasbon (karena sudah masuk COGS)
    $sqlManualOut = "SELECT IFNULL(SUM(nominal), 0) as total FROM keuangan_management 
                     WHERE jenis = 'Pengeluaran' 
                     AND kategori NOT IN ('Gaji Staff', 'Kasbon Karyawan')
                     AND tanggal BETWEEN '$start' AND '$end'";
    $qManualOut = mysqli_query($koneksi, $sqlManualOut);
    $exp_other = (float)mysqli_fetch_assoc($qManualOut)['total'];

    $total_operational = $exp_ciwox + $exp_naura + $exp_kas + $exp_pengawas + $exp_other;

    // =================================================================
    // SECTION 4: LABA BERSIH
    // =================================================================
    $net_profit = $total_income - $total_cogs - $total_operational;

    // Output JSON untuk dikirim ke Frontend (JavaScript)
    echo json_encode([
        'status' => 'success',
        'data' => [
            'periode' => date('d M Y', strtotime($start)) . ' s/d ' . date('d M Y', strtotime($end)),
            'metrics' => [
                'total_voucher'   => $total_voucher,
                'income_voucher'  => $income_voucher,
                'income_other'    => $income_other,
                'detail_internal' => [
                    'adm'    => (float)$dInternal['total_adm'],
                    'salon'  => (float)$dInternal['total_salon'],
                    'kasbon' => (float)$dInternal['total_kasbon'],
                    'charge' => (float)$dInternal['total_charge']
                ],
                'total_income'    => $total_income,
                'cogs_staff'      => $total_gaji_bersih,
                'total_kasbon_out'=> $total_kasbon_out, // Data baru untuk Excel
                'exp_ciwox'       => $exp_ciwox,
                'exp_naura'       => $exp_naura,
                'exp_kas'         => $exp_kas,
                'exp_pengawas'    => $exp_pengawas,
                'exp_other'       => $exp_other,
                'total_expense'   => $total_operational,
                'net_profit'      => $net_profit
            ]
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}