<?php
session_start();
require_once 'config.php';

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($db, "SELECT * FROM user 
        JOIN siswa ON user.id_siswa = siswa.id 
        WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row["password"])) {

            if ($row['status'] == 'Aktif') {

                $_SESSION["login"] = true;
                $_SESSION['id'] = $row['id'];
                $_SESSION['nama'] = $row['nama'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['nip'] = $row['nip'];
                $_SESSION['jabatan'] = $row['jabatan'];
                $_SESSION['lokasi_absen'] = $row['lokasi_absen'];
                $_SESSION['foto'] = $row['foto'];

                if ($row['role'] == 'admin') {
                    header('location: admin/home/index.php');
                    exit();
                } else {
                    header('location: user/home/index.php');
                    exit();
                }

            } else {
                $_SESSION["gagal"] = "Akun Anda Belum Aktif";
            }

        } else {
            $_SESSION["gagal"] = "Password Salah, Silahkan Coba Lagi!";
        }

    } else {
        $_SESSION["gagal"] = "Username Salah, Silahkan Coba Lagi!";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login SMK Negeri 3 Soppeng</title>

    <!-- CSS -->
    <link href="<?= $url ?>/assets/css/tabler.min.css" rel="stylesheet">
    <link href="<?= $url ?>/assets/css/tabler-vendors.min.css" rel="stylesheet">
    <link href="<?= $url ?>/assets/css/demo.min.css" rel="stylesheet">

    <style>
        @import url('https://rsms.me/inter/inter.css');

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;

            /* Background full layar */
            background-image: url("<?= $url ?>/assets/img/logo absen.png");
            background-repeat: no-repeat;

            /* background diturunkan agar logo tidak terpotong */
            background-position: center 0px;

            background-size: cover;
            background-attachment: fixed;

            position: relative;
        }

        /* Overlay transparan */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.75);
            z-index: 1;
        }

        .page {
            position: relative;
            z-index: 2;
        }

        .login-container {
            max-width: 500px;
            margin: auto;
            padding-top: 40px;
        }

        .login-card {
            border-radius: 15px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
            background: rgba(255,255,255,0.95);
        }

        .logo-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .logo-header h1 {
            font-size: 32px;
            margin: 0;
            font-weight: bold;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: #555;
            font-weight: 500;
        }

        .password-toggle {
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="page">
    <div class="container">
        <div class="login-container">

            <!-- Header Logo -->
            <div class="text-center mb-4">
                <div class="logo-header">
                    <img src="<?= $url ?>/assets/img/logo.png" width="70" alt="Logo Sekolah">
                    <h1>SMK Negeri 3 Soppeng</h1>
                </div>
            </div>

            <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == 'belum_login') {
                    $_SESSION['gagal'] = "Anda Belum Login";
                } elseif ($_GET['pesan'] == 'tolak_akses') {
                    $_SESSION['gagal'] = "Anda Tidak Memiliki Akses";
                }
            }
            ?>

            <!-- Login Form -->
            <div class="card login-card">
                <div class="card-body">
                    <h2 class="text-center mb-4">Login</h2>

                    <form action="" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input 
                                type="text"
                                class="form-control"
                                name="username"
                                placeholder="Masukkan Username"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <div class="input-group">
                                <input 
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan Password"
                                    required>

                                <span class="input-group-text password-toggle" id="togglePassword">
                                    👁
                                </span>
                            </div>
                        </div>

                        <div class="form-footer">
                            <button 
                                type="submit"
                                name="login"
                                class="btn btn-primary w-100">
                                Sign In
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer-text">
                UNIVERSITAS LAMAPPAPOLEONRO © 2026
            </div>

        </div>
    </div>
</div>

<!-- JS -->
<script src="<?= $url ?>/assets/js/tabler.min.js"></script>
<script src="<?= $url ?>/assets/js/demo.min.js"></script>

<!-- Show Hide Password -->
<script>
document.getElementById("togglePassword").addEventListener("click", function () {
    const passwordInput = document.getElementById("password");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        this.innerHTML = "🙈";
    } else {
        passwordInput.type = "password";
        this.innerHTML = "👁";
    }
});
</script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION["gagal"])) { ?>
<script>
    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: "<?= $_SESSION["gagal"] ?>"
    });
</script>
<?php unset($_SESSION["gagal"]); } ?>

</body>
</html>