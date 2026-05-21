<?php
session_start();
global $judul;

if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$judul = 'Home - Absensi';
require_once '../layout/header.php';
require_once '../../config.php';
$lokasi_absen = $_SESSION['lokasi_absen'];
$result = mysqli_query($db, "SELECT * FROM lokasi_absen WHERE nama_lokasi='$lokasi_absen'");

while ($lokasi = mysqli_fetch_array($result)) {
    $latitude_lokasi = $lokasi['latitude'];
    $longitude_lokasi = $lokasi['longitude'];
    $radius_lokasi = $lokasi['radius'];
    $zona_waktu = $lokasi['zona_waktu'];
    $jam_pulang = $lokasi['jam_pulang'];
    $jam_istirahat = $lokasi['jam_istirahat'];
    $jam_masuk_istirahat = $lokasi['jam_masuk_istirahat'];
}

if ($zona_waktu == 'WITA') {
    date_default_timezone_set('Asia/Makassar');
} else if ($zona_waktu == 'WIB') {
    date_default_timezone_set('Asia/Jakarta');
} else if ($zona_waktu == 'WIT') {
    date_default_timezone_set('Asia/Jayapura');
}

// Ambil data absensi hari ini
$id_siswa = $_SESSION['id'];
$tanggal_hari_ini = date('Y-m-d');
$waktu_sekarang = date('H:i:s');
$absensi_hari_ini = mysqli_query($db, "SELECT * FROM absensi WHERE id_siswa = '$id_siswa' AND tanggal_masuk = '$tanggal_hari_ini'");
$data_absen = mysqli_fetch_assoc($absensi_hari_ini);

// Tentukan tahapan absensi
$tahapan_absensi = 'masuk'; // Default
if ($data_absen) {
    // Periksa apakah jam_sebelum_istirahat NULL atau '00:00:00'
    if ($data_absen['jam_sebelum_istirahat'] === null || $data_absen['jam_sebelum_istirahat'] === '00:00:00') {
        $tahapan_absensi = 'sebelum_istirahat';
    } 
    // Periksa apakah jam_setelah_istirahat NULL atau '00:00:00'
    elseif ($data_absen['jam_setelah_istirahat'] === null || $data_absen['jam_setelah_istirahat'] === '00:00:00') {
        $tahapan_absensi = 'setelah_istirahat';
    } 
    // Periksa apakah jam_keluar NULL atau '00:00:00'
    elseif ($data_absen['jam_keluar'] === null || $data_absen['jam_keluar'] === '00:00:00') {
        $tahapan_absensi = 'pulang';
    } 
    // Jika semua sudah terisi
    else {
        $tahapan_absensi = 'selesai';
    }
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
    
    .card-absensi {
        transition: all 0.3s ease;
    }
</style>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <!-- Card Absensi Masuk -->
            <div class="col-md-4 mb-4 <?php echo ($tahapan_absensi != 'masuk') ? 'd-none' : ''; ?>">
                <div class="card text-center h-100 card-absensi">
                    <div class="card-header bg-primary fw-bolder fs-2 d-flex justify-content-center">Absensi Masuk</div>
                    <div class="card-body">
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

                            <button type="submit" name="tombol_masuk" class="btn btn-primary mt-3">Masuk</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Card Absensi Sebelum Istirahat -->
            <div class="col-md-4 mb-4 <?php echo ($tahapan_absensi != 'sebelum_istirahat') ? 'd-none' : ''; ?>">
                <div class="card text-center h-100 card-absensi">
                    <div class="card-header bg-warning fw-bolder fs-2 d-flex justify-content-center">Absensi Sebelum Istirahat</div>
                    <div class="card-body">
                        <?php if (strtotime($waktu_sekarang) >= strtotime($jam_istirahat)) { ?>
                            <div class="parent-tanggal">
                                <div id="tanggal_sebelum_istirahat"></div>
                                <div class="ms-2" id="bulan_sebelum_istirahat"></div>
                                <div class="ms-2" id="tahun_sebelum_istirahat"></div>
                            </div>

                            <div class="parent-jam">
                                <div id="jam_sebelum_istirahat"></div>
                                <div>:</div>
                                <div id="menit_sebelum_istirahat"></div>
                                <div>:</div>
                                <div id="detik_sebelum_istirahat"></div>
                            </div>

                            <form method="post" action="<?= $url . '/user/absensi/absensi_sebelum_istirahat.php' ?>">
                                <input type="hidden" name="id" value="<?= $data_absen['id'] ?>">
                                <input type="hidden" name="latitude_pegawai" id="latitude_pegawai_sebelum">
                                <input type="hidden" name="longitude_pegawai" id="longitude_pegawai_sebelum">
                                <input type="hidden" value="<?= $latitude_lokasi ?>" name="latitude_lokasi">
                                <input type="hidden" value="<?= $longitude_lokasi ?>" name="longitude_lokasi">
                                <input type="hidden" value="<?= $radius_lokasi ?>" name="radius_lokasi">
                                <input type="hidden" value="<?= $zona_waktu ?>" name="zona_waktu">
                                <input type="hidden" value="<?= date('H:i:s') ?>" name="jam_sebelum_istirahat">
                                <button type="submit" name="tombol_sebelum_istirahat" class="btn btn-warning mt-3">Absen Istirahat</button>
                            </form>
                        <?php } else { ?>
                            <i class="fa-regular fa-circle-xmark fa-4x text-warning"></i>
                            <h4>BELUM WAKTU ISTIRAHAT !!</h4>
                            <p>Jam istirahat: <?= $jam_istirahat ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Card Absensi Setelah Istirahat -->
            <div class="col-md-4 mb-4 <?php echo ($tahapan_absensi != 'setelah_istirahat') ? 'd-none' : ''; ?>">
                <div class="card text-center h-100 card-absensi">
                    <div class="card-header bg-success fw-bolder fs-2 d-flex justify-content-center">Absensi Setelah Istirahat</div>
                    <div class="card-body">
                        <?php if (strtotime($waktu_sekarang) >= strtotime($jam_masuk_istirahat)) { ?>
                            <div class="parent-tanggal">
                                <div id="tanggal_setelah_istirahat"></div>
                                <div class="ms-2" id="bulan_setelah_istirahat"></div>
                                <div class="ms-2" id="tahun_setelah_istirahat"></div>
                            </div>

                            <div class="parent-jam">
                                <div id="jam_setelah_istirahat"></div>
                                <div>:</div>
                                <div id="menit_setelah_istirahat"></div>
                                <div>:</div>
                                <div id="detik_setelah_istirahat"></div>
                            </div>

                            <form method="post" action="<?= $url . '/user/absensi/absensi_setelah_istirahat.php' ?>">
                                <input type="hidden" name="id" value="<?= $data_absen['id'] ?>">
                                <input type="hidden" name="latitude_pegawai" id="latitude_pegawai_setelah">
                                <input type="hidden" name="longitude_pegawai" id="longitude_pegawai_setelah">
                                <input type="hidden" value="<?= $latitude_lokasi ?>" name="latitude_lokasi">
                                <input type="hidden" value="<?= $longitude_lokasi ?>" name="longitude_lokasi">
                                <input type="hidden" value="<?= $radius_lokasi ?>" name="radius_lokasi">
                                <input type="hidden" value="<?= $zona_waktu ?>" name="zona_waktu">
                                <input type="hidden" value="<?= date('H:i:s') ?>" name="jam_setelah_istirahat">
                                <button type="submit" name="tombol_setelah_istirahat" class="btn btn-success mt-3">Absen Kembali</button>
                            </form>
                        <?php } else { ?>
                            <i class="fa-regular fa-circle-xmark fa-4x text-success"></i>
                            <h4>BELUM WAKTU KEMBALI DARI ISTIRAHAT !!</h4>
                            <p>Jam masuk istirahat: <?= $jam_masuk_istirahat ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Card Absensi Pulang -->
            <div class="col-md-4 mb-4 <?php echo ($tahapan_absensi != 'pulang') ? 'd-none' : ''; ?>">
                <div class="card text-center h-100 card-absensi">
                    <div class="card-header bg-danger fw-bolder fs-2 d-flex justify-content-center">Absensi Pulang</div>
                    <div class="card-body">
                        <?php if (strtotime($waktu_sekarang) >= strtotime($jam_pulang)) { ?>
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
                                <input type="hidden" name="id" value="<?= $data_absen['id'] ?>">
                                <input type="hidden" name="latitude_pegawai" id="latitude_pegawai_pulang">
                                <input type="hidden" name="longitude_pegawai" id="longitude_pegawai_pulang">
                                <input type="hidden" value="<?= $latitude_lokasi ?>" name="latitude_lokasi">
                                <input type="hidden" value="<?= $longitude_lokasi ?>" name="longitude_lokasi">
                                <input type="hidden" value="<?= $radius_lokasi ?>" name="radius_lokasi">
                                <input type="hidden" value="<?= $zona_waktu ?>" name="zona_waktu">
                                <input type="hidden" value="<?= date('Y-m-d') ?>" name="tanggal_keluar">
                                <input type="hidden" value="<?= date('H:i:s') ?>" name="jam_keluar">
                                <button type="submit" name="tombol_keluar" class="btn btn-danger mt-3">Keluar</button>
                            </form>
                        <?php } else { ?>
                            <i class="fa-regular fa-circle-xmark fa-4x text-danger"></i>
                            <h4>BELUM WAKTU NYA PULANG !!</h4>
                            <p>Jam pulang: <?= $jam_pulang ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Card Absensi Selesai -->
            <div class="col-md-4 mb-4 <?php echo ($tahapan_absensi != 'selesai') ? 'd-none' : ''; ?>">
                <div class="card text-center h-100 card-absensi">
                    <div class="card-header bg-info fw-bolder fs-2 d-flex justify-content-center">Absensi Hari Ini</div>
                    <div class="card-body">
                        <i class="fa-regular fa-circle-check fa-4x text-info"></i>
                        <h4 class="mt-3">ABSENSI ANDA HARI INI SUDAH SELESAI</h4>
                        
                        <div class="mt-4 text-start">
                            <p><strong>Masuk:</strong> <?= $data_absen['jam_masuk'] ?></p>
                            <p><strong>Sebelum Istirahat:</strong> <?= $data_absen['jam_sebelum_istirahat'] ?></p>
                            <p><strong>Setelah Istirahat:</strong> <?= $data_absen['jam_setelah_istirahat'] ?></p>
                            <p><strong>Pulang:</strong> <?= $data_absen['jam_keluar'] ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk menampilkan waktu real-time
    window.setTimeout("waktu()", 1000);
    namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "November", "Desember",];
    
    function waktu() {
        const waktu_sekarang = new Date();
        setTimeout("waktu()", 1000);
        
        // Update semua elemen waktu
        const elemen_waktu = ['masuk', 'sebelum_istirahat', 'setelah_istirahat', 'keluar'];
        
        elemen_waktu.forEach(jenis => {
            if (document.getElementById(`tanggal_${jenis}`)) {
                document.getElementById(`tanggal_${jenis}`).innerHTML = waktu_sekarang.getDate();
                document.getElementById(`bulan_${jenis}`).innerHTML = namaBulan[waktu_sekarang.getMonth()];
                document.getElementById(`tahun_${jenis}`).innerHTML = waktu_sekarang.getFullYear();
                document.getElementById(`jam_${jenis}`).innerHTML = waktu_sekarang.getHours();
                document.getElementById(`menit_${jenis}`).innerHTML = waktu_sekarang.getMinutes();
                document.getElementById(`detik_${jenis}`).innerHTML = waktu_sekarang.getSeconds();
            }
        });
    }
</script>

<script>
    getLocation();
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
        } else {
            alert("Browser Anda Tidak Mendukung Geolocation");
        }
    }

    function showPosition(position) {
        // Set lokasi untuk semua form
        $('#latitude_pegawai').val(position.coords.latitude);
        $('#longitude_pegawai').val(position.coords.longitude);
        $('#latitude_pegawai_sebelum').val(position.coords.latitude);
        $('#longitude_pegawai_sebelum').val(position.coords.longitude);
        $('#latitude_pegawai_setelah').val(position.coords.latitude);
        $('#longitude_pegawai_setelah').val(position.coords.longitude);
        $('#latitude_pegawai_pulang').val(position.coords.latitude);
        $('#longitude_pegawai_pulang').val(position.coords.longitude);
    }
</script>

<?php
require_once '../layout/footer.php';
?>