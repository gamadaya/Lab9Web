<?php
$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, 'SELECT * FROM data_barang WHERE id_barang = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    http_response_code(404);
    echo '<section><h2>Data tidak ditemukan</h2><a href="index.php?page=barang/list">Kembali</a></section>';
    return;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();

    $nama = postString('nama');
    $kategori = postString('kategori');
    $harga_jual = postString('harga_jual');
    $harga_beli = postString('harga_beli');
    $stok = postString('stok');

    if ($nama === '')
        $errors[] = 'Nama barang wajib diisi.';
    if (!in_array($kategori, daftarKategori(), true))
        $errors[] = 'Kategori tidak valid.';
    if (!is_numeric($harga_jual) || $harga_jual < 0)
        $errors[] = 'Harga jual harus berupa angka.';
    if (!is_numeric($harga_beli) || $harga_beli < 0)
        $errors[] = 'Harga beli harus berupa angka.';
    if (!ctype_digit($stok))
        $errors[] = 'Stok harus berupa bilangan bulat.';

    if (!$errors) {
        $gambar = uploadGambar($_FILES['file_gambar'] ?? []);   // null = pakai gambar lama
        $hj = (float) $harga_jual;
        $hb = (float) $harga_beli;
        $st = (int) $stok;

        $stmt = mysqli_prepare(
            $conn,
            'UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?,
             gambar = COALESCE(?, gambar) WHERE id_barang = ?'
        );
        mysqli_stmt_bind_param($stmt, 'ssddisi', $nama, $kategori, $hj, $hb, $st, $gambar, $id);

        if (mysqli_stmt_execute($stmt)) {
            setFlash('sukses', 'Barang berhasil diubah.');
            header('Location: index.php?page=barang/list');
            exit;
        }
        $errors[] = 'Gagal mengubah data.';
    }

    // Tampilkan kembali isian terakhir jika ada error
    $data['nama'] = $nama;
    $data['kategori'] = $kategori;
    $data['harga_jual'] = $harga_jual;
    $data['harga_beli'] = $harga_beli;
    $data['stok'] = $stok;
}
?>
<section>
    <h2>Ubah Barang</h2>
    <?php foreach ($errors as $pesan): ?>
        <p class="error">
            <?= e($pesan); ?>
        </p>
    <?php endforeach; ?>

    <form method="post" action="index.php?page=barang/edit&id=<?= (int) $data['id_barang']; ?>"
        enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()); ?>">
        <input type="hidden" name="id" value="<?= (int) $data['id_barang']; ?>">
        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="<?= e($data['nama']); ?>">
        </div>
        <div class="input">
            <label>Kategori</label>
            <select name="kategori">
                <?php foreach (daftarKategori() as $kat): ?>
                    <option value="<?= e($kat); ?>" <?= $kat === $data['kategori'] ? 'selected' : ''; ?>>
                        <?= e($kat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input">
            <label>Harga Jual</label>
            <input type="text" name="harga_jual" value="<?= e($data['harga_jual']); ?>">
        </div>
        <div class="input">
            <label>Harga Beli</label>
            <input type="text" name="harga_beli" value="<?= e($data['harga_beli']); ?>">
        </div>
        <div class="input">
            <label>Stok</label>
            <input type="text" name="stok" value="<?= e($data['stok']); ?>">
        </div>
        <div class="input">
            <label>File Gambar</label>
            <input type="file" name="file_gambar">
        </div>
        <button type="submit">Simpan</button>
    </form>
</section>