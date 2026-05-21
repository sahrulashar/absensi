<?php
ob_start();
session_start();

// Cek session login & role
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
    exit;
} else if ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
    exit;
}

require_once '../layout/header.php';
require_once '../../config.php';

// Ambil data dari POST
$file_foto = $_POST['photo'];
$id_absensi = $_POST['id']; // ID dari record absensi yang mau diupdate
$jam_sebelum_istirahat = $_POST['jam_sebelum_istirahat'];

// Proses foto base64
$foto = $file_foto;
$foto = str_replace('data:image/jpeg;base64,', '', $foto);
$foto = str_replace(' ', '+', $foto);
$data = base64_decode($foto);

// Bikin nama file unik: sebelum_istirahat_IDABSENSI_TIMESTAMP.png
$waktu = date('Y-m-d_H-i-s');
$nama_file = 'foto/' . 'istirahat' . $id_absensi . '_' . $waktu . '.png';
$file = 'sebelum_istirahat_' . $id_absensi . '_' . $waktu . '.png';

// Simpan file ke folder
file_put_contents($nama_file, $data);

// Update data absensi (sebelum istirahat)
$result = mysqli_query($db, "UPDATE absensi 
    SET jam_sebelum_istirahat = '$jam_sebelum_istirahat',
        foto_sebelum_istirahat = '$file'
    WHERE id = '$id_absensi'");

// Feedback
if ($result) {
    $_SESSION['berhasil'] = "Absen Sebelum Istirahat Berhasil";
} else {
    $_SESSION["gagal"] = "Absen Sebelum Istirahat Gagal";
}

// header("Location: ../home/index.php");
// exit;
?>