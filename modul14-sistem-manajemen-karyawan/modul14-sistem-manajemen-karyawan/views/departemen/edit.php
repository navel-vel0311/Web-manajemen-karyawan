<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Departemen</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container form-container">
<h2>Edit Departemen</h2>
<form method="post" action="index.php">
    <input type="hidden" name="id_departemen" value="<?= (int)$row['id_departemen']; ?>">
    <label>Nama Departemen</label>
    <input type="text" name="nama_departemen" maxlength="100" value="<?= h($row['nama_departemen']); ?>" required>
    <div class="form-actions"><button type="submit" name="updateDepartemen">Simpan Perubahan</button><a class="btn-kembali" href="index.php?menu=departemen">Kembali</a></div>
</form></main></body></html>
