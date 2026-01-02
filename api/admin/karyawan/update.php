<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// Fungsi Helper Upload File (Sama persis dengan create.php)
function uploadFile($fileKey, $id_karyawan) {
    // 1. Cek apakah file ada dan tidak error
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] != 0) {
        return NULL;
    }

    $targetDir = "../../../assets/uploads/karyawan/";
    
    // 2. Buat folder jika belum ada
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

    // 5. FORMAT NAMA: TIPE_ID.ext
    // Contoh: FOTO_EMP-001.jpg
    $prefix = strtoupper(str_replace('file_', '', $fileKey)); 
    $fileName = $prefix . "_" . $id_karyawan . "." . $fileExt;
    $targetFile = $targetDir . $fileName;

    // 6. Pindahkan File (Overwrite file lama)
    if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $targetFile)) {
        return $fileName; 
    }
    return NULL;
}

// --- PROSES UTAMA ---

// Ambil Data Teks (Wajib menggunakan $_POST karena FormData)
$id_karyawan   = $_POST['id_karyawan'];
$nik           = $_POST['nik'];
$nama_panggung = $_POST['nama_panggung'];
$jabatan       = $_POST['jabatan'];
$id_outlet     = $_POST['id_outlet']; // Tambahkan ini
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

// Validasi Dasar
if(empty($id_karyawan) || empty($nik)) {
    echo json_encode(['status' => 'error', 'message' => 'ID Karyawan atau NIK tidak boleh kosong']);
    exit;
}

// Proses Upload File (Hanya akan berisi nama file JIKA user mengupload file baru)
$foto    = uploadFile('file_foto', $id_karyawan);
$ktp     = uploadFile('file_ktp', $id_karyawan);
$kk      = uploadFile('file_kk', $id_karyawan);
$cv      = uploadFile('file_cv', $id_karyawan);
$lamaran = uploadFile('file_lamaran', $id_karyawan);

// Mulai Transaksi
mysqli_begin_transaction($koneksi);

try {
    // 1. Update Tabel Pribadi
    // Kita susun query update file secara dinamis.
    // Hanya update kolom file jika user mengupload file baru ($foto tidak null).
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
    
    if (!mysqli_query($koneksi, $sql_pribadi)) {
        throw new Exception("Gagal update data pribadi: " . mysqli_error($koneksi));
    }

    // 2. Update Tabel Karyawan
    $sql_karyawan = "UPDATE master_karyawan SET 
                    nama_panggung='$nama_panggung',
                    jabatan='$jabatan',
                    id_outlet=$outlet_sql,  
                    biaya_adm=$biaya_adm,
                    biaya_salon=$biaya_salon,
                    tanggal_bergabung='$tgl_gabung',
                    tanggal_resign=$tgl_resign,
                    status_karyawan='$status',
                    dirubah_kapan=NOW()
                    WHERE id_karyawan='$id_karyawan'";
    
    if (!mysqli_query($koneksi, $sql_karyawan)) {
        throw new Exception("Gagal update data karyawan: " . mysqli_error($koneksi));
    }

    mysqli_commit($koneksi);
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>