<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Barang - PHP Modular</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Aplikasi Data Barang</h1>
            <p>CRUD PHP dengan struktur modular dan routing</p>
        </header>
        <nav>
            <a class="<?= menuAktif($page, 'dashboard'); ?>" href="index.php?page=dashboard">Dashboard</a>
            <a class="<?= menuAktif($page, 'barang'); ?>" href="index.php?page=barang/list">Data Barang</a>
            <a class="<?= menuAktif($page, 'barang/add'); ?>" href="index.php?page=barang/add">Tambah Barang</a>
        </nav>
        <main>
            <?php if ($flash = getFlash()): ?>
                <div class="flash <?= e($flash['tipe']); ?>"><?= e($flash['pesan']); ?></div>
            <?php endif; ?>