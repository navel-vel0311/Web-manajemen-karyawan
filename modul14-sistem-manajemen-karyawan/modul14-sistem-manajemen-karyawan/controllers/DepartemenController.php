<?php
require_once __DIR__ . "/../models/Departemen.php";

class DepartemenController {
    private Departemen $departemen;

    public function __construct(mysqli $conn) {
        $this->departemen = new Departemen($conn);
    }

    public function tampil(): mysqli_result { return $this->departemen->tampil(); }
    public function tambah(string $nama): bool { return $this->departemen->tambah($nama); }
    public function ubah(int $id, string $nama): bool { return $this->departemen->ubah($id, $nama); }
    public function hapus(int $id): bool { return $this->departemen->hapus($id); }
    public function cari(int $id): ?array { return $this->departemen->cari($id); }
}
