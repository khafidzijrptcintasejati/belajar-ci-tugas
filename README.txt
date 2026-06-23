CARA MENJALANKAN PROJECT
=========================

1. Pastikan XAMPP atau Laragon sudah terinstall dan MySQL/Apache sudah running.

2. Copy folder "laundry-app" ke dalam:
   - XAMPP : htdocs/laundry-app
   - Laragon : www/laundry-app

3. Buka phpMyAdmin (http://localhost/phpmyadmin), buat database baru
   atau langsung import file "database.sql" yang sudah disediakan
   (ini akan otomatis membuat database db_laundry beserta tabelnya).

4. Buka browser, akses:
   http://localhost/laundry-app/

5. Login dengan akun default:
   Username : admin
   Password : admin123

STRUKTUR FILE
=============
koneksi.php        -> koneksi ke database
cek_session.php     -> proteksi halaman, redirect ke login jika belum login
login.php          -> halaman login admin (Laundrykan)
logout.php         -> proses logout
sidebar.php        -> menu navigasi sidebar (di-include di halaman lain)
dashboard.php      -> halaman utama setelah login
layanan.php        -> daftar jenis layanan + hapus + cari
tambah_layanan.php -> form tambah data
edit_layanan.php   -> form edit data
css/style.css      -> file styling
database.sql       -> struktur tabel + data contoh

CATATAN
=======
- Kalau koneksi database error, cek dulu nama database, user, dan password
  di file koneksi.php (defaultnya host=localhost, user=root, password kosong).
- Password admin di database sudah dalam bentuk hash (bcrypt), jadi kalau mau
  ganti/tambah admin baru sebaiknya pakai password_hash() di PHP, jangan
  diketik manual sebagai teks biasa.
