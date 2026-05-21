<?php
session_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Data Anggota";
require_once '../layout/header.php';

$result = mysqli_query($db, "SELECT user.id_siswa,user.username,user.password,user.status,user.role, siswa.* FROM user JOIN siswa ON user.id_siswa = siswa.id ");

?>

<div class="page-body">
    <div class="container-xl">
        <a href="<?= $url ?>/admin/data_pegawai/tambah.php" class="btn btn-primary "><span class="text"><i
                    class="fa-solid fa-circle-plus"></i> Tambah Data</span> </a>
        <table class="table table-bordered mt-3">
            <tr class="text-center">
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Jabatan</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            <?php if (mysqli_num_rows($result) === 0) { ?>
                <tr>
                    <td colspan="7">Data Kosong,Silahkan Tambahkan Data !!</td>
                </tr>
            <?php } else { ?>
                <?php $no = 1;
                while ($user = mysqli_fetch_array($result)): ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $user['nip'] ?></td>
                        <td><?= $user['nama'] ?></td>
                        <td><?= $user['username'] ?> </td>  
                        <td><?= $user['jabatan'] ?> </td>   
                        <td><?= $user['role'] ?> </td>
                        
                        <td class="text-center">
                            <a href="<?= $url ?>/admin/data_pegawai/detail.php?id=<?= $user['id'] ?>"
                                class="badge bg-primary badge-pill"> Detail </a> |

                            <a href="<?= $url ?>/admin/data_pegawai/edit.php?id=<?= $user['id'] ?>"
                                class="badge bg-primary badge-pill"> Edit </a> |

                            <a href="<?= $url ?>/admin/data_pegawai/hapus.php?id=<?= $user['id'] ?>"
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