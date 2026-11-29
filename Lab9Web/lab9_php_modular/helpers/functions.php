<?php
// helpers/functions.php

/** Escape teks sebelum ditampilkan ke HTML. */
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 50): string
{
    if (mb_strlen($teks) <= $batas)
        return $teks;
    return mb_substr($teks, 0, $batas) . '...';
}

/** Ambil nilai POST bertipe string (aman dari input array). */
function postString(string $kunci): string
{
    $nilai = $_POST[$kunci] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}

function daftarKategori(): array
{
    return ['Komputer', 'Elektronik', 'Hand Phone'];
}

/* ---------- Pesan sukses / gagal ---------- */
function setFlash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash']))
        return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/* ---------- Perlindungan CSRF ---------- */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfVerify(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(403);
        exit('Token CSRF tidak valid.');
    }
}

/* ---------- Unggah gambar ---------- */
function uploadGambar(array $file): ?string
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK)
        return null;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true))
        return null;

    $nama = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file['name']));
    $tujuan = dirname(__DIR__) . '/assets/img/' . $nama;

    return move_uploaded_file($file['tmp_name'], $tujuan) ? $nama : null;
}

/* ---------- Menu aktif ---------- */
function menuAktif(string $page, string $rute): string
{
    return ($page === $rute || strpos($page, $rute . '/') === 0) ? 'active' : '';
}