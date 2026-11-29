<?php
class Departemen {
    private mysqli $koneksi;

    public function __construct(mysqli $conn) {
        $this->koneksi = $conn;
    }

    public function tampil(): mysqli_result {
        return $this->koneksi->query(
            "SELECT * FROM departemen ORDER BY nama_departemen"
        );
    }

    public function tambah(string $nama_departemen): bool {
        $stmt = $this->koneksi->prepare(
            "INSERT INTO departemen (nama_departemen) VALUES (?)"
        );
        $stmt->bind_param("s", $nama_departemen);
        return $stmt->execute();
    }

    public function ubah(int $id_departemen, string $nama_departemen): bool {
        $stmt = $this->koneksi->prepare(
            "UPDATE departemen SET nama_departemen = ? WHERE id_departemen = ?"
        );
        $stmt->bind_param("si", $nama_departemen, $id_departemen);
        return $stmt->execute();
    }

    public function hapus(int $id_departemen): bool {
        $stmt = $this->koneksi->prepare(
            "DELETE FROM departemen WHERE id_departemen = ?"
        );
        $stmt->bind_param("i", $id_departemen);
        return $stmt->execute();
    }

    public function cari(int $id_departemen): ?array {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM departemen WHERE id_departemen = ?"
        );
        $stmt->bind_param("i", $id_departemen);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }
}
