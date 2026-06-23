<?php
include "cek_session.php";
include "koneksi.php";

$total_layanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jenis_layanan"))['total'];
$harga_tertinggi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT MAX(harga) as maks FROM jenis_layanan"))['maks'];
$harga_terendah = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT MIN(harga) as min FROM jenis_layanan"))['min'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Dashboard</span>
                    <h1>Dashboard</h1>
                </div>
            </header>

            <div class="page-body">
                <p class="intro-text">Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>. Berikut ringkasan data jenis layanan Laundrykan saat ini.</p>

                <div class="kartu-ringkasan" style="margin-top: 24px;">
                    <div class="kartu">
                        <h3>Total Jenis Layanan</h3>
                        <p class="angka"><?php echo $total_layanan; ?></p>
                    </div>
                    <div class="kartu">
                        <h3>Harga Tertinggi</h3>
                        <p class="angka">Rp <?php echo number_format($harga_tertinggi, 0, ',', '.'); ?></p>
                    </div>
                    <div class="kartu">
                        <h3>Harga Terendah</h3>
                        <p class="angka">Rp <?php echo number_format($harga_terendah, 0, ',', '.'); ?></p>
                    </div>
                </div>

                <div class="tautan-bawah">
                    Untuk menambah, mengubah, atau menghapus jenis layanan, silakan buka menu <a href="layanan.php">Data Layanan</a>.
                </div>
            </div>
        </main>
    </div>

</body>
</html>
