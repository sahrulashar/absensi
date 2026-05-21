<?php
session_start();
ob_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Tambah Anggota";
require_once '../layout/header.php';

if (isset($_POST['submit'])) {
    $nip = htmlspecialchars($_POST['nip']);
    $nama = htmlspecialchars($_POST['nama']);
    $jk = htmlspecialchars($_POST['jk']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    $jabatan = htmlspecialchars($_POST['jabatan']);
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = htmlspecialchars($_POST['role']);
    $status = htmlspecialchars($_POST['status']);
    $lokasi_absen = htmlspecialchars($_POST['lokasi_absen']);

    if (isset($_FILES['foto'])) {
        $file = $_FILES['foto'];
        $nama_file = $file['name'];
        $file_tmp = $file['tmp_name'];
        $ukuran_file = $file['size'];
        $file_direktori = "../../assets/foto/" . $nama_file;

        $jenis_foto = pathinfo($nama_file, PATHINFO_EXTENSION);
        $jenis_diterima = ["jpg", "png", "jpeg"];
        $max_ukuran = 1 * 1024 * 1024; //Ukuran 1 mb

        move_uploaded_file($file_tmp, $file_direktori);

    }
    if ($_POST['password'] != $_POST['ulangi_password']) {
        $_SESSION['validasi'] = 'Password Konfirmasi Tidak Cocok';
        header("Location: tambah.php"); // Redirect ke halaman form kembali
        exit(); // Hentikan proses lebih lanjut
    }

    $pegawai = mysqli_query($db, "INSERT INTO siswa(nip,nama,jenis_kelamin,alamat,no_hp,jabatan,lokasi_absen,foto) VALUES('$nip','$nama','$jk','$alamat','$no_hp','$jabatan','$lokasi_absen','$nama_file')");

        $id_siswa = mysqli_insert_id($db);
    $user = mysqli_query($db, "INSERT INTO user(id_siswa,username,password,status,role) VALUES('$id_siswa','$username','$password','$status','$role')");

    $_SESSION['berhasil'] = "Data Berbasil disimpan..";
    header("Location: data_pegawai.php");
    exit();


}

?>
<div class="page-body">
    <div class="container-xl">
        <form action="<?= $url ?>/admin/data_pegawai/tambah.php" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="card ">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nama_lokasi" name="nip" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Jenis Kelamin</label>
                                <select name="jk" id="" class="form-control" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Alamat</label>
                                <input type="text" class="form-control" name="alamat" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">No.Hp</label>
                                <input type="text" class="form-control" name="no_hp" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Jabatan</label>
                                <select name="jabatan" id="" class="form-control" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    <?php
                                    $ambil_jabatan = mysqli_query($db, "SELECT * FROM jabatan ORDER BY jabatan ASC");
                                    while ($jabatan = mysqli_fetch_assoc($ambil_jabatan)) {
                                        $nama_jabatan = $jabatan['jabatan'];
                                        if (isset($_POST['jabatan']) && $_POST['jabatan'] == $nama_jabatan) {
                                            echo '<option value="' . $nama_jabatan . '"
                                            selected="selected">' . $nama_jabatan . '</option>';
                                        } else {
                                            echo '<option value="' . $nama_jabatan . '">' . $nama_jabatan . '</option>';

                                        }
                                    }
                                    ?>

                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Status</label>
                                <select name="status" id="" class="form-control" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </div>





                        </div>
                    </div>



                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="" class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Ulangi Password</label>
                                <input type="password" class="form-control" name="ulangi_password" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Role</label>
                                <select name="role" id="" class="form-control" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="admin">Admin</option>
                                    <option value="user">User</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Lokasi Absen</label>
                                <select name="lokasi_absen" id="" class="form-control" required>
                                    <option value="">-- Pilih Lokasi Absen --</option>
                                    <?php
                                    $ambil_loc = mysqli_query($db, "SELECT * FROM lokasi_absen ORDER BY nama_lokasi ASC");
                                    while ($lokasi = mysqli_fetch_assoc($ambil_loc)) {
                                        $nama_loc = $lokasi['nama_lokasi'];
                                        if (isset($_POST['lokasi_absen']) && $_POST['lokasi_absen'] == $nama_loc) {
                                            echo '<option value="' . $nama_loc . '"
                                            selected="selected">' . $nama_loc . '</option>';
                                        } else {
                                            echo '<option value="' . $nama_loc . '">' . $nama_loc . '</option>';

                                        }
                                    }
                                    ?>

                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Foto</label>
                                <input type="file" class="form-control" name="foto" required>
                            </div>

                            <button class="btn btn-primary" name="submit" type="submit">Simpan</button>

                        </div>

                    </div>

                </div>
                </di>
        </form>
    </div>
</div>












<?php require_once '../layout/footer.php'; ?>