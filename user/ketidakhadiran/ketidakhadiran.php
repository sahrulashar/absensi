<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'user') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$judul = 'Ketidakhadiran';
require_once '../layout/header.php';
require_once '../../config.php';

$id = $_SESSION['id'];
$result = mysqli_query($db, "SELECT * FROM ketidakhadiran WHERE id_siswa = '$id' ORDER BY  id DESC");

$no = 1;
    ?>

<div class="page-body">
    <div class="container-xl">
        <a href="<?= $url . '/user/ketidakhadiran/pengajuan.php'?>" class="btn btn-primary mb-3">Tambah Data</a>
<table class="table table-bordered text-center">
    <tr>
        <th>No.</th>
        <th>Tanggal</th>
        <th>Keterangan</th>
        <th>Deskripsi</th>
        <th>File</th>
        <th>Status Pengajuan</th>
        <th>Aksi</th>
    </tr>
<?php if(mysqli_num_rows($result)=== 0) {?>
    <tr>
        <td colspan="7"> Data ketidakhadiran Masih Kosong !!!</td>
    </tr>
    <?php }else{?>
        <tr>
            <?php while($data=mysqli_fetch_array($result)){?>
            <td><?= $no++ ?></td>
            <td><?= date('d F Y',strtotime($data['tanggal'])) ?></td>
            <td><?= $data['keterangan'] ?></td>
            <td><?= $data['deskripsi'] ?></td>
            <td><?= $data['file'] ?></td>
            <td><?= $data['status_pengajuan'] ?></td>
            <td>
                <a href="" class="badge badge-pill bg-success">Update</a>
                <a href="" class="badge badge-pill bg-danger">Delete</a>
            </td>
        </tr>
        <?php }?>
        <?php }?>
    
</table>
    </div>
</div>