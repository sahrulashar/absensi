<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
    exit;
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
    exit;
}

$halaman = "Dashboard";
require_once '../layout/header.php';

$pegawai = mysqli_query($db,"SELECT siswa.* ,user.status FROM siswa JOIN user ON siswa.id = user.id_siswa WHERE status='Aktif'");
$pegawai_aktif = mysqli_num_rows($pegawai);

$hadir = mysqli_query($db,"SELECT * FROM absensi");
$jumlah_hadir = mysqli_num_rows($hadir);
?>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="page-header d-print-none mb-3">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">Dashboard</h2>
                    <div class="text-muted mt-1">Selamat datang di halaman admin</div>
                </div>
            </div>
        </div>

        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-primary text-white avatar">
                                    <i class="fas fa-users"></i>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">Total Siswa Aktif</div>
                                <div class="text-secondary"><?= $pegawai_aktif ?> Siswa</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-success text-white avatar">
                                    <i class="fas fa-user-check"></i>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">Jumlah Hadir</div>
                                <div class="text-secondary"><?= $jumlah_hadir ?> Hadir</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            
        </div>

        <!-- Preview Table Siswa Aktif -->
        <div class="card">
        <?php
// Ambil 5 absensi terakhir dan join dengan data siswa
$query_absensi = mysqli_query($db, "
    SELECT absensi.*, siswa.nama, siswa.nip
    FROM absensi 
    JOIN siswa ON absensi.id_siswa = siswa.id 
    ORDER BY absensi.tanggal_masuk DESC, absensi.jam_masuk DESC 
    LIMIT 5
");
?>

<div class="card-header">
    <h3 class="card-title">Absensi Terbaru (5 Data Terakhir)</h3>
</div>
<div class="table-responsive">
    <table class="table table-striped table-hover card-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Tanggal Masuk</th>
                <th>Jam Masuk</th>
                <th>Foto Masuk</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($query_absensi)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['nama']}</td>
                        <td>{$row['nip']}</td>
                        <td>" . date('d-m-Y', strtotime($row['tanggal_masuk'])) . "</td>
                        <td>{$row['jam_masuk']}</td>
                        <td>
                            <img src='../../user/absensi/foto/{$row['foto_masuk']}' alt='Foto Masuk' width='100px' height='50px' style='object-fit: cover; border-radius: 5px;'>
                        </td>
                    </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</div>
<div class="card-footer text-end">
    <a href="<?= $url ?>admin/absensi/rekap_absensi_harian.php" class="btn btn-sm btn-primary">Lihat Semua</a>
</div>


    </div>
</div>

<?php require_once '../layout/footer.php'; ?>
