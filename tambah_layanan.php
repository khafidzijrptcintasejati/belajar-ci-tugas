<?php
include "cek_session.php";
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_layanan = mysqli_real_escape_string($koneksi, $_POST['nama_layanan']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga = $_POST['harga'];
    $satuan = $_POST['satuan'];
    $estimasi = mysqli_real_escape_string($koneksi, $_POST['estimasi']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $simpan = "INSERT INTO jenis_layanan (nama_layanan, kategori, harga, satuan, estimasi, keterangan)
               VALUES ('$nama_layanan', '$kategori', '$harga', '$satuan', '$estimasi', '$keterangan')";

    mysqli_query($koneksi, $simpan);

    header("Location: layanan.php?status=tambah");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Layanan — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Data Layanan</span>
                    <h1>Tambah Jenis Layanan</h1>
                </div>
            </header>

            <div class="page-body">
                <form method="POST" action="tambah_layanan.php" class="form-data">
                    <label>Nama Layanan</label>
                    <input type="text" name="nama_layanan" placeholder="Contoh: Cuci Reguler" required>

                    <label>Kategori</label>
                    <input type="text" name="kategori" placeholder="Contoh: Cuci Kering" required>

                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" min="0" step="500" required>

                    <label>Satuan</label>
                    <select name="satuan" required>
                        <option value="per kg">per kg</option>
                        <option value="per pcs">per pcs</option>
                        <option value="per set">per set</option>
                    </select>

                    <label>Estimasi Pengerjaan</label>
                    <input type="text" name="estimasi" placeholder="Contoh: 2 hari / 6 jam" required>

                    <label>Keterangan</label>
                    <textarea name="keterangan" rows="3" placeholder="Catatan tambahan tentang layanan ini"></textarea>

                    <div class="aksi-form">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="layanan.php" class="btn btn-batal">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
