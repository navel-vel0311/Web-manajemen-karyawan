<?php
class Karyawan {
    private mysqli $koneksi;

    public function __construct(mysqli $conn) {
        $this->koneksi = $conn;
    }

    public function tampil(): mysqli_result {
        $sql = "SELECT karyawan.*, departemen.nama_departemen
                FROM karyawan
                INNER JOIN departemen
                    ON karyawan.id_departemen = departemen.id_departemen
                ORDER BY karyawan.nama";
        return $this->koneksi->query($sql);
    }

    public function tampilDepartemen(): mysqli_result {
        return $this->koneksi->query(
            "SELECT * FROM departemen ORDER BY nama_departemen"
        );
    }

    public function tambah(string $nama, string $jabatan, string $email, int $id_departemen): bool {
        $stmt = $this->koneksi->prepare(
            "INSERT INTO karyawan (nama, jabatan, email, id_departemen)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("sssi", $nama, $jabatan, $email, $id_departemen);
        return $stmt->execute();
    }

    public function ubah(int $id, string $nama, string $jabatan, string $email, int $id_departemen): bool {
        $stmt = $this->koneksi->prepare(
            "UPDATE karyawan
             SET nama = ?, jabatan = ?, email = ?, id_departemen = ?
             WHERE id_karyawan = ?"
        );
        $stmt->bind_param("sssii", $nama, $jabatan, $email, $id_departemen, $id);
        return $stmt->execute();
    }

    public function hapus(int $id): bool {
        $stmt = $this->koneksi->prepare(
            "DELETE FROM karyawan WHERE id_karyawan = ?"
        );
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function cari(int $id): ?array {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM karyawan WHERE id_karyawan = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }
}
