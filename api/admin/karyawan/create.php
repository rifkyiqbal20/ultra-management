<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// Fungsi Helper Upload File (Format: TIPE_IDKARYAWAN)
function uploadFile($fileKey, $id_karyawan) {
    // 1. Cek apakah file ada dan tidak error
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] != 0) {
        return NULL;
    }

    $targetDir = "../../../assets/uploads/karyawan/";
    
    // 2. Buat folder
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // 3. Ambil Ekstensi
    $fileExt = strtolower(pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION));
    
    // 4. Validasi Tipe
    $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
    if (!in_array($fileExt, $allowed)) {
        return NULL;
    }

    // 5. FORMAT NAMA BARU: TIPE_ID.ext
    // Contoh input: file_foto -> FOTO
    $prefix = strtoupper(str_replace('file_', '', $fileKey)); 
    
    // Hasil: FOTO_EMP-001.jpg
    $fileName = $prefix . "_" . $id_karyawan . "." . $fileExt;
    $targetFile = $targetDir . $fileName;

    // 6. Pindahkan File
    if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $targetFile)) {
        return $fileName; 
    }
    return NULL;
}

// --- PROSES UTAMA ---

// Data Teks
$id_karyawan   = $_POST['id_karyawan'];
$nik           = $_POST['nik'];
$nama_panggung = $_POST['nama_panggung'];
$jabatan       = $_POST['jabatan'];
$id_outlet     = $_POST['id_outlet']; // Tambahkan ini
// Logic: Jika kosong, set NULL. Jika ada, bungkus dengan kutip string SQL
$outlet_sql    = !empty($id_outlet) ? "'$id_outlet'" : "NULL";
$biaya_adm     = (int) $_POST['biaya_adm'];
$biaya_salon   = (int) $_POST['biaya_salon'];
$tgl_gabung    = $_POST['tanggal_bergabung'];
$status        = $_POST['status_karyawan'];
$tgl_resign    = !empty($_POST['tanggal_resign']) ? "'".$_POST['tanggal_resign']."'" : "NULL";

$nama_lengkap  = $_POST['nama_lengkap'];
$tempat_lahir  = $_POST['tempat_lahir'];
$tgl_lahir     = $_POST['tanggal_lahir'];
$alamat_ktp    = $_POST['alamat_ktp'];
$domisili      = $_POST['domisili'];

// Validasi ID sebelum upload
if(empty($id_karyawan)) {
    echo json_encode(['status' => 'error', 'message' => 'ID Karyawan kosong']);
    exit;
}

// Proses Upload (Sekarang parameternya cuma key dan ID)
$foto    = uploadFile('file_foto', $id_karyawan);
$ktp     = uploadFile('file_ktp', $id_karyawan);
$kk      = uploadFile('file_kk', $id_karyawan);
$cv      = uploadFile('file_cv', $id_karyawan);
$lamaran = uploadFile('file_lamaran', $id_karyawan);

// Mulai Transaksi
mysqli_begin_transaction($koneksi);

try {
    // A. Cek/Insert Data Pribadi
    $cek_nik = mysqli_query($koneksi, "SELECT nik FROM master_pribadi WHERE nik = '$nik'");
    
    if (mysqli_num_rows($cek_nik) > 0) {
        // Update data jika NIK sudah ada
        $updateFiles = "";
        if($foto) $updateFiles .= ", file_foto='$foto'";
        if($ktp)  $updateFiles .= ", file_ktp='$ktp'";
        if($kk)   $updateFiles .= ", file_kk='$kk'";
        if($cv)   $updateFiles .= ", file_cv='$cv'";
        if($lamaran) $updateFiles .= ", file_lamaran='$lamaran'";

        $sql_pribadi = "UPDATE master_pribadi SET 
                        nama_lengkap_ktp='$nama_lengkap', 
                        tempat_lahir='$tempat_lahir', 
                        tanggal_lahir='$tgl_lahir', 
                        alamat_ktp='$alamat_ktp', 
                        domisili='$domisili'
                        $updateFiles
                        WHERE nik='$nik'";
    } else {
        // Insert data baru
        $f_foto = $foto ? "'$foto'" : "NULL";
        $f_ktp  = $ktp ? "'$ktp'" : "NULL";
        $f_kk   = $kk ? "'$kk'" : "NULL";
        $f_cv   = $cv ? "'$cv'" : "NULL";
        $f_lam  = $lamaran ? "'$lamaran'" : "NULL";

        $sql_pribadi = "INSERT INTO master_pribadi 
            (nik, nama_lengkap_ktp, tempat_lahir, tanggal_lahir, alamat_ktp, domisili, file_foto, file_ktp, file_kk, file_cv, file_lamaran) 
            VALUES 
            ('$nik', '$nama_lengkap', '$tempat_lahir', '$tgl_lahir', '$alamat_ktp', '$domisili', $f_foto, $f_ktp, $f_kk, $f_cv, $f_lam)";
    }
    
    if (!mysqli_query($koneksi, $sql_pribadi)) {
        throw new Exception("Gagal simpan data pribadi: " . mysqli_error($koneksi));
    }

    // B. Insert Data Karyawan
    $sql_karyawan = "INSERT INTO master_karyawan 
        (id_karyawan, nik, nama_panggung, jabatan, id_outlet, biaya_adm, biaya_salon, tanggal_bergabung, tanggal_resign, status_karyawan, dibuat_kapan, dirubah_kapan)
        VALUES 
        ('$id_karyawan', '$nik', '$nama_panggung', '$jabatan', $outlet_sql, $biaya_adm, $biaya_salon, '$tgl_gabung', $tgl_resign, '$status', NOW(), NOW())";
    
    if (!mysqli_query($koneksi, $sql_karyawan)) {
        throw new Exception("Gagal simpan data karyawan: " . mysqli_error($koneksi));
    }

    mysqli_commit($koneksi);
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>