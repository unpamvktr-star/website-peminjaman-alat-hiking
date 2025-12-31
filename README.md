# Website Peminjaman Alat Hiking

## Deskripsi Aplikasi
Website Peminjaman Alat Hiking merupakan aplikasi berbasis web yang dikembangkan untuk memudahkan proses peminjaman perlengkapan hiking secara online. Sistem ini memungkinkan pengguna melakukan registrasi dan login, melihat daftar alat hiking, menambahkan alat ke dalam keranjang peminjaman, memperoleh rekomendasi alat, hingga melakukan proses checkout. Selain itu, tersedia halaman admin untuk mengelola data yang berkaitan dengan sistem peminjaman.

![alt text](?raw=true)

Aplikasi ini dibangun menggunakan PHP Native dan MySQL serta dijalankan pada web server lokal menggunakan XAMPP. Website ini dibuat sebagai bagian dari tugas perkuliahan untuk mengimplementasikan konsep pemrograman web berbasis database.

----------------------------------------------------------------

## Tujuan Pembuatan
1. Mengimplementasikan konsep pemrograman web menggunakan PHP dan MySQL
2. Menerapkan sistem peminjaman alat secara terkomputerisasi
3. Mengelola hak akses pengguna dan admin
4. Menjadi media pembelajaran dalam pengembangan aplikasi web

----------------------------------------------------------------

## Fitur Aplikasi
- Registrasi dan login pengguna
- Manajemen sesi login dan logout
- Menampilkan daftar alat hiking
- Sistem keranjang peminjaman (cart)
- Proses checkout peminjaman
- Rekomendasi alat hiking
- Upload data pendukung
- Dashboard admin

----------------------------------------------------------------

## Teknologi yang Digunakan
- PHP Native
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP (Apache dan MySQL)

----------------------------------------------------------------

## Struktur Website
peminjamanalathiking/
│
├── admin/                   : halaman dan fitur admin
├── assets/                  : file CSS, JavaScript, dan gambar
├── db/                      : file database
├── uploads/                 : penyimpanan file upload
├── screenshots/             : screenshot tampilan website
│
├── index.php                : halaman utama
├── login.php                : halaman login
├── register.php             : halaman registrasi
├── logout.php               : proses logout
├── cart.php                 : keranjang peminjaman
├── checkout.php             : proses checkout
├── recommendations.php      : rekomendasi alat hiking
├── config.php               : konfigurasi koneksi database
└── README.md                : dokumentasi proyek

----------------------------------------------------------------

## Cara Menjalankan Aplikasi
1. Install XAMPP
2. Jalankan Apache dan MySQL
3. Salin folder peminjamanalathiking ke direktori htdocs
4. Import database melalui phpMyAdmin
5. Akses aplikasi melalui browser dengan alamat:
   http://localhost/peminjamanalathiking/

----------------------------------------------------------------

## Tampilan Aplikasi
Login        : screenshots/login.png
Dashboard    : screenshots/dashboard.png
Keranjang    : screenshots/cart.png

----------------------------------------------------------------

## Informasi Pengembang
Nama          : Shalihah Bulan Cinta
Program Studi : Teknik Informatika
Universitas   : Universitas Pamulang

----------------------------------------------------------------

## Checklist Pengumpulan Tugas
- Repository bersifat public
- README.md tersedia dan rapi
- Struktur folder jelas
- Aplikasi dapat dijalankan di localhost
- Screenshot tampilan aplikasi disertakan
- Tidak terdapat file sensitif (password atau credential)

----------------------------------------------------------------

## Penutup
Website Peminjaman Alat Hiking ini diharapkan dapat menjadi sarana pembelajaran dalam memahami pengembangan aplikasi web berbasis PHP dan MySQL serta dapat dikembangkan lebih lanjut sesuai dengan kebutuhan di masa mendatang.
