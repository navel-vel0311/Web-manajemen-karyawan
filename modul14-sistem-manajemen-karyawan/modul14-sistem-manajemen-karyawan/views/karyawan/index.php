<h2>Data Karyawan</h2>
<p><a class="btn-tambah" href="index.php?tambahKaryawan=1">+ Tambah Data</a></p>
<table>
    <thead><tr><th>Nama</th><th>Jabatan</th><th>Email</th><th>Departemen</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($data->num_rows === 0): ?>
        <tr><td colspan="5">Belum ada data karyawan.</td></tr>
    <?php else: ?>
        <?php while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= h($row["nama"]); ?></td>
            <td><?= h($row["jabatan"]); ?></td>
            <td><?= h($row["email"]); ?></td>
            <td><?= h($row["nama_departemen"]); ?></td>
            <td>
                <a href="index.php?editKaryawan=<?= (int)$row["id_karyawan"]; ?>">Edit</a> |
                <a class="hapus" onclick="return confirm('Hapus data karyawan ini?')" href="index.php?hapusKaryawan=<?= (int)$row["id_karyawan"]; ?>">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
    </tbody>
</table>
