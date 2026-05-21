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
$tanggal_keluar = $_POST['tanggal_keluar'];
$jam_keluar = $_POST['jam_keluar'];

// Proses foto base64
$foto = $file_foto;
$foto = str_replace('data:image/jpeg;base64,', '', $foto);
$foto = str_replace(' ', '+', $foto);
$data = base64_decode($foto);

// Bikin nama file unik: keluar_IDABSENSI_HIS.png
$waktu = date('Y-m-d_H-i-s');
$nama_file = 'foto/' . 'keluar_' . $id_absensi . '_' . $waktu . '.png';
$file = 'keluar_' . $id_absensi . '_' . $waktu . '.png';

// Simpan file ke folder
file_put_contents($nama_file, $data);

// Update data absensi (pulang)
$result = mysqli_query($db, "UPDATE absensi 
    SET tanggal_keluar = '$tanggal_keluar',
        jam_keluar = '$jam_keluar',
        foto_keluar = '$file'
    WHERE id = '$id_absensi'");

// Feedback
if ($result) {
    $_SESSION['berhasil'] = "Absen Pulang Berhasil";
} else {
    $_SESSION["gagal"] = "Absen Pulang Gagal";
}
?>
