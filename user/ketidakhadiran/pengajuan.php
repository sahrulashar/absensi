<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$judul = 'Pengajuan Ketidakhadiran';
require_once '../layout/header.php';
require_once '../../config.php';

$id = $_SESSION['id'];
$result = mysqli_query($db, "SELECT * FROM ketidakhadiran WHERE id_siswa = '$id' ORDER BY  id DESC");

$no = 1;
?>

<div class="page-body">
    <div class="container-xl">
        <div class="card col-md-6">
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">

                    <input type="hidden" value="<?= $_SESSION['id'] ?>" name="id_siswa">

                    <div class="mb-3">
                        <label for="" class="form-label">Keterangan</label>
                        <select name="keterangan" id="" class="form-control" required>
                            <option value="">-- Pilih Keterangan--</option>
                            <option value="cuti">Cuti</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Desksripsi</label>
                        <textarea name="deskripsi" class="form-control" cols="30" rows="5"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal">
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Surat Keterangan</label>
                        <input type="file" class="form-control" name="file">
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary">Ajukan</button>
                </form>
            </div>
        </div>
    </div>
</div>