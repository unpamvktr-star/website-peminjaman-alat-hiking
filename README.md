# Website Peminjaman Alat Hiking

## Deskripsi Aplikasi
Website Peminjaman Alat Hiking merupakan aplikasi berbasis web yang dikembangkan untuk memudahkan proses peminjaman perlengkapan hiking secara online. Sistem ini memungkinkan pengguna melakukan registrasi dan login, melihat daftar alat hiking, menambahkan alat ke dalam keranjang peminjaman, memperoleh rekomendasi alat, hingga melakukan proses checkout. Selain itu, tersedia halaman admin untuk mengelola data yang berkaitan dengan sistem peminjaman.

Aplikasi ini dibangun menggunakan PHP Native dan MySQL serta dijalankan pada web server lokal menggunakan XAMPP. Website ini dibuat sebagai bagian dari tugas perkuliahan untuk mengimplementasikan konsep pemrograman web berbasis database.

================================================================

## Tujuan Pembuatan
1. Mengimplementasikan konsep pemrograman web menggunakan PHP dan MySQL
2. Menerapkan sistem peminjaman alat secara terkomputerisasi
3. Mengelola hak akses pengguna dan admin
4. Menjadi media pembelajaran dalam pengembangan aplikasi web

================================================================

## Fitur Aplikasi
- Registrasi dan login pengguna
- Manajemen sesi login dan logout
- Menampilkan daftar alat hiking
- Sistem keranjang peminjaman (cart)
- Proses checkout peminjaman
- Rekomendasi alat hiking
- Upload data pendukung
- Dashboard admin

================================================================

## Teknologi yang Digunakan
- PHP Native
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP (Apache dan MySQL)

================================================================

## Struktur Website

peminjamanalathiking  
├── admin  
│   ├── index.php  
│   ├── login.php  
│   └── logout.php  
│  
├── assets  
│   ├── css  
│   │   └── style.css  
│   ├── js  
│   │   └── script.js  
│   └── img  
│       └── images.png  
│  
├── db  
│   └── database.sql  
│  
├── uploads  
│   └── (file upload pengguna)  
│  
├── screenshots  
│   ├── login.png  
│   ├── dashboard.png  
│   └── cart.png  
│  
├── index.php  
├── login.php  
├── register.php  
├── logout.php  
├── cart.php  
├── checkout.php  
├── recommendations.php  
├── config.php  
└── README.md  

================================================================

## Cara Menjalankan Aplikasi
1. Install XAMPP
2. Jalankan Apache dan MySQL
3. Salin folder peminjamanalathiking ke dalam direktori htdocs
4. Import database melalui phpMyAdmin
5. Akses aplikasi melalui browser:
   http://localhost/peminjamanalathiking/

================================================================

## Informasi Pengembang
Nama          : Shalihah Bulan Cinta  
Program Studi : Teknik Informatika  
Universitas   : Universitas Pamulang  

================================================================

## Checklist Pengumpulan Tugas
- Repository bersifat public
- README.md tersedia dan rapi
- Struktur folder jelas dan konsisten
- Aplikasi dapat dijalankan di localhost
- Screenshot tampilan aplikasi disertakan
- Tidak terdapat file sensitif (password atau credential)

================================================================

## Penutup
Website Peminjaman Alat Hiking ini diharapkan dapat menjadi sarana pembelajaran dalam memahami pengembangan aplikasi web berbasis PHP dan MySQL serta dapat dikembangkan lebih lanjut sesuai dengan kebutuhan di masa mendatang.
