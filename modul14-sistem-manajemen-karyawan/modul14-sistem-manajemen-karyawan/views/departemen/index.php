<h2>Data Departemen</h2>
<p><a class="btn-tambah" href="index.php?tambahDepartemen=1">+ Tambah Data</a></p>
<table>
    <thead><tr><th>ID</th><th>Nama Departemen</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($data->num_rows === 0): ?>
        <tr><td colspan="3">Belum ada data departemen.</td></tr>
    <?php else: ?>
        <?php while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= h($row["id_departemen"]); ?></td>
            <td><?= h($row["nama_departemen"]); ?></td>
            <td>
                <a href="index.php?editDepartemen=<?= (int)$row["id_departemen"]; ?>">Edit</a> |
                <a class="hapus" onclick="return confirm('Hapus departemen ini? Data karyawan pada departemen ini juga akan terhapus.')" href="index.php?hapusDepartemen=<?= (int)$row["id_departemen"]; ?>">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
    </tbody>
</table>
