<?php
// session_start();
// require_once "../../config.php";

// $id=$_GET['id'];

// $result = mysqli_query($db,"DELETE FROM siswa WHERE id='$id'");
// $_SESSION['berhasil'] = "Data berhasil dihapus";
// header("Location: data_pegawai.php");
// exit();



session_start();
require_once "../../config.php";

$id = $_GET['id'];

// Ambil nama file foto sebelum menghapus data
$query = mysqli_query($db, "SELECT foto FROM siswa WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// Hapus data dari database hanya jika ada data yang ditemukan
if ($data) {
    $foto = $data['foto'];
    
    // Hapus file foto jika ada
    if (!empty($foto) && file_exists("../../assets/foto/" . $foto)) {
        unlink("../../assets/foto/" . $foto); // Menghapus file foto
    }

    // Hapus data siswa dari database
    mysqli_query($db, "DELETE FROM siswa WHERE id='$id'");

    $_SESSION['berhasil'] = "Data dan foto berhasil dihapus";
} else {
    $_SESSION['gagal'] = "Data tidak ditemukan";
}

header("Location: data_pegawai.php");
exit();
?>
