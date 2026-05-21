<?php
ob_start();
session_start();

// Cek session login & role
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
    exit; // Penting untuk menghentikan script
} else if ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
    exit;
}

require_once '../layout/header.php';
require_once '../../config.php';

// Ambil data dari POST
$file_foto = $_POST['photo'];
$id_siswa = $_POST['id'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$jam_masuk = $_POST['jam_masuk'];

// Proses foto base64
$foto = $file_foto;
$foto = str_replace('data:image/jpeg;base64,', '', $foto);
$foto = str_replace(' ', '+', $foto); // fix typo kamu, sebelumnya kosong
$data = base64_decode($foto);

// Bikin nama file unik: masuk_ID_HIS.png
$waktu = date('Y-m-d_H-i-s');
$nama_file = 'foto/' . 'masuk_' . $id_siswa . '_' . $waktu . '.png';
$file = 'masuk_' . $id_siswa . '_' . $waktu . '.png';

// Simpan file ke folder
file_put_contents($nama_file, $data);

// Simpan data ke database
$result = mysqli_query($db, "INSERT INTO absensi (id_siswa, tanggal_masuk, jam_masuk, foto_masuk) 
VALUES ('$id_siswa', '$tanggal_masuk', '$jam_masuk', '$file')");

// Feedback
if ($result) {
    $_SESSION['berhasil'] = "Absen Masuk Berhasil";
} else {
    $_SESSION["gagal"] = "Absen Masuk Gagal";
}
?>
