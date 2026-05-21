<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"
    integrity="sha512-dQIiHSl2hr3NWKKLycPndtpbh5iaHLo6MwrXm7F0FM5e+kL2U16oE9uIwPHUl6fQBeCthiEuV/rzP3MiAB8Vfw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- link Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<style>
    #map {
        height: 300px;
    }
</style>

<?php
ob_start();
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$judul = 'Absen Setelah Istirahat';
require_once '../layout/header.php';
require_once '../../config.php';

if (isset($_POST['tombol_setelah_istirahat'])) {
    $latitude_pegawai = $_POST['latitude_pegawai'];
    $longitude_pegawai = $_POST['longitude_pegawai'];
    $latitude_lokasi = $_POST['latitude_lokasi'];
    $longitude_lokasi = $_POST['longitude_lokasi'];
    $radius_lokasi = $_POST['radius_lokasi'];
    $zona_waktu = $_POST['zona_waktu'];
    $jam_setelah_istirahat = $_POST['jam_setelah_istirahat'];
    $id = $_POST['id'];
}

if(empty($latitude_pegawai) || empty($longitude_pegawai)){
    $_SESSION['gagal'] = "Lokasi Anda Belum Terdeteksi... Silahkan Aktifkan Lokasi";
    header("Location: ../home/index.php");
    exit(); 
}
if(empty($latitude_lokasi) || empty($longitude_lokasi)){
    $_SESSION['gagal'] = "Titik Kordinat Nya Belum Di Atur ... !!";
    header("Location: ../home/index.php");
    exit(); 
}

$perbedaan_kordinat = $longitude_lokasi - $longitude_lokasi;
$jarak = sin(deg2rad($latitude_pegawai)) * sin(deg2rad($latitude_lokasi)) * cos(deg2rad($latitude_pegawai)) * cos(deg2rad($latitude_lokasi)) * cos(deg2rad($perbedaan_kordinat));
$jarak = acos($jarak);
$jarak = rad2deg($jarak);
$mil = $jarak * 60 * 1.1515;
$jarak_km = $jarak * 1.609344;
$jarak_meter = $jarak_km * 1000;
?>

<?php
if ($jarak_meter > $radius_lokasi) { ?>
    <?= $_SESSION['gagal'] = "Anda Berada Diluar Batas Absensi";
    header("Location: ../home/index.php");
    exit(); ?>
<?php } else { ?>

    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div id="map"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card text-center">
                        <div class="card-body" style="margin: auto;">
                            <input type="hidden" id="jam_setelah_istirahat" value="<?= $jam_setelah_istirahat ?>">
                            <input type="hidden" id="id" value="<?= $id ?>">
                            <div id="my_camera"></div>
                            <div><?= date('H:i:s', strtotime($jam_setelah_istirahat)) ?></div>
                            <button id="ambil-foto" class="btn btn-warning mt-2">Absen Istirahat</button>
                            <div id="my_result" class="mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script language="JavaScript">
        Webcam.set({
            width: 320,
            height: 240,
            dest_width: 320,
            dest_height: 240,
            image_format: 'jpeg',
            jpeg_quality: 90,
            force_flash: false
        });
        Webcam.attach('#my_camera');

        document.getElementById('ambil-foto').addEventListener('click', function () {
            let id = document.getElementById('id').value;
            let jam_setelah_istirahat = document.getElementById('jam_setelah_istirahat').value;

            Webcam.snap(function (data_uri) {
                var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function () {
                    document.getElementById('my_result').innerHTML = '<img src="' + data_uri + '"/>';
                    if (xhttp.readyState == 4 && xhttp.status == 200) {
                        window.location.href = '../home/index.php';
                    }
                };
                xhttp.open("POST", "absensi_setelah_istirahat_aksi.php", true);
                xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhttp.send(
                    'photo=' + encodeURIComponent(data_uri) +
                    '&id=' + id +
                    '&jam_setelah_istirahat=' + jam_setelah_istirahat +
                    '&latitude_pegawai=' + <?= $latitude_pegawai ?> +
                    '&longitude_pegawai=' + <?= $longitude_pegawai ?>
                );
            });
        });

        // leaflet Js
        let latitude_lok = <?= $latitude_lokasi ?>;
        let longitude_lok = <?= $longitude_lokasi ?>;

        let latitude_peg = <?= $latitude_pegawai ?>;
        let longitude_peg = <?= $longitude_pegawai ?>;

        let map = L.map('map').setView([latitude_lok, longitude_lok], 13);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        var marker = L.marker([latitude_lok, longitude_lok]).addTo(map);
        var circle = L.circle([latitude_peg, longitude_peg], {
            color: 'red',
            fillColor: '#f03',
            fillOpacity: 0.5,
            radius: 500
        }).addTo(map).bindPopup("Lokasi Anda Sekarang").openPopup();
    </script>

<?php } ?>

<?php
require_once '../layout/footer.php';
?>