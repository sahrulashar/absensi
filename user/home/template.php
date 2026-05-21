<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
require_once '../layout/header.php';
require_once '../../config.php';
$judul = 'Home - Absensi';
$lokasi_absen = $_SESSION['lokasi_absen'];
$result = mysqli_query($db, "SELECT * FROM lokasi_absen WHERE nama_lokasi='$lokasi_absen'");

while ($lokasi = mysqli_fetch_array($result)) {
    $latitude_lokasi = $lokasi['latitude'];
    $longitude_lokasi = $lokasi['longitude'];
    $radius_lokasi = $lokasi['radius'];
    $zona_waktu = $lokasi['zona_waktu'];
    $jam_pulang = $lokasi['jam_pulang'];

}

if ($zona_waktu == 'WITA') {
    date_default_timezone_set('Asia/Makassar');
} else if ($zona_waktu == 'WIB') {
    date_default_timezone_set('Asia/Jakarta');
} else if ($zona_waktu == 'WIT') {
    date_default_timezone_set('Asia/Jayapura');
}

?>

<style>
    .parent-tanggal {
        display: grid;
        grid-template-columns: auto auto auto;
        font-size: 20px;
        font-weight: bold;
        text-align: center;
        justify-content: center;
    }

    .parent-jam {
        display: grid;
        grid-template-columns: auto auto auto auto auto;
        font-size: 30px;
        font-weight: bold;
        text-align: center;
        justify-content: center;
    }
</style>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-header bg-primary fw-bolder fs-2 d-flex justify-content-center"> Absensi Masuk
                    </div>

                    <div class="card-body">
                        <?php
                        $id_siswa = $_SESSION['id'];
                        $tanggal_hari_ini = date('Y-m-d');

                        // Ambil data absensi masuk dari database
                        $cek_absensi_masuk = mysqli_query($db, "SELECT * FROM absensi WHERE id_siswa = '$id_siswa' AND tanggal_masuk = '$tanggal_hari_ini'");
                        ?>

                        <?php if ($cek_absensi_masuk && mysqli_num_rows($cek_absensi_masuk) === 0) { ?>
                            <!-- BELUM ABSEN MASUK -->
                            <div class="parent-tanggal">
                                <div id="tanggal_masuk"></div>
                                <div class="ms-2" id="bulan_masuk"></div>
                                <div class="ms-2" id="tahun_masuk"></div>
                            </div>

                            <div class="parent-jam">
                                <div id="jam_masuk"></div>
                                <div>:</div>
                                <div id="menit_masuk"></div>
                                <div>:</div>
                                <div id="detik_masuk"></div>
                            </div>

                            <form method="post" action="<?= $url . '/user/absensi/absensi_masuk.php' ?>">
                                <input type="hidden" name="latitude_pegawai" id="latitude_pegawai">
                                <input type="hidden" name="longitude_pegawai" id="longitude_pegawai">
                                <input type="hidden" value="<?= $latitude_lokasi ?>" name="latitude_lokasi">
                                <input type="hidden" value="<?= $longitude_lokasi ?>" name="longitude_lokasi">
                                <input type="hidden" value="<?= $radius_lokasi ?>" name="radius_lokasi">
                                <input type="hidden" value="<?= $zona_waktu ?>" name="zona_waktu">
                                <input type="hidden" value="<?= date('Y-m-d') ?>" name="tanggal_masuk">
                                <input type="hidden" value="<?= date('H:i:s') ?>" name="jam_masuk">

                                <button type="submit" name="tombol_masuk" class="btn btn-primary mt-3"> Masuk</button>
                            </form>

                        <?php } else { ?>
                            <!-- SUDAH ABSEN MASUK -->
                            <?php
                            // Ambil data baris pertama dari hasil query
                            $data_absen = mysqli_fetch_assoc($cek_absensi_masuk);

                            // Ambil jam_masuk dari database
                            $jam_masuk_db = $data_absen['jam_masuk'];
                            ?>

                            <h3>
                                <marquee behavior="" direction=""> <i class="fa-regular fa-circle-check fa-1x "></i> ANDA
                                    SUDAH ABSEN MASUK PADA JAM <?= $jam_masuk_db ?>
                                </marquee>
                                </>
                                <h1><?= $jam_masuk_db ?></h>

                                <?php } ?>


                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center h-100">
                    <div class="card-header bg-danger fw-bolder fs-2 d-flex justify-content-center">Absensi Pulang
                    </div>
                    <div class="card-body">
                        <?php $ambil_data_absensi = mysqli_query($db, "SELECT * FROM absensi WHERE id_siswa = '$id_siswa' AND tanggal_masuk = '$tanggal_hari_ini'");
                        ?>

                        <?php $waktu_sekarang = date('H:i:s');

                        if (strtotime($waktu_sekarang) <= strtotime($jam_pulang)) { ?>
                            <i class="fa-regular fa-circle-xmark fa-4x text-danger "></i>
                            <h4>BELUM WAKTU NYA PULANG !!</h4>

                        <?php } elseif (strtotime($waktu_sekarang) >= strtotime($jam_pulang) && mysqli_num_rows($ambil_data_absensi) === 0) { ?>
                            <i class="fa-regular fa-circle-xmark fa-4x text-danger "></i>
                            <h4 class="my-3"> SILAHKAN MELAKUKAN ABSEN MASUK <br> TERLEBIH DULU !!</h4>


                        <?php } else { ?>
                            <?php while ($cek_absensi_keluar = mysqli_fetch_array($ambil_data_absensi)) { ?>

                                <?php if (($cek_absensi_keluar['tanggal_masuk']) && $cek_absensi_keluar['tanggal_keluar'] === '0000-00-00') { ?>

                                    <div class="parent-tanggal">
                                        <div id="tanggal_keluar"></div>
                                        <div class="ms-2" id="bulan_keluar"></div>
                                        <div class="ms-2" id="tahun_keluar"></div>
                                    </div>

                                    <div class="parent-jam">
                                        <div id="jam_keluar"></div>
                                        <div>:</div>
                                        <div id="menit_keluar"></div>
                                        <div>:</div>
                                        <div id="detik_keluar"></div>
                                    </div>

                                    <form method="post" action="<?= $url . '/user/absensi/absensi_keluar.php' ?>">
                                    <input type="hidden" name="id" value="<?= $cek_absensi_keluar['id'] ?>">
                                        <input type="hidden" name="latitude_pegawai" id="latitude_pegawai">
                                        <input type="hidden" name="longitude_pegawai" id="longitude_pegawai">
                                        <input type="hidden" value="<?= $latitude_lokasi ?>" name="latitude_lokasi">
                                        <input type="hidden" value="<?= $longitude_lokasi ?>" name="longitude_lokasi">
                                        <input type="hidden" value="<?= $radius_lokasi ?>" name="radius_lokasi">
                                        <input type="hidden" value="<?= $zona_waktu ?>" name="zona_waktu">
                                        <input type="hidden" value="<?= date('Y-m-d') ?>" name="tanggal_keluar">
                                        <input type="hidden" value="<?= date('H:i:s') ?>" name="jam_keluar">
                                        <button type="submit" name="tombol_keluar" class="btn btn-danger mt-3">Keluar</button>
                                    </form>
                                <?php } else { ?>
                                     <!-- SUDAH ABSEN MASUK -->
                            <?php
                           

                            // Ambil jam_masuk dari database
                            $jam_keluar_db = $cek_absensi_keluar['jam_keluar'];

                            ?>

                            <h3>
                                <marquee behavior="" direction=""> <i class="fa-regular fa-circle-check fa-1x "></i> ANDA
                                    SUDAH ABSEN MASUK PADA JAM <?= $jam_keluar_db ?>
                                </marquee>
                                </>
                                <h1><?= $jam_keluar_db ?></h>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>
</div>
<script>
    window.setTimeout("waktuMasuk()", 1000);
    namaBulan = ["Januari", "Februari", "Maret", "April", "MEi", "Juni", "Juli", "Agustus", "September", "November", "Desember",];
    function waktuMasuk() {
        const waktu = new Date();
        setTimeout("waktuMasuk()", 1000);
        document.getElementById("tanggal_masuk").innerHTML = waktu.getDate();
        document.getElementById("bulan_masuk").innerHTML = namaBulan[waktu.getMonth()];
        document.getElementById("tahun_masuk").innerHTML = waktu.getFullYear();
        document.getElementById("jam_masuk").innerHTML = waktu.getHours();
        document.getElementById("menit_masuk").innerHTML = waktu.getMinutes();
        document.getElementById("detik_masuk").innerHTML = waktu.getSeconds();
    }

    window.setTimeout("waktuKeluar()", 1000);
    namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "November", "Desember",];
    function waktuKeluar() {
        const waktu_keluar = new Date();
        setTimeout("waktuKeluar()", 1000);
        document.getElementById("tanggal_keluar").innerHTML = waktu_keluar.getDate();
        document.getElementById("bulan_keluar").innerHTML = namaBulan[waktu_keluar.getMonth()];
        document.getElementById("tahun_keluar").innerHTML = waktu_keluar.getFullYear();
        document.getElementById("jam_keluar").innerHTML = waktu_keluar.getHours();
        document.getElementById("menit_keluar").innerHTML = waktu_keluar.getMinutes();
        document.getElementById("detik_keluar").innerHTML = waktu_keluar.getSeconds();
    }


</script>

<script>
    getLocation();
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
        } else {
            alert(" Browser Anda Tidak Mendukung")
        }
    }

    function showPosition(position) {
        $('#latitude_pegawai').val(position.coords.latitude);
        $('#longitude_pegawai').val(position.coords.longitude);
    }
</script>

<?php
require_once '../layout/footer.php';
?>