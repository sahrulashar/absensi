<?php
session_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Detail Anggota";
require_once '../layout/header.php';

$id = $_GET['id']; //mendapatkan id
$result = mysqli_query($db, "SELECT user.id_siswa,user.username,user.password,user.status,user.role, siswa.* FROM user JOIN siswa ON user.id_siswa = siswa.id  WHERE siswa.id=$id");

?>
<?php while ($pegawai = mysqli_fetch_array($result)): ?>
    <div class="page-body">
        <div class="container-xl">

            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <td>Nip</td>
                                    <td>: <?= $pegawai['nip'] ?></td>
                                </tr>
                                <tr>
                                    <td>Nama</td>
                                    <td>: <?= $pegawai['nama'] ?></td>
                                </tr>
                                <tr>
                                    <td>Jenis Kelamin</td>
                                    <td>: <?= $pegawai['jenis_kelamin'] ?></td>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td>: <?= $pegawai['alamat'] ?></td>
                                </tr>
                                <tr>
                                    <td>No. HP</td>
                                    <td>: <?= $pegawai['no_hp'] ?></td>
                                </tr>

                                <tr>
                                    <td>Jabatan</td>
                                    <td>: <?= $pegawai['jabatan'] ?></td>
                                </tr>

                                <tr>
                                    <td>username</td>
                                    <td>: <?= $pegawai['username'] ?></td>
                                </tr>

                                <tr>
                                    <td>Role</td>
                                    <td>: <?= $pegawai['role'] ?></td>
                                </tr>

                                <tr>
                                    <td>Lokasi Absen</td>
                                    <td>: <?= $pegawai['lokasi_absen'] ?></td>
                                </tr>

                                <tr>
                                    <td>Status</td>
                                    <td>: <?= $pegawai['status'] ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <img style="width: 300px; border-radius: 20px" src="<?= !empty($pegawai['foto']) ? $url . '/assets/foto/' . $pegawai['foto'] : $url . '/assets/foto/default.jpg' ?>"
                        alt="Foto Pegawai">
                </div>
            </div>

        </div>
    </div>
<?php endwhile ?>

<?php
require_once '../layout/footer.php';
?>