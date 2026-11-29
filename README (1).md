# Aplikasi Manajemen Karyawan

Ini tugas praktikum Pemrograman Sisi Back-End (Modul 14) di UTDI. Aplikasinya dipakai untuk mengelola data departemen dan karyawan, dibuat dengan PHP dan MySQL.

Data departemen dan karyawan bisa ditambah, dilihat, diubah, dan dihapus. Satu departemen bisa punya banyak karyawan, jadi dua tabelnya dihubungkan lewat `id_departemen`. Di daftar karyawan, kolom departemen menampilkan namanya (misalnya "IT Support"), bukan angka ID, karena datanya diambil dengan INNER JOIN. Sebelum data dihapus, browser menampilkan konfirmasi dulu.

Kodenya saya pisah jadi model, controller, dan view supaya lebih mudah dibaca:

```
index.php          halaman utama dan pengatur menu
config/            koneksi.php (koneksi ke database)
models/            class Departemen dan Karyawan
controllers/       DepartemenController dan KaryawanController
views/             tampilan departemen dan karyawan
assets/            style.css
```

Database yang dipakai bernama `db_karyawan`, berisi tabel `departemen` dan `karyawan`.

## Cara menjalankan

1. Nyalakan Apache dan MySQL di XAMPP.
2. Salin folder proyek ke `htdocs`, misalnya `htdocs/modul14`.
3. Buat database `db_karyawan` di phpMyAdmin, lalu impor file `.sql` di repository ini.
4. Buka `http://localhost/modul14` di browser.

## Hasil uji coba

Saya mencoba tiap fitur lewat browser: menambah karyawan (Ahmad Fauz, Web Developer, departemen IT Support), mengubah jabatannya menjadi Senior Developer, lalu menghapus data karyawan (Citra) dengan konfirmasi dulu. Gambarnya diambil dari laporan praktikum, jadi ukurannya kecil.

![Hasil uji coba](hasil-uji-coba.png)

## Catatan

Ini masih tugas latihan. Query-nya masih ditulis langsung di kode dan belum memakai prepared statement, jadi itu yang ingin saya perbaiki kalau proyek ini dikembangkan lagi.
