<?php
ob_start();
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
    exit();
} else if ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
    exit();
}

$judul = 'Absen Sebelum Istirahat';
require_once '../layout/header.php';
require_once '../../config.php';

// Jika form tidak diposting, redirect
if (!isset($_POST['tombol_sebelum_istirahat'])) {
    $_SESSION['gagal'] = "Silahkan akses dari tombol absensi.";
    header("Location: ../home/index.php");
    exit();
}

$latitude_pegawai = $_POST['latitude_pegawai'];
$longitude_pegawai = $_POST['longitude_pegawai'];
$latitude_lokasi = $_POST['latitude_lokasi'];
$longitude_lokasi = $_POST['longitude_lokasi'];
$radius_lokasi = $_POST['radius_lokasi'];
$zona_waktu = $_POST['zona_waktu'];
$jam_sebelum_istirahat = $_POST['jam_sebelum_istirahat'];
$id = $_POST['id'];

// Validasi lokasi
if (empty($latitude_pegawai) || empty($longitude_pegawai)) {
    $_SESSION['gagal'] = "Lokasi Anda belum terdeteksi. Silakan aktifkan lokasi.";
    header("Location: ../home/index.php");
    exit();
}
if (empty($latitude_lokasi) || empty($longitude_lokasi)) {
    $_SESSION['gagal'] = "Titik koordinat belum diatur.";
    header("Location: ../home/index.php");
    exit();
}

// Rumus Haversine (akurasi lebih baik)
$earth_radius = 6371000; // meter
$dLat = deg2rad($latitude_lokasi - $latitude_pegawai);
$dLon = deg2rad($longitude_lokasi - $longitude_pegawai);

$a = sin($dLat / 2) * sin($dLat / 2) +
    cos(deg2rad($latitude_pegawai)) * cos(deg2rad($latitude_lokasi)) *
    sin($dLon / 2) * sin($dLon / 2);
$c = 2 * atan2(sqrt($a), sqrt(1 - $a));
$jarak_meter = $earth_radius * $c;

if ($jarak_meter > $radius_lokasi) {
    $_SESSION['gagal'] = "Anda berada di luar radius absensi!";
    header("Location: ../home/index.php");
    exit();
}
?>

<!-- WebcamJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<style>
    #map { height: 300px; }
</style>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-md-6">
                <div class="card"><div class="card-body">
                    <div id="map"></div>
                </div></div>
            </div>

            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body" style="margin: auto;">
                        <input type="hidden" id="jam_sebelum_istirahat" value="<?= $jam_sebelum_istirahat ?>">
                        <input type="hidden" id="id" value="<?= $id ?>">
                        <div id="my_camera"></div>
                        <div><?= date('H:i:s', strtotime($jam_sebelum_istirahat)) ?></div>
                        <button id="ambil-foto" class="btn btn-warning mt-2">Absen Istirahat</button>
                        <div id="my_result" class="mt-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Webcam setup
    Webcam.set({
        width: 320,
        height: 240,
        image_format: 'jpeg',
        jpeg_quality: 90
    });
    Webcam.attach('#my_camera');

    document.getElementById('ambil-foto').addEventListener('click', function () {
        let id = document.getElementById('id').value;
        let jam = document.getElementById('jam_sebelum_istirahat').value;

        Webcam.snap(function (data_uri) {
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function () {
                document.getElementById('my_result').innerHTML = '<img src="' + data_uri + '"/>';
                if (xhttp.readyState == 4 && xhttp.status == 200) {
                    window.location.href = '../home/index.php';
                }
            };
            xhttp.open("POST", "absensi_sebelum_istirahat_aksi.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhttp.send(
                'photo=' + encodeURIComponent(data_uri) +
                '&id=' + id +
                '&jam_sebelum_istirahat=' + jam +
                '&latitude_pegawai=<?= $latitude_pegawai ?>' +
                '&longitude_pegawai=<?= $longitude_pegawai ?>'
            );
        });
    });

    // Map Setup
    let map = L.map('map').setView([<?= $latitude_lokasi ?>, <?= $longitude_lokasi ?>], 18);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    L.marker([<?= $latitude_lokasi ?>, <?= $longitude_lokasi ?>]).addTo(map).bindPopup("Titik Absensi").openPopup();
    L.circle([<?= $latitude_lokasi ?>, <?= $longitude_lokasi ?>], {
        color: 'green',
        fillColor: '#0f3',
        fillOpacity: 0.2,
        radius: <?= $radius_lokasi ?>
    }).addTo(map);

    L.marker([<?= $latitude_pegawai ?>, <?= $longitude_pegawai ?>]).addTo(map).bindPopup("Lokasi Anda Sekarang");
</script>

<?php require_once '../layout/footer.php'; ?>
