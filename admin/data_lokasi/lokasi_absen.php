<?php
session_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Data Lokasi Absen";
require_once '../layout/header.php';

$result = mysqli_query($db, "SELECT * FROM lokasi_absen ORDER BY id DESC");

?>

<div class="page-body">
    <div class="container-xl">
    <a href="<?= $url ?>/admin/data_lokasi/tambah.php" class="btn btn-primary "><span class="text"><i class="fa-solid fa-circle-plus" ></i>  Tambah Data</span> </a>
        <table class="table table-bordered mt-3">
            <tr class="text-center">
                <th>No</th>
                <th>Nama Lokasi</th>
                <th>Tipe Lokasi</th>
                <th>Latitude/Longitude</th>
                <th>Radius</th>
                <th>Aksi</th>
            </tr>
            <?php if (mysqli_num_rows($result) === 0) { ?>
                <tr>
                    <td colspan="6">Data Kosong,Silahkan Tambahkan Data !!</td>
                </tr>
            <?php } else { ?>
                <?php $no = 1;
                while ($lokasi = mysqli_fetch_array($result)): ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $lokasi['nama_lokasi']; ?></td>
                        <td><?= $lokasi['tipe_lokasi']; ?></td>
                        <td><?= $lokasi['latitude']; ?> , <?= $lokasi['longitude'];
                           ?></td>
                        <td><?= $lokasi['radius']; ?></td>
                        <td class="text-center">
                            <a href="<?= $url ?>/admin/data_lokasi/detail.php?id=<?= $lokasi['id'] ?>"
                                class="badge bg-primary badge-pill"> Detail </a> |

                            <a href="<?= $url ?>/admin/data_lokasi/edit.php?id=<?= $lokasi['id'] ?>"
                                class="badge bg-primary badge-pill"> Edit </a> |

                            <a href="<?= $url ?>/admin/data_lokasi/hapus.php?id=<?= $lokasi['id'] ?>"
                                class="badge bg-danger badge-pill tombol-hapus"> Hapus </a>
                        </td>
                    </tr>


                <?php endwhile; ?>
            <?php } ?>
        </table>
    </div>
</div>

<?php
require_once '../layout/footer.php';
?>