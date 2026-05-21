<?php
ob_start();
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
    exit();
} elseif ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
    exit();
}

$judul = 'Absen Masuk';
require_once '../layout/header.php';
require_once '../../config.php';

if (isset($_POST['tombol_masuk'])) {
    $latitude_pegawai = $_POST['latitude_pegawai'];
    $longitude_pegawai = $_POST['longitude_pegawai'];
    $latitude_lokasi = $_POST['latitude_lokasi'];
    $longitude_lokasi = $_POST['longitude_lokasi'];
    $radius_lokasi = $_POST['radius_lokasi']; // dalam meter
    $zona_waktu = $_POST['zona_waktu'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $jam_masuk = $_POST['jam_masuk'];
}

// Validasi input lokasi
if (empty($latitude_pegawai) || empty($longitude_pegawai)) {
    $_SESSION['gagal'] = "Lokasi Anda Belum Terdeteksi... Silahkan Aktifkan Lokasi";
    header("Location: ../home/index.php");
    exit();
}

if (empty($latitude_lokasi) || empty($longitude_lokasi)) {
    $_SESSION['gagal'] = "Titik Koordinat Lokasi Belum Diatur";
    header("Location: ../home/index.php");
    exit();
}

// Menghitung jarak menggunakan rumus Haversine
$earth_radius = 6371000; // meter

$lat1 = deg2rad($latitude_pegawai);
$lon1 = deg2rad($longitude_pegawai);
$lat2 = deg2rad($latitude_lokasi);
$lon2 = deg2rad($longitude_lokasi);

$diffLat = $lat2 - $lat1;
$diffLon = $lon2 - $lon1;

$a = sin($diffLat / 2) * sin($diffLat / 2) +
     cos($lat1) * cos($lat2) * sin($diffLon / 2) * sin($diffLon / 2);
$c = 2 * atan2(sqrt($a), sqrt(1 - $a));
$jarak_meter = $earth_radius * $c;

// Jika diluar radius
if ($jarak_meter > $radius_lokasi) {
    $_SESSION['gagal'] = "Anda Berada di Luar Area Absensi";
    header("Location: ../home/index.php");
    exit();
}
?>

<!-- HTML & Map -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"
    integrity="sha512-dQIiHSl2hr3NWKKLycPndtpbh5iaHLo6MwrXm7F0FM5e+kL2U16oE9uIwPHUl6fQBeCthiEuV/rzP3MiAB8Vfw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<style>
    #map {
        height: 300px;
    }
</style>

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
                        <input type="hidden" id="tanggal_masuk" value="<?= $tanggal_masuk ?>">
                        <input type="hidden" id="jam_masuk" value="<?= $jam_masuk ?>">
                        <input type="hidden" class="form-control" id="id" value="<?= $_SESSION['id'] ?>">
                        <div id="my_camera"></div>
                        <div><?= date('d F Y', strtotime($tanggal_masuk)) . ' - ' . $jam_masuk ?></div>
                        <button id="ambil-foto" class="btn btn-primary mt-2">Masuk</button>
                        <div id="my_result" class="mt-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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
        let tanggal_masuk = document.getElementById('tanggal_masuk').value;
        let jam_masuk = document.getElementById('jam_masuk').value;

        Webcam.snap(function (data_uri) {
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function () {
                document.getElementById('my_result').innerHTML = '<img src="' + data_uri + '"/>';
                if (xhttp.readyState == 4 && xhttp.status == 200) {
                    window.location.href = '../home/index.php';
                }
            };
            xhttp.open("POST", "absensi_masuk_aksi.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhttp.send(
                'photo=' + encodeURIComponent(data_uri) +
                '&id=' + id +
                '&tanggal_masuk=' + tanggal_masuk +
                '&jam_masuk=' + jam_masuk
            );
        });
    });

    // Leaflet JS Map
    let latitude_lok = <?= $latitude_lokasi ?>;
    let longitude_lok = <?= $longitude_lokasi ?>;

    let latitude_peg = <?= $latitude_pegawai ?>;
    let longitude_peg = <?= $longitude_pegawai ?>;
    let radius = <?= $radius_lokasi ?>;

    let map = L.map('map').setView([latitude_lok, longitude_lok], 17);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Titik Lokasi Resmi
    L.marker([latitude_lok, longitude_lok]).addTo(map).bindPopup("Titik Lokasi Absensi").openPopup();

    // Radius Lokasi
    L.circle([latitude_lok, longitude_lok], {
        color: 'blue',
        fillColor: '#blue',
        fillOpacity: 0.2,
        radius: radius
    }).addTo(map);

    // Lokasi Pegawai
    L.circle([latitude_peg, longitude_peg], {
        color: 'red',
        fillColor: '#f03',
        fillOpacity: 0.4,
        radius: 10
    }).addTo(map).bindPopup("Lokasi Anda Sekarang");
</script>

<?php require_once '../layout/footer.php'; ?>
