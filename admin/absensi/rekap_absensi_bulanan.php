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
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = 'Rekap Absensi Bulanan';
require_once '../layout/header.php';
require_once '../../config.php';

if (empty($_GET['filter_bulan'])) {

    $bulan_sekarang = date('Y-m');
    $result = mysqli_query($db, "SELECT absensi.*,siswa.nama ,siswa.lokasi_absen FROM absensi JOIN siswa ON absensi.id_siswa = siswa.id WHERE DATE_FORMAT(tanggal_masuk,'%Y-%m') = '$bulan_sekarang' ORDER BY tanggal_masuk DESC");
} else {
    $filter_bulan = $_GET['filter_bulan'];
    $filter_tahun = $_GET['filter_tahun'];
    $tahun_bulan = $filter_tahun . '-' . $filter_bulan;
    $result = mysqli_query($db, "SELECT absensi.*,siswa.nama ,siswa.lokasi_absen FROM absensi JOIN siswa ON absensi.id_siswa = siswa.id WHERE DATE_FORMAT(tanggal_masuk,'%Y-%m') = '$tahun_bulan' ORDER BY tanggal_masuk DESC");
}


if (empty($_GET['filter_bulan'])) {
    $bulan = date('Y-m');

} else {
    $bulan = $_GET['filter_tahun'] . '-' . $_GET['filter_bulan'];
}





?>


<div class="page-body">
    <div class="container-xl">

        <div class="row">
            <div class="col-md-2">
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal"
                    data-bs-target="#exampleModal">
                    <i class="fa-solid fa-file-excel me-1"></i> Export Excel
                </button>
            </div>

            <div class="col-md-6">
                <form method="GET">
                    <div class="input-group">
                        <select name="filter_bulan" class="form-control" id="">
                            <option value="">---Pilih Bulan---</option>
                            <option value="01">Januari</option>
                            <option value="02">Februari</option>
                            <option value="03">Maret</option>
                            <option value="04">April</option>
                            <option value="05">Mei</option>
                            <option value="06">Juni</option>
                            <option value="07">Juli</option>
                            <option value="08">Agustus</option>
                            <option value="09">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                        <select name="filter_tahun" class="form-control" id="">
                            <option value="">---Pilih Tahun---</option>
                            <script>
                                let tahunSekarang = new Date().getFullYear();
                                let tahunMulai = tahunSekarang - 1; // Tahun kemarin
                                let tahunAkhir = tahunSekarang + 2; // Dua tahun ke depan

                                for (let tahun = tahunMulai; tahun <= tahunAkhir; tahun++) {
                                    document.write(`<option value="${tahun}">${tahun}</option>`);
                                }
                            </script>
                        </select>

                        <button type="submit" class="btn btn-primary">Tampilkan</button>
                    </div>
                </form>
            </div>
        </div>

        <span>Rekap Absensi Bulan : <?= date('F Y', strtotime($bulan)) ?></span>
        <table class="table table-bordered mt-2">
            <tr class="text-center">
                <th>No.</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Total Jam</th>
                <th>Total Terlambat</th>
            </tr>
            <?php if (mysqli_num_rows($result) === 0) { ?>
                <tr>
                    <td colspan="6" class="text-center"> BELUM ADA DATA PADA TANGGAL INI !!</td>
                </tr>
            <?php } else { ?>

                <?php $no = 1;
                while ($absensi = mysqli_fetch_array($result)) {
                    // MEnghitung Total Jam kerja
                    $jam_tanggal_masuk = date('Y-m-d H:i:s', strtotime($absensi['tanggal_masuk'] . ' ' . $absensi['jam_masuk']));
                    $jam_tanggal_keluar = date('Y-m-d H:i:s', strtotime($absensi['tanggal_keluar'] . ' ' . $absensi['jam_keluar']));

                    $timestamp_masuk = strtotime($jam_tanggal_masuk);
                    $timestamp_keluar = strtotime($jam_tanggal_keluar);

                    $selisih = $timestamp_keluar - $timestamp_masuk;

                    $total_jam_kerja = floor($selisih / 3600);
                    $selisih -= $total_jam_kerja * 3600;
                    $selisih_menit_kerja = floor($selisih / 60);

                    // menghitung total jam terlambat
                    $lokasi_absensi = $absensi['lokasi_absen'];
                    $lokasi = mysqli_query($db, "SELECT * FROM lokasi_absen WHERE nama_lokasi = '$lokasi_absensi'");

                    while ($lokasi_result = mysqli_fetch_array($lokasi)) {
                        $jam_masuk_kantor = date('H:i:s', strtotime($lokasi_result['jam_masuk']));
                    }

                    $jam_masuk = date('H:i:s', strtotime($absensi['jam_masuk']));
                    $tmp_jam_masuk_real = strtotime(($jam_masuk));
                    $tmp_jam_masuk_kantor = strtotime($jam_masuk_kantor);

                    $terlambat = $tmp_jam_masuk_real - $tmp_jam_masuk_kantor;
                    $total_jam_terlambat = floor($terlambat / 3600);
                    $terlambat -= $total_jam_terlambat * 3600;
                    $selisih_menit_terlambat = floor($terlambat / 60);
                    ?>

                    <tr class="text-center">
                        <td><?= $no++; ?></td>
                        <td><?= $absensi['nama']; ?></td>
                        <td><?= date('d F Y', strtotime($absensi['tanggal_masuk'])) ?></td>
                        <td><?= $absensi['jam_masuk']; ?></td>
                        <td><?= $absensi['jam_keluar']; ?></td>
                        <td>
                            <?php if ($absensi['tanggal_keluar'] == '0000-00-00'): ?>
                                <span> 0 Jam 0 MEnit</span>
                            <?php else: ?>
                                <?= $total_jam_kerja . ' Jam ' . $selisih_menit_kerja . ' Menit '; ?>
                            <?php endif ?>
                        </td>
                        <td>
                            <?php if ($total_jam_terlambat < 0): ?>
                                <span class="badge bg-success text-dark"> On Time</span>
                            <?php else: ?>
                                <?= $total_jam_terlambat . ' Jam ' . $selisih_menit_terlambat . ' Menit '; ?>
                            <?php endif ?>

                        </td>

                    </tr>

                <?php } ?>
            <?php } ?>
        </table>


    </div>
</div>
<!-- Modal Cetak Rekapan Harian -->
<div class="modal" id="exampleModal" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Excel Rekap Absensi Bulanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?= $url . '/admin/absensi/rekap_excel_bulanan.php' ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="">Bulan</label>
                        <select name="filter_bulan" class="form-control" id="">
                            <option value="">---Pilih Bulan---</option>
                            <option value="01">Januari</option>
                            <option value="02">Februari</option>
                            <option value="03">Maret</option>
                            <option value="04">April</option>
                            <option value="05">Mei</option>
                            <option value="06">Juni</option>
                            <option value="07">Juli</option>
                            <option value="08">Agustus</option>
                            <option value="09">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="">Tahun</label>
                        <select name="filter_tahun" class="form-control" id="filter_tahun">
                            <option value="">---Pilih Tahun---</option> 
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Export</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let tahunSekarang = new Date().getFullYear();
        let tahunMulai = tahunSekarang - 1; // Tahun kemarin
        let tahunAkhir = tahunSekarang + 2; // Dua tahun ke depan
        let selectTahun = document.getElementById("filter_tahun");

        for (let tahun = tahunMulai; tahun <= tahunAkhir; tahun++) {
            let option = document.createElement("option");
            option.value = tahun;
            option.textContent = tahun;
            selectTahun.appendChild(option);
        }
    });
</script>

<?php
require_once '../layout/footer.php';
?>