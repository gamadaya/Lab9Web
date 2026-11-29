<?php
$errors = [];
$input = ['nama' => '', 'kategori' => 'Komputer', 'harga_jual' => '', 'harga_beli' => '', 'stok' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();

    foreach ($input as $kunci => $default) {
        $input[$kunci] = postString($kunci);
    }

    if ($input['nama'] === '')
        $errors[] = 'Nama barang wajib diisi.';
    if (!in_array($input['kategori'], daftarKategori(), true))
        $errors[] = 'Kategori tidak valid.';
    if (!is_numeric($input['harga_jual']) || $input['harga_jual'] < 0)
        $errors[] = 'Harga jual harus berupa angka.';
    if (!is_numeric($input['harga_beli']) || $input['harga_beli'] < 0)
        $errors[] = 'Harga beli harus berupa angka.';
    if (!ctype_digit($input['stok']))
        $errors[] = 'Stok harus berupa bilangan bulat.';

    if (!$errors) {
        $gambar = uploadGambar($_FILES['file_gambar'] ?? []);
        $harga_jual = (float) $input['harga_jual'];
        $harga_beli = (float) $input['harga_beli'];
        $stok = (int) $input['stok'];

        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $stmt,
            'ssddis',
            $input['nama'],
            $input['kategori'],
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        if (mysqli_stmt_execute($stmt)) {
            setFlash('sukses', 'Barang berhasil ditambahkan.');
            header('Location: index.php?page=barang/list');
            exit;
        }
        $errors[] = 'Gagal menyimpan data.';
    }
}
?>
<section>
    <h2>Tambah Barang</h2>
    <?php foreach ($errors as $pesan): ?>
        <p class="error">
            <?= e($pesan); ?>
        </p>
    <?php endforeach; ?>

    <form method="post" action="index.php?page=barang/add" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()); ?>">
        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="<?= e($input['nama']); ?>">
        </div>
        <div class="input">
            <label>Kategori</label>
            <select name="kategori">
                <?php foreach (daftarKategori() as $kat): ?>
                    <option value="<?= e($kat); ?>" <?= $kat === $input['kategori'] ? 'selected' : ''; ?>>
                        <?= e($kat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input">
            <label>Harga Jual</label>
            <input type="text" name="harga_jual" value="<?= e($input['harga_jual']); ?>">
        </div>
        <div class="input">
            <label>Harga Beli</label>
            <input type="text" name="harga_beli" value="<?= e($input['harga_beli']); ?>">
        </div>
        <div class="input">
            <label>Stok</label>
            <input type="text" name="stok" value="<?= e($input['stok']); ?>">
        </div>
        <div class="input">
            <label>File Gambar</label>
            <input type="file" name="file_gambar">
        </div>
        <button type="submit">Simpan</button>
    </form>
</section>