<?php
session_start();
ob_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Edit Data Lokasi";
require_once '../layout/header.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_lokasi = htmlspecialchars($_POST['nama_lokasi']);
    $alamat_lokasi = htmlspecialchars($_POST['alamat_lokasi']);
    $tipe_lokasi = htmlspecialchars($_POST['tipe_lokasi']);
    $latitude = htmlspecialchars($_POST['latitude']);
    $longitude = htmlspecialchars($_POST['longitude']);
    $radius = htmlspecialchars($_POST['radius']);
    $zona_waktu = htmlspecialchars($_POST['zona_waktu']);
    $jam_masuk = htmlspecialchars($_POST['jam_masuk']);
    $jam_pulang = htmlspecialchars($_POST['jam_pulang']);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($nama_lokasi)) {
            $error = "Nama Lokasi Tidak Boleh Kosong";
        }
        if (!empty($error)) {
            $_SESSION['validasi'] = $error;
        } else {
            $result = mysqli_query($db, "UPDATE lokasi_absen SET nama_lokasi='$nama_lokasi',
            alamat_lokasi='$alamat_lokasi',
            tipe_lokasi='$tipe_lokasi',
            latitude='$latitude',
            longitude='$longitude',
            radius='$radius',
            zona_waktu='$zona_waktu',
            jam_masuk='$jam_masuk',
            jam_pulang='$jam_pulang'
             WHERE id=$id");
            $_SESSION['berhasil'] = "Lokasi berhasil diUpdate";
            header("Location: lokasi_absen.php");
            exit();
        }
    }


}

// $id= $_GET['id'];
$id = isset($_GET['id']) ? $_GET['id'] : $_POST['id'];
$result = mysqli_query($db,"SELECT * FROM lokasi_absen WHERE id='$id'");

while ($lokasi = mysqli_fetch_array($result)) {
    $nama_lokasi=$lokasi['nama_lokasi'];
    $alamat_lokasi=$lokasi['alamat_lokasi'];
    $tipe_lokasi=$lokasi['tipe_lokasi'];
    $latitude=$lokasi['latitude'];
    $longitude=$lokasi['longitude'];
    $radius=$lokasi['radius'];
    $zona_waktu=$lokasi['zona_waktu'];
    $jam_masuk=$lokasi['jam_masuk'];
    $jam_pulang=$lokasi['jam_pulang'];
}


?>


<!-- Page body -->
<div class="page-body">
    <div class="container-xl">

        <div class="card col-md-6">

            <div class="card-body">
                <form action="<?= $url ?>/admin/data_lokasi/edit.php" method="POST">
                    <div class="mb-3">
                        <label for="">Nama Lokasi</label>
                        <input type="text" name="nama_lokasi" value="<?= $nama_lokasi ?>"  class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="">Alamat Lokasi</label>
                        <input type="text" name="alamat_lokasi" value="<?= $alamat_lokasi ?>" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="">Tipe Lokasi</label>
                        <select name="tipe_lokasi" class="form-control">
                            <option value="">-- Pilih Tipe Lokasi --</option>
                            <option <?php if($tipe_lokasi == 'Sekolah'){
                                echo 'selected';
                            } ?> value="Sekolah">Sekolah</option>
                            <option <?php if($tipe_lokasi == 'Kantor'){
                                echo 'selected';
                            } ?> value="Kantor">Kantor</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Latitude</label>
                        <input type="text" class="form-control" name="latitude" value="<?= $latitude ?>">
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Longitude</label>
                        <input type="text" class="form-control" name="longitude" value="<?= $longitude ?>">
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Radius</label>
                        <input type="number" class="form-control" name="radius" value="<?= $radius ?>">
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Zona Waktu</label>
                        <select name="zona_waktu" id="" class="form-control" >
                            <option value="">-- Pilih Zona Waktu --</option>
                            <option <?php if($zona_waktu == 'WIB') echo 'selected' ?> value="WIB">WIB</option>
                            <option <?php if($zona_waktu == 'WITA') echo 'selected' ?> value="WITA">WITA</option>
                            <option <?php if($zona_waktu == 'WIT') echo 'selected' ?> value="WIT">WIT</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Jam Masuk</label>
                        <input type="time" class="form-control" name="jam_masuk" value="<?= $jam_masuk ?>">
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Jam Pulang</label>
                        <input type="time" class="form-control" name="jam_pulang" value="<?= $jam_pulang ?>">
                    </div>

                    <input type="hidden" value="<?= $id ?>" name="id">
                    <button class="btn btn-primary" type="update" name="update"> Update</button>
                </form>
            </div>
        </div>


    </div>
</div>
<?php
require_once '../layout/footer.php';
?>