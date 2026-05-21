<?php
session_start();
ob_start();
require_once "../../config.php";
if (!isset($_SESSION["login"])) {
    header("Location: ../auth/login.php?pesan=belum_login");
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../auth/login.php?pesan=tolak_akses");
}
$halaman = "Edit Anggota";
require_once '../layout/header.php';

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nip = htmlspecialchars($_POST['nip']);
    $nama = htmlspecialchars($_POST['nama']);
    $jk = htmlspecialchars($_POST['jk']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    $jabatan = htmlspecialchars($_POST['jabatan']);
    $username = htmlspecialchars($_POST['username']);
    
    $role = htmlspecialchars($_POST['role']);
    $status = htmlspecialchars($_POST['status']);
    $lokasi_absen = htmlspecialchars($_POST['lokasi_absen']);

    if(empty($_POST['password'])){
        $password = $_POST['pass_lama'];
    }else {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }
    if($_FILES['foto_baru']['error']=== 4){
        $nama_file = $_POST['foto_lama'];
    }else {
        if (isset($_FILES['foto_baru'])) {
            $file = $_FILES['foto_baru'];
            $nama_file = $file['name'];
            $file_tmp = $file['tmp_name'];
            $ukuran_file = $file['size'];
            $file_direktori = "../../assets/foto/" . $nama_file;
    
            $jenis_foto = pathinfo($nama_file, PATHINFO_EXTENSION);
            $jenis_diterima = ["jpg", "png", "jpeg"];
            $max_ukuran = 1 * 1024 * 1024; //Ukuran 1 mb
    
            move_uploaded_file($file_tmp, $file_direktori);
    
        }

    }

  

    $pegawai = mysqli_query($db, "UPDATE siswa SET
        nip = '$nip',
        nama = '$nama',
        jenis_kelamin = '$jk',
        alamat = '$alamat',
        no_hp = '$no_hp',
        jabatan = '$jabatan',
        lokasi_absen = '$lokasi_absen',
        foto = '$nama_file'
        WHERE id = '$id';
    ");

    
    $user = mysqli_query($db, " UPDATE user SET
        username = '$username',
        password = '$password',
        status = '$status',
        role = '$role'
        WHERE id = '$id';
    

    ");

    $_SESSION['berhasil'] = "Data Berbasil diupdate..";
    header("Location: data_pegawai.php");
    exit();


}

$id = isset($_GET['id']) ? $_GET['id'] : $_POST['id'];
$result = mysqli_query($db, "SELECT user.id_siswa,user.username,user.password,user.status,user.role, siswa.* FROM user JOIN siswa ON user.id_siswa = siswa.id WHERE siswa.id=$id ");

while($pegawai= mysqli_fetch_assoc($result)){
    $nip = $pegawai['nip'];
    $nama = $pegawai['nama'];
    $jk = $pegawai['jenis_kelamin'];
    $alamat = $pegawai['alamat'];
    $no_hp = $pegawai['no_hp'];
    $jabatan = $pegawai['jabatan'];
    $lokasi_absen = $pegawai['lokasi_absen'];
    $username = $pegawai['username'];
    $password = $pegawai['password'];
    $status = $pegawai['status'];
    $role = $pegawai['role'];
    $foto = $pegawai['foto'];

}

?>
<div class="page-body">
    <div class="container-xl">
        <form action="<?= $url ?>/admin/data_pegawai/edit.php" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="card ">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nama_lokasi" name="nip" value="<?= $nip ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama"  value="<?= $nama ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Jenis Kelamin</label>
                                <select name="jk" id="" class="form-control" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option <?php  if($jk =='Laki-Laki') {
                                        echo 'selected';
                                    } ?> value="Laki-Laki">Laki-Laki</option>
                                    <option <?php  if($jk=='Perempuan') {
                                        echo 'selected';
                                    } ?> value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Alamat</label>
                                <input type="text" class="form-control" name="alamat" value="<?= $alamat ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">No.Hp</label>
                                <input type="text" class="form-control" name="no_hp" value="<?= $no_hp ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Jabatan</label>
                                <select name="jabatan" id="" class="form-control" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    <?php
                                    $ambil_jabatan = mysqli_query($db, "SELECT * FROM jabatan ORDER BY jabatan ASC");
                                    while ($row = mysqli_fetch_assoc($ambil_jabatan)) {
                                        $nama_jabatan = $row['jabatan'];

                                        if ($jabatan == $nama_jabatan) {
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
                                    <option <?php if($status == 'Aktif'){
                                        echo 'selected';
                                    } ?> value="Aktif">Aktif</option>
                                    <option <?php if($status == 'Tidak Aktif'){
                                        echo 'selected';
                                    } ?> value="Tidak Aktif">Tidak Aktif</option>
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
                                <input type="text" class="form-control" name="username"  value="<?= $username ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Password</label>
                                <input type="hidden" value="<?=  $password; ?>" name="pass_lama" class="form-control" required>
                                <input type="password" class="form-control" name="password"  >
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Ulangi Password</label>
                                <input type="password" class="form-control" name="ulangi_password" >
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">Role</label>
                                <select name="role" id="" class="form-control" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option <?php if($role == 'admin'){
                                        echo 'selected';
                                    } ?> value="admin">Admin</option>
                                    <option <?php if($role == 'user'){
                                        echo 'selected';
                                    } ?> value="user">User</option>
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
                                        if ($lokasi_absen == $nama_loc) {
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
                                <input type="hidden" value="<?=  $foto; ?>" name="foto_lama" class="form-control" >
                                <input type="file" class="form-control" name="foto_baru"  placeholder="masukan Foto Ukuran 1 MB">
                            </div>

                            <input type="hidden" value="<?= $id ; ?>" name="id" class="form-control" >

                            <button class="btn btn-primary" name="edit" type="submit">Simpan</button>

                        </div>

                    </div>

                </div>
                </di>
        </form>
    </div>
</div>












<?php require_once '../layout/footer.php'; ?>