<?php
$ringkasan = mysqli_fetch_assoc(mysqli_query(
    $conn,
    'SELECT COUNT(*) AS jumlah, COALESCE(SUM(stok), 0) AS total_stok FROM data_barang'
));
?>
<section>
    <h2>Dashboard</h2>
    <p>Jumlah jenis barang: <strong><?= e($ringkasan['jumlah']); ?></strong></p>
    <p>Total stok: <strong><?= e($ringkasan['total_stok']); ?></strong></p>
    <a href="index.php?page=barang/list">Lihat data barang</a>
</section>