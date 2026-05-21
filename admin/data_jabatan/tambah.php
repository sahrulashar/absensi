<?php
session_start();
ob_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Tambah Jabatan";
require_once '../layout/header.php';

if (isset($_POST['submit'])) {
    $jabatan = htmlspecialchars($_POST['jabatan']);
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($jabatan)) {
            $error = "Jabatan tidak boleh kosong";
        }
        if (!empty($error)) {
            $_SESSION['validasi'] = $error;
        } else {
            $result = mysqli_query($db, "INSERT INTO jabatan (jabatan) VALUES ('$jabatan')");
            $_SESSION['berhasil'] = "Jabatan berhasil ditambahkan";
            header("Location: jabatan.php");
            exit();
        }
    }


}
?>


<!-- Page body -->
<div class="page-body">
    <div class="container-xl">

        <div class="card col-md-6">

            <div class="card-body">
                <form action="<?= $url ?>/admin/data_jabatan/tambah.php" method="POST">
                    <div class="mb-3">
                        <label for="">Nama Jabatan</label>
                        <input type="text" name="jabatan" >
                    </div>

                    <button class="btn btn-primary" type="submit" name="submit"> Simpan</button>
                </form>
            </div>
        </div>


    </div>
</div>
<?php
require_once '../layout/footer.php';
?>