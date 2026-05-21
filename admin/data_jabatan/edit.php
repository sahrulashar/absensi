<?php
session_start();
ob_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Edit Data Jabatan";
require_once '../layout/header.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $jabatan = htmlspecialchars($_POST['jabatan']);
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($jabatan)) {
            $error = "Jabatan tidak boleh kosong";
        }
        if (!empty($error)) {
            $_SESSION['validasi'] = $error;
        } else {
            $result = mysqli_query($db, "UPDATE jabatan SET jabatan='$jabatan' WHERE id=$id");
            $_SESSION['berhasil'] = "Jabatan berhasil Update";
            header("Location: jabatan.php");
            exit();
        }
    }


}

// $id= $_GET['id'];
$id = isset($_GET['id']) ? $_GET['id'] : $_POST['id'];
$result = mysqli_query($db,"SELECT * FROM jabatan WHERE id='$id'");

while ($jabatan = mysqli_fetch_array($result)) {
    $nama_jabatan=$jabatan['jabatan'];
}


?>


<!-- Page body -->
<div class="page-body">
    <div class="container-xl">

        <div class="card col-md-6">

            <div class="card-body">
                <form action="<?= $url ?>/admin/data_jabatan/edit.php" method="POST">
                    <div class="mb-3">
                        <label for="">Nama Jabatan</label>
                        <input type="text" name="jabatan" value="<?= $nama_jabatan ?>" >
                    </div>
                    <input type="hidden" value="<?= $id ?>" name="id">
                    <button class="btn btn-primary" type="update" name="update"> Update</button>
                </form>
            </div>
        </div>


    </div>
</div>
<?php
require_once '../layout/footer.php';
?>