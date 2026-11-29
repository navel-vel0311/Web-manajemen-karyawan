<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Karyawan</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container form-container">
<h2>Edit Karyawan</h2>
<form method="post" action="index.php">
    <input type="hidden" name="id_karyawan" value="<?= (int)$row['id_karyawan']; ?>">
    <label>Nama Karyawan</label><input type="text" name="nama" maxlength="100" value="<?= h($row['nama']); ?>" required>
    <label>Jabatan</label><input type="text" name="jabatan" maxlength="100" value="<?= h($row['jabatan']); ?>" required>
    <label>Email</label><input type="email" name="email" maxlength="150" value="<?= h($row['email']); ?>" required>
    <label>Departemen</label>
    <select name="id_departemen" required>
        <?php while ($dept = $departemen->fetch_assoc()): ?>
            <option value="<?= (int)$dept['id_departemen']; ?>" <?= ((int)$dept['id_departemen'] === (int)$row['id_departemen']) ? 'selected' : ''; ?>><?= h($dept['nama_departemen']); ?></option>
        <?php endwhile; ?>
    </select>
    <div class="form-actions"><button type="submit" name="updateKaryawan">Simpan Perubahan</button><a class="btn-kembali" href="index.php?menu=karyawan">Kembali</a></div>
</form></main></body></html>
