<?php
require_once __DIR__ . "/../models/Karyawan.php";

class KaryawanController {
    private Karyawan $karyawan;

    public function __construct(mysqli $conn) {
        $this->karyawan = new Karyawan($conn);
    }

    public function tampil(): mysqli_result { return $this->karyawan->tampil(); }
    public function tampilDepartemen(): mysqli_result { return $this->karyawan->tampilDepartemen(); }
    public function tambah(string $nama, string $jabatan, string $email, int $id_dept): bool {
        return $this->karyawan->tambah($nama, $jabatan, $email, $id_dept);
    }
    public function ubah(int $id, string $nama, string $jabatan, string $email, int $id_dept): bool {
        return $this->karyawan->ubah($id, $nama, $jabatan, $email, $id_dept);
    }
    public function hapus(int $id): bool { return $this->karyawan->hapus($id); }
    public function cari(int $id): ?array { return $this->karyawan->cari($id); }
}
