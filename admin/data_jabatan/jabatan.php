<?php
session_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Data Jabatan";
require_once '../layout/header.php';

$result = mysqli_query($db, "SELECT * FROM jabatan ORDER BY id DESC");
?>


<!-- Page body -->
<div class="page-body">
    <div class="container-xl">

        <a href="<?= $url ?>/admin/data_jabatan/tambah.php" class="btn btn-primary  mb-3 "><span class="text"><i class="fa-solid fa-circle-plus" ></i>  Tambah Data</span> </a>

        <div class="row row-deck row-cards">


            <table class="table table-bordered">
                <tr class="text-center">
                    <th>NO</th>
                    <th>Nama Jabatan</th>
                    <th>Aksi</th>
                </tr>
                <?php $no = 1;
                while ($jabatan = mysqli_fetch_array($result)): ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $jabatan['jabatan'] ?></td>
                        <td class="text-center">
                            <a href="<?= $url ?>/admin/data_jabatan/edit.php?id=<?= $jabatan['id'] ?>"
                                class="badge bg-primary badge-pill"> Edit </a> |
                            <a href="<?= $url ?>/admin/data_jabatan/hapus.php?id=<?= $jabatan['id'] ?>"
                                class="badge bg-danger badge-pill tombol-hapus"> Hapus </a>
                        </td>
                    </tr>


                <?php endwhile; ?>


            </table>






        </div>
    </div>
</div>
<?php
require_once '../layout/footer.php';
?>