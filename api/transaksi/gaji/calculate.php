<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

try {
    include '../../../config/database.php';

    $id_karyawan = $_GET['id_karyawan'] ?? '';
    $bulan       = $_GET['bulan'] ?? '';
    $tahun       = $_GET['tahun'] ?? '';

    if (empty($id_karyawan) || empty($bulan) || empty($tahun)) {
        throw new Exception("Parameter tidak lengkap");
    }

    // 1. DATA KARYAWAN
    $qKaryawan = mysqli_query($koneksi, "SELECT * FROM master_karyawan WHERE id_karyawan = '$id_karyawan'");
    $karyawan  = mysqli_fetch_assoc($qKaryawan);
    if (!$karyawan) throw new Exception("Karyawan tidak ditemukan");

    // ----------------------------------------------------
    // REVISI 1: VALIDASI PERIODE KERJA
    // ----------------------------------------------------
    $periode_ini_start = "$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-01";
    $periode_ini_end   = date("Y-m-t", strtotime($periode_ini_start));

    // Jika karyawan bergabung SETELAH akhir bulan ini, tolak.
    if ($karyawan['tanggal_bergabung'] > $periode_ini_end) {
        throw new Exception("Karyawan belum bekerja pada periode ini (Bergabung: " . date('d M Y', strtotime($karyawan['tanggal_bergabung'])) . ")");
    }
    // ----------------------------------------------------

    // 2. CEK DUPLIKASI
    $cekDouble = mysqli_query($koneksi, "SELECT id_slip FROM slip_gaji WHERE id_karyawan = '$id_karyawan' AND periode_bulan = '$bulan' AND periode_tahun = '$tahun'");
    if (mysqli_num_rows($cekDouble) > 0) throw new Exception("Slip Gaji periode ini sudah ada.");

    // 3. LOGIC FINALISASI (Tombol Simpan)
    $allow_finalize = true;
    $finalize_message = "";
    $today = date('Y-m-d');

    // Buat format Y-m-d untuk awal bulan yang dipilih dan bulan sekarang
    $pilihan_periode = strtotime("$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-01");
    $periode_sekarang = strtotime(date('Y-m-01'));
    
    if ($karyawan['status_karyawan'] == 'Aktif') {
        // Jika periode yang dipilih ADALAH bulan berjalan sekarang
        if ($pilihan_periode == $periode_sekarang) {
            if ($today < $periode_ini_end) {
                $allow_finalize = false;
                $finalize_message = "Periode belum berakhir. Slip gaji karyawan Aktif hanya bisa diproses tanggal $periode_ini_end.";
            }
        } 
        // Jika periode yang dipilih LEBIH BESAR dari bulan sekarang
        elseif ($pilihan_periode > $periode_sekarang) {
            $allow_finalize = false;
            $finalize_message = "Tidak bisa membuat slip gaji untuk bulan depan.";
        }
    }

    // 4. HITUNG SALDO TABUNGAN & PENARIKAN OTOMATIS
    // ... (Logic Saldo Awal/Masuk/Keluar) ...
    $qMasukLalu = mysqli_query($koneksi, "SELECT SUM(potongan_simpanan_wajib) as total FROM laporan_harian WHERE id_karyawan = '$id_karyawan' AND tanggal_laporan < '$periode_ini_start'");
    $masuk_lalu = (float)(mysqli_fetch_assoc($qMasukLalu)['total'] ?? 0);

    $qKeluarLalu = mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM penarikan_tabungan WHERE id_karyawan = '$id_karyawan' AND tanggal_penarikan < '$periode_ini_start'");
    $keluar_lalu = (float)(mysqli_fetch_assoc($qKeluarLalu)['total'] ?? 0);

    $saldo_awal = $masuk_lalu - $keluar_lalu;

    $qKeluarKini = mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM penarikan_tabungan WHERE id_karyawan = '$id_karyawan' AND MONTH(tanggal_penarikan) = '$bulan' AND YEAR(tanggal_penarikan) = '$tahun'");
    $penarikan_bulan_ini = (float)(mysqli_fetch_assoc($qKeluarKini)['total'] ?? 0);

    // 5. DATA LAPORAN HARIAN
    $qLaporan = mysqli_query($koneksi, "SELECT * FROM laporan_harian WHERE id_karyawan = '$id_karyawan' AND MONTH(tanggal_laporan) = '$bulan' AND YEAR(tanggal_laporan) = '$tahun'");
    $data_laporan = [];
    while ($row = mysqli_fetch_assoc($qLaporan)) { $data_laporan[$row['tanggal_laporan']] = $row; }

    // 6. LOOPING TANGGAL
    $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
    $list_harian = [];
    $total_hari_kerja = 0;
    $total_voucher_qty = 0;
    $total_potongan_wajib_bulan_ini = 0;
    $total_setoran_sukarela = 0;

    for ($d = 1; $d <= $jumlah_hari; $d++) {
        $tgl = "$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-" . str_pad($d, 2, '0', STR_PAD_LEFT);
        if ($tgl < $karyawan['tanggal_bergabung']) continue;

        // ----------------------------------------------------
        // REVISI 2: LOGIKA TANGGAL RESIGN (INCLUSIVE)
        // Jika tgl >= tgl resign, maka statusnya "Resign"
        // ----------------------------------------------------
        $is_resigned_date = (!empty($karyawan['tanggal_resign']) && $tgl >= $karyawan['tanggal_resign']);

        if ($is_resigned_date) {
            $list_harian[] = ['tanggal' => $tgl, 'jml_voucher' => 0, 'keterangan' => 'Resign', 'wajib' => 0, 'sukarela' => 0, 'is_manual' => false];
        } elseif (isset($data_laporan[$tgl])) {
            $row = $data_laporan[$tgl];
            if ($row['jml_voucher'] > 0 || $row['status_absen'] == 'Hadir') $total_hari_kerja++;
            
            $total_voucher_qty += (int)$row['jml_voucher'];
            $total_potongan_wajib_bulan_ini += (float)$row['potongan_simpanan_wajib'];
            $total_setoran_sukarela += (float)$row['setoran_simpanan_sukarela'];

            $label_ket = !empty($row['status_absen']) ? $row['status_absen'] : $row['keterangan'];
            if (empty($label_ket) && $row['jml_voucher'] > 0) $label_ket = 'Hadir';

            $list_harian[] = ['tanggal' => $tgl, 'jml_voucher' => (int)$row['jml_voucher'], 'keterangan' => $label_ket, 'wajib' => (float)$row['potongan_simpanan_wajib'], 'sukarela' => (float)$row['setoran_simpanan_sukarela'], 'is_manual' => false];
        } else {
            $list_harian[] = ['tanggal' => $tgl, 'jml_voucher' => 0, 'keterangan' => '', 'wajib' => 0, 'sukarela' => 0, 'is_manual' => true];
        }
    }

    $HARGA_VOUCHER = 150000;
    $gaji_kotor = $total_voucher_qty * $HARGA_VOUCHER;

    // 7. KASBON & POTONGAN LAIN
    $qKasbon = mysqli_query($koneksi, "SELECT * FROM kasbon WHERE id_karyawan = '$id_karyawan' AND MONTH(tanggal_kasbon) = '$bulan' AND YEAR(tanggal_kasbon) = '$tahun' AND (status_pelunasan = 'Belum' OR status_pelunasan = 'Belum Lunas')");
    $list_kasbon = [];
    $total_kasbon = 0;
    while ($r = mysqli_fetch_assoc($qKasbon)) {
        $list_kasbon[] = $r;
        $total_kasbon += (float)$r['nominal'];
    }

    $adm = (float)$karyawan['biaya_adm']; $salon = (float)$karyawan['biaya_salon'];
    $pot_adm = ($total_hari_kerja > 0 && $total_hari_kerja <= 7) ? ($adm/20)*$total_hari_kerja : ($total_hari_kerja==0 ? 0 : $adm);
    $pot_salon = ($total_hari_kerja > 0 && $total_hari_kerja <= 7) ? ($salon/20)*$total_hari_kerja : ($total_hari_kerja==0 ? 0 : $salon);

    $pot_charge = 0;
    $tgl_gabung = new DateTime($karyawan['tanggal_bergabung']);
    $awal_bulan = new DateTime("$tahun-$bulan-01");
    if ($tgl_gabung < $awal_bulan) { 
        if ($total_hari_kerja <= 19 && $total_hari_kerja > 0) $pot_charge = 400000;
    }

    // HITUNG PENCAIRAN RESIGN
    $pencairan_resign = 0;
    if ($karyawan['status_karyawan'] == 'Resign') {
        $pencairan_resign = $saldo_awal + $total_potongan_wajib_bulan_ini - $penarikan_bulan_ini;
        if($pencairan_resign < 0) $pencairan_resign = 0;
    }

    $saldo_akhir = ($karyawan['status_karyawan'] == 'Resign') ? 0 : ($saldo_awal + $total_potongan_wajib_bulan_ini - $penarikan_bulan_ini);
    $total_potongan = $pot_adm + $pot_salon + $pot_charge + $total_potongan_wajib_bulan_ini + $total_kasbon;
    $gaji_bersih = ($gaji_kotor - $total_potongan) + $total_setoran_sukarela + $pencairan_resign;

    echo json_encode([
        'status' => 'success',
        'data' => [
            'status_karyawan' => $karyawan['status_karyawan'],
            'allow_finalize' => $allow_finalize,
            'finalize_message' => $finalize_message,
            'statistik' => ['hari_kerja' => $total_hari_kerja, 'total_voucher_qty' => $total_voucher_qty],
            'keuangan' => [
                'gaji_kotor' => $gaji_kotor,
                'potongan_adm' => $pot_adm,
                'potongan_salon' => $pot_salon,
                'potongan_charge' => $pot_charge,
                'potongan_wajib' => $total_potongan_wajib_bulan_ini,
                'kembalian_sukarela' => $total_setoran_sukarela,
                'total_kasbon' => $total_kasbon,
                'total_potongan' => $total_potongan,
                'gaji_bersih' => $gaji_bersih,
                // INFO SALDO
                'info_saldo_awal' => $saldo_awal,
                'info_masuk_bulan_ini' => $total_potongan_wajib_bulan_ini,
                'info_keluar_bulan_ini' => $penarikan_bulan_ini,
                'pencairan_resign' => $pencairan_resign, // Consisten Key Name
                'info_saldo_akhir' => $saldo_akhir
            ],
            'list_harian' => $list_harian,
            'list_kasbon' => $list_kasbon
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>