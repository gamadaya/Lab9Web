<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('gagal', 'Penghapusan hanya dapat dilakukan lewat tombol Hapus.');
    header('Location: index.php?page=barang/list');
    exit;
}

csrfVerify();

$id = (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($conn, 'DELETE FROM data_barang WHERE id_barang = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    setFlash('sukses', 'Barang berhasil dihapus.');
} else {
    setFlash('gagal', 'Barang tidak ditemukan atau gagal dihapus.');
}

header('Location: index.php?page=barang/list');
exit;