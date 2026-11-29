<?php
require_once __DIR__ . "/config/koneksi.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/controllers/DepartemenController.php";
require_once __DIR__ . "/controllers/KaryawanController.php";

$connDepartemen = new DepartemenController($conn);
$connKaryawan = new KaryawanController($conn);

/* ===================== AKSI POST: SIMPAN & UPDATE ===================== */
if (isset($_POST["simpanDepartemen"])) {
    $nama = trim($_POST["nama_departemen"] ?? "");
    if ($nama !== "") {
        $connDepartemen->tambah($nama);
    }
    redirect("index.php?menu=departemen");
}

if (isset($_POST["updateDepartemen"])) {
    $id = (int)($_POST["id_departemen"] ?? 0);
    $nama = trim($_POST["nama_departemen"] ?? "");
    if ($id > 0 && $nama !== "") {
        $connDepartemen->ubah($id, $nama);
    }
    redirect("index.php?menu=departemen");
}

if (isset($_POST["simpanKaryawan"])) {
    $nama = trim($_POST["nama"] ?? "");
    $jabatan = trim($_POST["jabatan"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $idDept = (int)($_POST["id_departemen"] ?? 0);
    if ($nama !== "" && $jabatan !== "" && filter_var($email, FILTER_VALIDATE_EMAIL) && $idDept > 0) {
        $connKaryawan->tambah($nama, $jabatan, $email, $idDept);
    }
    redirect("index.php?menu=karyawan");
}

if (isset($_POST["updateKaryawan"])) {
    $id = (int)($_POST["id_karyawan"] ?? 0);
    $nama = trim($_POST["nama"] ?? "");
    $jabatan = trim($_POST["jabatan"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $idDept = (int)($_POST["id_departemen"] ?? 0);
    if ($id > 0 && $nama !== "" && $jabatan !== "" && filter_var($email, FILTER_VALIDATE_EMAIL) && $idDept > 0) {
        $connKaryawan->ubah($id, $nama, $jabatan, $email, $idDept);
    }
    redirect("index.php?menu=karyawan");
}

/* ===================== AKSI GET: HAPUS & FORM ===================== */
if (isset($_GET["hapusDepartemen"])) {
    $connDepartemen->hapus((int)$_GET["hapusDepartemen"]);
    redirect("index.php?menu=departemen");
}
if (isset($_GET["hapusKaryawan"])) {
    $connKaryawan->hapus((int)$_GET["hapusKaryawan"]);
    redirect("index.php?menu=karyawan");
}
if (isset($_GET["tambahDepartemen"])) {
    require __DIR__ . "/views/departemen/tambah.php";
    exit;
}
if (isset($_GET["tambahKaryawan"])) {
    $departemen = $connKaryawan->tampilDepartemen();
    require __DIR__ . "/views/karyawan/tambah.php";
    exit;
}
if (isset($_GET["editDepartemen"])) {
    $row = $connDepartemen->cari((int)$_GET["editDepartemen"]);
    if (!$row) { redirect("index.php?menu=departemen"); }
    require __DIR__ . "/views/departemen/edit.php";
    exit;
}
if (isset($_GET["editKaryawan"])) {
    $row = $connKaryawan->cari((int)$_GET["editKaryawan"]);
    if (!$row) { redirect("index.php?menu=karyawan"); }
    $departemen = $connKaryawan->tampilDepartemen();
    require __DIR__ . "/views/karyawan/edit.php";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen Karyawan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="menu-nav">
        <h1>Sistem Manajemen Karyawan</h1>
        <a href="index.php">Home</a>
        <a href="index.php?menu=departemen">Data Departemen</a>
        <a href="index.php?menu=karyawan">Data Karyawan</a>
    </nav>

    <main class="container">
        <?php
        $menu = $_GET["menu"] ?? "";
        if ($menu === "departemen") {
            $data = $connDepartemen->tampil();
            require __DIR__ . "/views/departemen/index.php";
        } elseif ($menu === "karyawan") {
            $data = $connKaryawan->tampil();
            require __DIR__ . "/views/karyawan/index.php";
        } else {
            ?>
            <section class="welcome">
                <h2>Selamat Datang</h2>
                <p>Modul Praktikum 14 - CRUD Berbasis OOP &amp; Struktur Modular Menggunakan Relasi One-to-Many.</p>
                <p>Gunakan menu di atas untuk mengelola data departemen dan karyawan.</p>
            </section>
            <?php
        }
        ?>
    </main>
</body>
</html>
