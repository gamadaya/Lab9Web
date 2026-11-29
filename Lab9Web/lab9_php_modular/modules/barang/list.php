<?php
$result = mysqli_query($conn, 'SELECT * FROM data_barang ORDER BY id_barang');
?>
<section>
    <h2>Data Barang</h2>
    <p><a href="index.php?page=barang/add">Tambah Barang</a></p>
    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="assets/img/<?= e(basename($row['gambar'])); ?>" alt="<?= e($row['nama']); ?>">
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= e($row['nama']); ?>
                    </td>
                    <td>
                        <?= e($row['kategori']); ?>
                    </td>
                    <td>
                        <?= e(formatRupiah((float) $row['harga_beli'])); ?>
                    </td>
                    <td>
                        <?= e(formatRupiah((float) $row['harga_jual'])); ?>
                    </td>
                    <td>
                        <?= e($row['stok']); ?>
                    </td>
                    <td>
                        <a href="index.php?page=barang/edit&id=<?= (int) $row['id_barang']; ?>">Ubah</a>
                        <form method="post" action="index.php?page=barang/delete" style="display:inline"
                            onsubmit="return confirm('Hapus barang ini?');">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()); ?>">
                            <input type="hidden" name="id" value="<?= (int) $row['id_barang']; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Belum ada data</td>
            </tr>
        <?php endif; ?>
    </table>
</section>