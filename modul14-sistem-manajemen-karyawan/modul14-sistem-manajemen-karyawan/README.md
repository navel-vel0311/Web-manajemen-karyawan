# Sistem Manajemen Karyawan — Praktikum Modul 14

Aplikasi PHP Native dan MySQL untuk mengelola data departemen dan karyawan. Struktur program mengikuti pemisahan MVC sederhana, OOP, CRUD, dan relasi One-to-Many sesuai laporan Praktikum Modul 14.

## Fitur
- CRUD data departemen.
- CRUD data karyawan.
- Dropdown departemen pada form tambah/edit karyawan.
- Relasi satu departemen memiliki banyak karyawan.
- Daftar karyawan menggunakan `INNER JOIN` untuk menampilkan nama departemen.
- Struktur modular: `models`, `controllers`, `views`, `config`, dan `assets`.

## Struktur folder

```text
modul14-sistem-manajemen-karyawan/
├── assets/
│   └── style.css
├── config/
│   └── koneksi.php
├── controllers/
│   ├── DepartemenController.php
│   └── KaryawanController.php
├── database/
│   └── db_karyawan.sql
├── includes/
│   └── functions.php
├── models/
│   ├── Departemen.php
│   └── Karyawan.php
├── views/
│   ├── departemen/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── edit.php
│   └── karyawan/
│       ├── index.php
│       ├── tambah.php
│       └── edit.php
└── index.php
```

## Cara menjalankan di XAMPP
1. Ekstrak folder `modul14-sistem-manajemen-karyawan` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, lalu impor file `database/db_karyawan.sql`.
5. Pastikan konfigurasi database di `config/koneksi.php` sesuai dengan MySQL lokal. Default XAMPP: user `root`, password kosong.
6. Buka `http://localhost/modul14-sistem-manajemen-karyawan/`.

## Teknologi
- PHP Native (disarankan PHP 8.0+)
- MySQL / MariaDB
- HTML dan CSS

## Catatan
- File SQL membuat database `db_karyawan`, tabel `departemen`, tabel `karyawan`, dan data awal untuk pengujian.
- Relasi `karyawan.id_departemen` mengacu ke `departemen.id_departemen`.
- Query data karyawan memakai `INNER JOIN`, sesuai materi modul.
- Query tulis menggunakan prepared statement agar input tidak langsung digabungkan ke SQL.
