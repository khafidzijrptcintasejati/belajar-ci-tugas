<?php
session_start();
include "koneksi.php";

// kalau sudah login, langsung ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");

    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);

        if (password_verify($password, $data['password'])) {
            $_SESSION['username'] = $data['username'];
            $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
            header("Location: dashboard.php");
            exit();
        } else {
            $pesan_error = "Password yang anda masukkan salah.";
        }
    } else {
        $pesan_error = "Username tidak ditemukan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="halaman-login">

    <div class="login-screen">

        <div class="login-aside">
            <svg class="brand-mark-lg" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="17" stroke="currentColor" stroke-width="1.4"/>
                <path d="M9 19c2.5-4 5-4 7.5 0s5 4 7.5 0 5-4 7.5 0" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                <path d="M9 25c2.5-4 5-4 7.5 0s5 4 7.5 0 5-4 7.5 0" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" opacity="0.55"/>
            </svg>
            <h1 class="brand-name-lg">Laundrykan</h1>
            <p class="login-tagline">Sistem pengelolaan jenis layanan laundry — kelola harga, kategori, dan estimasi pengerjaan dalam satu tempat yang rapi dan mudah dipantau.</p>
        </div>

        <div class="login-form-panel">
            <div class="login-box">
                <span class="eyebrow">Masuk ke akun</span>
                <h2>Selamat Datang</h2>
                <p class="login-sub">Masuk untuk mengelola data layanan laundry Anda.</p>

                <?php if ($pesan_error != "") { ?>
                    <div class="pesan-error"><?php echo $pesan_error; ?></div>
                <?php } ?>

                <form method="POST" action="login.php">
                    <label>Username</label>
                    <input type="text" name="username" required autofocus>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                </form>

                <p class="info-login">Akun default — admin / admin123</p>
            </div>
        </div>

    </div>

</body>
</html>
