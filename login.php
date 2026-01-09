<?php
session_start();
include('config/conn.php');

$base_url = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$base_url .= "://" . $_SERVER['HTTP_HOST'];
$base_url .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);

if (isset($_POST['cek_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    if (empty($username) || empty($password) || empty($level)) {
        $error = 'Harap isi semua field (username, password, dan level akses)';
    } else {
        $user = mysqli_query($con, "SELECT * FROM users WHERE username='$username'") or die(mysqli_error($con));
        if (mysqli_num_rows($user) != 0) {
            $data = mysqli_fetch_array($user);
            if (password_verify($password, $data['password'])) {
                if ($data['level'] == $level) {
                    $_SESSION['iduser'] = $data['id_users'];
                    $_SESSION['username'] = $data['username'];
                    $_SESSION['fullname'] = $data['nama'];
                    $_SESSION['level'] = $data['level'];

                    if ($level == 'admin') {
                        header("Location:" . $base_url . "index.php");
                    } elseif ($level == 'user') {
                        header("Location:" . $base_url . "index.php");
                    }
                } else {
                    $error = 'Level akses tidak sesuai';
                }
            } else {
                $error = 'Password anda salah';
            }
        } else {
            $error = 'Username tidak terdaftar';
        }
    }
    $_SESSION['error'] = $error;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>INVENTARIS DINAS PMD KABUPATEN LAMONGAN</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= $base_url; ?>assets/img/favicon1.png">

    <!-- Custom fonts for this template -->
    <link href="<?= $base_url; ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- Custom styles -->
    <link href="<?= $base_url; ?>assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #E8F4F8;
        }

        .login-container {
            min-height: 100vh;
        }

        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .login-header {
            background-color: #4e73df;
            padding: 20px;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            color: white;
            text-align: center;
        }

        .login-header img {
            width: 150px;
            height: 150px;
        }

        .btn-login {
            background-color: #2e59d9;
            border-radius: 50px;
        }

        .btn-login:hover {
            background-color: #224abe;
        }

        .form-control-user {
            border-radius: 50px;
        }

        .login-image {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="container d-flex align-items-center justify-content-center login-container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card o-hidden border-0 shadow-lg">
                    <div class="login-header">
                        <img src="<?= $base_url; ?>assets/img/pmd.png" alt="Logo PMD">
                        <h2>Aplikasi Inventaris</h2>
                        <p>Dinas PMD Kabupaten Lamongan</p>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-block text-center my-auto">
                            <img src="<?= $base_url; ?>assets/img/icon.png" class="login-image">
                        </div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <?php if (isset($_SESSION['error'])) : ?>
                                    <div class="alert alert-danger">
                                        <?= $_SESSION['error']; ?>
                                    </div>
                                <?php endif; unset($_SESSION['error']); ?>
                                <div class="text-center mb-4">
                                    <h4 class="text-gray-900"><b>Selamat Datang</b></h4>
                                    <p>Silakan login untuk melanjutkan</p>
                                </div>
                                <form class="user" method="post" action="">
                                    <div class="form-group">
                                        <input type="text" name="username" class="form-control form-control-user" placeholder="Masukkan username" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password" class="form-control form-control-user" placeholder="Masukkan password" required>
                                    </div>
                                    <div class="form-group">
                                        <select name="level" class="form-control" required>
                                            <option value="">Pilih Akses Level</option>
                                            <option value="user">Staff Pegawai</option>
                                            <option value="admin">Administrator</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block btn-login" name="cek_login"><b>Login</b></button>
                                </form>
                                <hr>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= $base_url; ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?= $base_url; ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $base_url; ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="<?= $base_url; ?>assets/js/sb-admin-2.min.js"></script>
</body>
</html>
