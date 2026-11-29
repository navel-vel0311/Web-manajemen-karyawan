<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Karyawan</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container form-container">
<h2>Tambah Karyawan</h2>
<form method="post" action="index.php">
    <label>Nama Karyawan</label><input type="text" name="nama" maxlength="100" required>
    <label>Jabatan</label><input type="text" name="jabatan" maxlength="100" required>
    <label>Email</label><input type="email" name="email" maxlength="150" required>
    <label>Departemen</label>
    <select name="id_departemen" required>
        <option value="">-- Pilih Departemen --</option>
        <?php while ($dept = $departemen->fetch_assoc()): ?>
            <option value="<?= (int)$dept['id_departemen']; ?>"><?= h($dept['nama_departemen']); ?></option>
        <?php endwhile; ?>
    </select>
    <div class="form-actions"><button type="submit" name="simpanKaryawan">Simpan</button><a class="btn-kembali" href="index.php?menu=karyawan">Kembali</a></div>
</form></main></body></html>
