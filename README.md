# Praktikum 9 PHP Modular

Repository ini disusun untuk memenuhi tugas **Praktikum 9 - PHP Modular** pada mata kuliah Pemrograman Web. Praktikum ini membahas modularisasi program, *function*, template layout, struktur direktori, dan routing sederhana, lalu menerapkannya pada aplikasi CRUD Data Barang dari Praktikum 8.

**Identitas Mahasiswa:**
- **Nama:** Gama Daya Laksana
- **NIM:** 312510051
- **Kelas:** I253A
- **Program Studi:** Teknik Informatika
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
- **Kampus:** Universitas Pelita Bangsa

---

## Tujuan Project

1. Menjelaskan pengertian, tujuan, dan manfaat modularisasi program.
2. Membedakan `include`, `require`, `include_once`, dan `require_once`.
3. Membuat template halaman (header dan footer) yang digunakan bersama oleh beberapa halaman.
4. Membuat dan menggunakan *function* PHP dengan parameter dan nilai kembalian.
5. Menyusun struktur direktori aplikasi PHP secara modular.
6. Menerapkan routing berdasarkan parameter URL dengan validasi halaman (*whitelist*).
7. Mengintegrasikan modularisasi dan routing ke aplikasi database dari praktikum sebelumnya.

## Kebutuhan Perangkat

- XAMPP (Apache, MySQL/MariaDB, PHP 7.4 atau lebih baru).
- Browser web.
- Visual Studio Code atau editor kode sejenis.
- Database `latihan1` dengan tabel `data_barang` dari Praktikum 8.

## Cara Menjalankan Aplikasi

1. Salin folder `lab9_php_modular` ke `C:\xampp\htdocs\`.
2. Buka **XAMPP Control Panel**, lalu *Start* **Apache** dan **MySQL**.
3. Pastikan database `latihan1` dan tabel `data_barang` sudah ada (lihat Praktikum 8).
4. Pastikan folder `assets/img/` ada. Folder ini dipakai untuk menyimpan gambar barang.
5. Buka `http://localhost/lab9_php_modular/` di browser.
6. Folder `latihan/` berisi latihan terpisah dan diakses langsung, misalnya `http://localhost/latihan/02-template/home.php` (sesuaikan lokasi folder di `htdocs`).

## Struktur Direktori

```text
Lab9Web/
├── latihan/                         # Latihan dasar (langkah 1 - 4)
│   ├── 01-include-require/
│   │   ├── pesan.php
│   │   ├── uji-include.php
│   │   └── uji-require.php
│   ├── 02-template/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── home.php
│   │   ├── about.php
│   │   ├── kontak.php
│   │   └── style.css
│   └── 03-function/
│       ├── helpers.php
│       ├── contoh-panggil.php
│       └── latihan-function.php
├── lab9_php_modular/                # Aplikasi CRUD modular (langkah 5 - 10)
│   ├── index.php                    # Titik masuk aplikasi + router
│   ├── config/
│   │   └── database.php             # Koneksi database
│   ├── views/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── dashboard.php
│   │   └── 404.php
│   ├── helpers/
│   │   └── functions.php            # Function umum
│   ├── modules/
│   │   └── barang/
│   │       ├── list.php
│   │       ├── add.php
│   │       ├── edit.php
│   │       └── delete.php
│   └── assets/
│       ├── css/style.css
│       ├── js/
│       └── img/                     # Gambar barang
├── screenshots/                     # Capture hasil praktikum
└── README.md
```

| Direktori / File | Tanggung jawab |
|---|---|
| `index.php` | Titik masuk aplikasi dan router |
| `config/` | Konfigurasi, termasuk koneksi database |
| `views/` | Komponen tampilan yang dipakai bersama |
| `helpers/` | Function umum yang dipakai banyak modul |
| `modules/` | Fitur aplikasi, dikelompokkan per domain (di sini: `barang`) |
| `assets/` | File statis: CSS, JavaScript, dan gambar |

## Daftar Rute

Semua halaman dibuka melalui `index.php?page=<rute>`.

| Rute (`page`) | File yang dimuat | Fungsi |
|---|---|---|
| `dashboard` (default) | `views/dashboard.php` | Ringkasan jumlah barang dan total stok |
| `barang/list` | `modules/barang/list.php` | Menampilkan data barang (Read) |
| `barang/add` | `modules/barang/add.php` | Form dan proses tambah barang (Create) |
| `barang/edit` | `modules/barang/edit.php` | Form dan proses ubah barang (Update), memakai `&id=` |
| `barang/delete` | `modules/barang/delete.php` | Proses hapus barang (Delete), hanya lewat POST |
| rute lain | `views/404.php` | Halaman tidak ditemukan (status HTTP 404) |

---

## Langkah-langkah Praktikum

### 1. Menguji `include` dan `require`

`include` dan `require` sama-sama menyisipkan file lain. Bedanya terletak pada saat file tidak ditemukan:

| Konstruksi | Jika file tidak ditemukan |
|---|---|
| `include` | Muncul *warning*, eksekusi **berlanjut** |
| `require` | Muncul *fatal error*, eksekusi **berhenti** |
| `include_once` / `require_once` | Sama seperti di atas, tetapi file hanya dimuat **satu kali** |

Percobaan: buat `pesan.php`, panggil dari `uji-include.php`, lalu ubah nama `pesan.php` sementara dan amati hasilnya. Ulangi dengan `require` pada `uji-require.php`.

**`pesan.php`**

```php
<?php
echo "Ini isi dari pesan.php<br>";
```

**`uji-include.php`**

```php
<?php
echo "Sebelum pemanggilan<br>";
include __DIR__ . '/pesan.php';
echo "Sesudah pemanggilan<br>";
?>
```

**`uji-require.php`**

```php
<?php
echo "Sebelum pemanggilan<br>";
require __DIR__ . '/pesan.php';
echo "Sesudah pemanggilan<br>";
?>
```

**Hasil pengamatan**
- File ada: kedua program menampilkan tiga baris teks.
- File tidak ada, memakai `include`: muncul *warning*, tetapi baris "Sesudah pemanggilan" tetap tampil.
- File tidak ada, memakai `require`: muncul *fatal error*, dan baris "Sesudah pemanggilan" tidak tampil.

**Capture hasil**

![include saat file ada](Lab9Web/screenshots/01-include-ada.png)
![include saat file tidak ada](Lab9Web/screenshots/01-include-error.png)
![require saat file tidak ada](Lab9Web/screenshots/01-require-error.png)

---

### 2. Membuat Template Layout

Template adalah bagian tampilan yang dipakai bersama oleh beberapa halaman. `header.php` berisi awal dokumen HTML, judul, dan navigasi. `footer.php` berisi penutup halaman. Setiap halaman hanya menulis kontennya sendiri, lalu memanggil header dan footer dengan `require_once`.

**`header.php`**

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi PHP Modular</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi PHP Modular</h1>
        <p>Contoh pemisahan template dan konten</p>
    </header>
    <nav>
        <a href="home.php">Home</a>
        <a href="about.php">Tentang</a>
        <a href="kontak.php">Kontak</a>
    </nav>
    <main>
```

**`footer.php`**

```php
    </main>
    <footer>
        <p>&copy; <?php echo date('Y'); ?> - Praktikum Pemrograman Web</p>
    </footer>
</div>
</body>
</html>
```

**`home.php`** (`about.php` dan `kontak.php` memakai pola yang sama, hanya kontennya berbeda)

```php
<?php require_once __DIR__ . '/header.php'; ?>
<section class="content">
    <h2>Halaman Home</h2>
    <p>Ini adalah konten khusus halaman beranda.</p>
</section>
<?php require_once __DIR__ . '/footer.php'; ?>
```

**`style.css`**

```css
* { box-sizing: border-box; }
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    color: #263238;
}
.container {
    max-width: 960px;
    margin: 30px auto;
    background: #fff;
    padding: 24px;
}
header, footer { padding: 16px; background: #eaf2f8; }
nav { display: flex; gap: 16px; padding: 14px 0; }
nav a { color: #145a86; text-decoration: none; }
nav a:hover { text-decoration: underline; }
main { min-height: 220px; padding: 16px 0; }
footer { text-align: center; font-size: 14px; }
```

**Analisis hasil**
- **Bagian yang dipakai bersama:** header, navigasi, dan footer.
- **Jika teks navigasi diubah di `header.php`:** perubahan langsung muncul di semua halaman tanpa mengedit satu per satu.
- **Mengapa konten tidak ditulis di `header.php`:** header dipakai semua halaman, sedangkan konten berbeda untuk tiap halaman.
- **Manfaat `require_once`:** kode header tidak perlu disalin ke setiap halaman, perubahan cukup di satu file, dan file tidak termuat ganda.

**Capture hasil**

![Halaman home](Lab9Web/screenshots/02-home.png)
![Halaman about](Lab9Web/screenshots/02-about.png)

---

### 3. Function pada PHP

*Function* adalah blok kode bernama yang dapat dipanggil berulang kali. Contoh-contoh berikut dicoba pada `latihan/03-function/`.

**a. Function tanpa parameter**

```php
<?php
function tampilkanSalam() {
    echo "Selamat belajar PHP modular!";
}
tampilkanSalam();
?>
```

**b. Function dengan parameter.** *Parameter* adalah variabel pada deklarasi function, sedangkan *argumen* adalah nilai yang dikirim saat function dipanggil.

```php
<?php
function sapaPengguna($nama) {
    echo "Halo, " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
}
sapaPengguna("Rina");
?>
```

**c. Function dengan `return`.** `echo` menampilkan keluaran, sedangkan `return` mengembalikan nilai ke pemanggil sehingga bisa disimpan atau dihitung lagi.

```php
<?php
function hitungLuasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}
$luas = hitungLuasPersegiPanjang(8, 5);
echo "Luas: " . $luas;
?>
```

**d. Type declaration dan nilai default**

```php
<?php
function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}
echo hitungDiskon(200000);      // diskon 10%
echo hitungDiskon(200000, 15);  // diskon 15%
?>
```

**e. Memisahkan function ke file helper**

`helpers.php`

```php
<?php
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}
?>
```

`contoh-panggil.php`

```php
<?php
require_once __DIR__ . '/helpers.php';
echo formatRupiah(150000);
echo e('<script>alert("uji")</script>');
?>
```

Fungsi `e()` melakukan *escaping* agar input pengguna tidak dijalankan browser sebagai markup atau skrip.

**Capture hasil**

![Hasil function](Lab9Web/screenshots/03-function.png)

---

### 4. Latihan Function

Tiga function ditambahkan ke `helpers.php`, lalu dipanggil dari `latihan-function.php`.

```php
<?php
function konversiCelciusKeFahrenheit(float $c): float {
    return ($c * 9 / 5) + 32;
}

function tentukanStatusNilai(float $nilai): string {
    if ($nilai >= 85) return 'A';
    if ($nilai >= 70) return 'B';
    if ($nilai >= 55) return 'C';
    if ($nilai >= 40) return 'D';
    return 'E';
}

function hitungTotal(float $harga, int $jumlah): float {
    return $harga * $jumlah;
}
?>
```

`latihan-function.php`

```php
<?php
require_once __DIR__ . '/helpers.php';

echo "30 C = " . konversiCelciusKeFahrenheit(30) . " F<br>";
echo "Nilai 78 = " . tentukanStatusNilai(78) . "<br>";
echo "Total belanja = " . formatRupiah(hitungTotal(25000, 4)) . "<br>";
?>
```

Rentang nilai yang saya tetapkan: A (85 ke atas), B (70-84), C (55-69), D (40-54), E (di bawah 40).

**Capture hasil**

![Latihan function](Lab9Web/screenshots/04-latihan-function.png)

---

### 5. Menata Struktur Direktori Aplikasi

Aplikasi CRUD Praktikum 8 disalin sebagai project baru (`lab9_php_modular`), lalu dikelompokkan sesuai struktur pada bagian **Struktur Direktori** di atas. Folder `config`, `views`, `helpers`, `modules`, dan `assets` dibuat terlebih dahulu.

**Capture hasil**

![Struktur direktori di VS Code](Lab9Web/screenshots/05-struktur-direktori.png)

---

### 6. Memindahkan Koneksi ke `config/database.php`

Koneksi database hanya dikelola di satu file. Karena Praktikum 8 memakai MySQLi, pendekatan itu dipertahankan (tidak dicampur dengan PDO). Detail error tidak ditampilkan ke pengguna, hanya dicatat di log.

```php
<?php
// config/database.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'latihan1';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    error_log(mysqli_connect_error());
    http_response_code(500);
    exit('Terjadi kesalahan pada koneksi database.');
}

mysqli_set_charset($conn, 'utf8mb4');
```

File ini dimuat dengan `require_once` di `index.php`, sehingga semua modul otomatis memakai variabel `$conn`.

---

### 7. Membuat Helper (`helpers/functions.php`)

Berisi function umum yang dipakai banyak modul: `e()`, `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()`, ditambah helper untuk pesan *flash*, perlindungan CSRF, unggah gambar, dan menu aktif.

```php
<?php
// helpers/functions.php

/** Escape teks sebelum ditampilkan ke HTML. */
function e($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 50): string {
    if (mb_strlen($teks) <= $batas) return $teks;
    return mb_substr($teks, 0, $batas) . '...';
}

/** Ambil nilai POST bertipe string (aman dari input array). */
function postString(string $kunci): string {
    $nilai = $_POST[$kunci] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}

function daftarKategori(): array {
    return ['Komputer', 'Elektronik', 'Hand Phone'];
}

/* ---------- Pesan sukses / gagal ---------- */
function setFlash(string $tipe, string $pesan): void {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function getFlash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/* ---------- Perlindungan CSRF ---------- */
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfVerify(): void {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(403);
        exit('Token CSRF tidak valid.');
    }
}

/* ---------- Unggah gambar ---------- */
function uploadGambar(array $file): ?string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) return null;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) return null;

    $nama   = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file['name']));
    $tujuan = dirname(__DIR__) . '/assets/img/' . $nama;

    return move_uploaded_file($file['tmp_name'], $tujuan) ? $nama : null;
}

/* ---------- Menu aktif ---------- */
function menuAktif(string $page, string $rute): string {
    return ($page === $rute || strpos($page, $rute . '/') === 0) ? 'active' : '';
}
```

---

### 8. Membuat Template Tampilan (`views/`)

Header, navigasi, dan footer dipindahkan ke `views/`. Navigasi memakai pola `index.php?page=...` dan menandai menu yang sedang aktif.

**`views/header.php`**

```php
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
```

**`views/footer.php`**

```php
    </main>
    <footer>
        <p>&copy; <?= date('Y'); ?> - Praktikum Pemrograman Web</p>
    </footer>
</div>
</body>
</html>
```

**`views/dashboard.php`**

```php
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
```

**`views/404.php`**

```php
<section>
    <h2>404 - Halaman tidak ditemukan</h2>
    <p>Halaman yang diminta tidak tersedia.</p>
    <a href="index.php">Kembali ke dashboard</a>
</section>
```

**`assets/css/style.css`** memakai CSS dari langkah 2 dengan tambahan berikut:

```css
nav a.active { font-weight: bold; text-decoration: underline; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #eaf2f8; }
table img { width: 80px; height: 80px; object-fit: cover; }
.flash { padding: 10px 14px; margin-bottom: 14px; border-radius: 4px; }
.flash.sukses { background: #e8f5e9; color: #1b5e20; }
.flash.gagal  { background: #ffebee; color: #b71c1c; }
.input { margin-bottom: 12px; }
.input label { display: inline-block; width: 120px; }
.error { color: #b71c1c; }
button, .btn { cursor: pointer; }
```

**Capture hasil**

![Template header dan footer](Lab9Web/screenshots/08-template.png)

---

### 9. Membuat Router (`index.php`)

`index.php` menjadi satu-satunya pintu masuk. Parameter `page` dicocokkan dengan daftar rute (*whitelist*). Jika tidak terdaftar, aplikasi mengirim status **404** dan menampilkan `views/404.php`. Input URL tidak pernah digabung langsung menjadi path file, sehingga aman dari *path traversal*.

`ob_start()` dipakai agar modul dapat memanggil `header('Location: ...')` setelah memproses form, walaupun header HTML sudah dimuat lebih dulu.

```php
<?php
session_start();
ob_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$routes = [
    'dashboard'     => __DIR__ . '/views/dashboard.php',
    'barang/list'   => __DIR__ . '/modules/barang/list.php',
    'barang/add'    => __DIR__ . '/modules/barang/add.php',
    'barang/edit'   => __DIR__ . '/modules/barang/edit.php',
    'barang/delete' => __DIR__ . '/modules/barang/delete.php',
];

$page = $_GET['page'] ?? 'dashboard';

if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $page = '404';
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

require_once __DIR__ . '/views/header.php';
require $contentFile;
require_once __DIR__ . '/views/footer.php';

ob_end_flush();
```

**Pengujian routing**

| URL | Hasil yang diharapkan |
|---|---|
| `index.php` | Dashboard tampil |
| `index.php?page=barang/list` | Daftar barang tampil |
| `index.php?page=barang/add` | Form tambah barang tampil |
| `index.php?page=admin/rahasia` | Halaman 404 |
| `index.php?page=` (kosong) | Halaman 404 |
| `index.php?page[]=x` (bukan string) | Halaman 404, tidak terjadi error |

**Capture hasil**

![Dashboard](Lab9Web/screenshots/09-route-dashboard.png)
![Halaman 404](Lab9Web/screenshots/09-route-404.png)

---

### 10. Modul Barang (`modules/barang/`)

Halaman CRUD dari Praktikum 8 dipindahkan ke `modules/barang/`. Perbedaan dari versi sebelumnya:
- Semua tautan memakai pola `index.php?page=...`.
- Query memakai *prepared statement*, bukan menyisipkan input langsung ke SQL.
- Aksi hapus memakai **POST** dengan token CSRF, tidak lagi lewat tautan GET.
- Data di HTML selalu melewati `e()` (*escaping*).

#### 10.1 Read: `list.php`

```php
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
                <td><?= e($row['nama']); ?></td>
                <td><?= e($row['kategori']); ?></td>
                <td><?= e(formatRupiah((float) $row['harga_beli'])); ?></td>
                <td><?= e(formatRupiah((float) $row['harga_jual'])); ?></td>
                <td><?= e($row['stok']); ?></td>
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
            <tr><td colspan="7">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</section>
```

**Capture hasil**

![Daftar barang](Lab9Web/screenshots/10-list.png)

#### 10.2 Create: `add.php`

Input divalidasi di server. Gambar diunggah lewat `uploadGambar()` ke `assets/img/`, dan hanya **nama file** yang disimpan di database.

```php
<?php
$errors = [];
$input  = ['nama' => '', 'kategori' => 'Komputer', 'harga_jual' => '', 'harga_beli' => '', 'stok' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();

    foreach ($input as $kunci => $default) {
        $input[$kunci] = postString($kunci);
    }

    if ($input['nama'] === '')                                $errors[] = 'Nama barang wajib diisi.';
    if (!in_array($input['kategori'], daftarKategori(), true)) $errors[] = 'Kategori tidak valid.';
    if (!is_numeric($input['harga_jual']) || $input['harga_jual'] < 0) $errors[] = 'Harga jual harus berupa angka.';
    if (!is_numeric($input['harga_beli']) || $input['harga_beli'] < 0) $errors[] = 'Harga beli harus berupa angka.';
    if (!ctype_digit($input['stok']))                         $errors[] = 'Stok harus berupa bilangan bulat.';

    if (!$errors) {
        $gambar     = uploadGambar($_FILES['file_gambar'] ?? []);
        $harga_jual = (float) $input['harga_jual'];
        $harga_beli = (float) $input['harga_beli'];
        $stok       = (int) $input['stok'];

        $stmt = mysqli_prepare($conn,
            'INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssddis',
            $input['nama'], $input['kategori'], $harga_jual, $harga_beli, $stok, $gambar);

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
        <p class="error"><?= e($pesan); ?></p>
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
                    <option value="<?= e($kat); ?>" <?= $kat === $input['kategori'] ? 'selected' : ''; ?>><?= e($kat); ?></option>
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
```

**Capture hasil**

![Form tambah barang](Lab9Web/screenshots/10-add.png)
![Data setelah ditambah](Lab9Web/screenshots/10-add-hasil.png)

#### 10.3 Update: `edit.php`

Data lama dibaca berdasarkan `id`, lalu dimasukkan ke form. Pada query `UPDATE`, `COALESCE(?, gambar)` membuat gambar lama tetap dipakai bila tidak ada file baru yang diunggah.

```php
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

    $nama       = postString('nama');
    $kategori   = postString('kategori');
    $harga_jual = postString('harga_jual');
    $harga_beli = postString('harga_beli');
    $stok       = postString('stok');

    if ($nama === '')                                $errors[] = 'Nama barang wajib diisi.';
    if (!in_array($kategori, daftarKategori(), true)) $errors[] = 'Kategori tidak valid.';
    if (!is_numeric($harga_jual) || $harga_jual < 0) $errors[] = 'Harga jual harus berupa angka.';
    if (!is_numeric($harga_beli) || $harga_beli < 0) $errors[] = 'Harga beli harus berupa angka.';
    if (!ctype_digit($stok))                         $errors[] = 'Stok harus berupa bilangan bulat.';

    if (!$errors) {
        $gambar = uploadGambar($_FILES['file_gambar'] ?? []);   // null = pakai gambar lama
        $hj = (float) $harga_jual;
        $hb = (float) $harga_beli;
        $st = (int) $stok;

        $stmt = mysqli_prepare($conn,
            'UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?,
             gambar = COALESCE(?, gambar) WHERE id_barang = ?');
        mysqli_stmt_bind_param($stmt, 'ssddisi', $nama, $kategori, $hj, $hb, $st, $gambar, $id);

        if (mysqli_stmt_execute($stmt)) {
            setFlash('sukses', 'Barang berhasil diubah.');
            header('Location: index.php?page=barang/list');
            exit;
        }
        $errors[] = 'Gagal mengubah data.';
    }

    // Tampilkan kembali isian terakhir jika ada error
    $data['nama'] = $nama; $data['kategori'] = $kategori;
    $data['harga_jual'] = $harga_jual; $data['harga_beli'] = $harga_beli; $data['stok'] = $stok;
}
?>
<section>
    <h2>Ubah Barang</h2>
    <?php foreach ($errors as $pesan): ?>
        <p class="error"><?= e($pesan); ?></p>
    <?php endforeach; ?>

    <form method="post" action="index.php?page=barang/edit&id=<?= (int) $data['id_barang']; ?>" enctype="multipart/form-data">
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
                    <option value="<?= e($kat); ?>" <?= $kat === $data['kategori'] ? 'selected' : ''; ?>><?= e($kat); ?></option>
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
```

**Capture hasil**

![Form ubah barang](Lab9Web/screenshots/10-edit.png)
![Data setelah diubah](Lab9Web/screenshots/10-edit-hasil.png)

#### 10.4 Delete: `delete.php`

Penghapusan hanya diproses lewat **POST** yang membawa token CSRF. Jika halaman dibuka lewat URL biasa (GET), data tidak dihapus.

```php
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('gagal', 'Penghapusan hanya dapat dilakukan lewat tombol Hapus.');
    header('Location: index.php?page=barang/list');
    exit;
}

csrfVerify();

$id   = (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($conn, 'DELETE FROM data_barang WHERE id_barang = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    setFlash('sukses', 'Barang berhasil dihapus.');
} else {
    setFlash('gagal', 'Barang tidak ditemukan atau gagal dihapus.');
}

header('Location: index.php?page=barang/list');
exit;
```

**Capture hasil**

![Konfirmasi hapus](Lab9Web/screenshots/10-delete-konfirmasi.png)
![Data setelah dihapus](Lab9Web/screenshots/10-delete-hasil.png)

---

### 11. URL Lebih Ringkas dengan `.htaccess` (Opsional)

Dengan `mod_rewrite`, URL `/lab9_php_modular/barang/list` dapat diteruskan ke `index.php?page=barang/list`.

```apache
# .htaccess di direktori lab9_php_modular
RewriteEngine On

# Jika file atau direktori fisik tersedia, layani secara langsung
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

# Selain itu, arahkan ke router utama
RewriteRule ^(.+)$ index.php?page=$1 [QSA,L]
```

- `RewriteCond` memastikan file atau folder asli (misalnya CSS dan gambar) tetap dilayani langsung.
- `RewriteRule` mengirim permintaan lainnya ke router.
- Syarat: `mod_rewrite` aktif dan `AllowOverride All` diatur pada konfigurasi Apache.
- Jika URL ringkas dipakai, path aset (`assets/css/style.css`) dan tautan perlu diubah menjadi path absolut (misalnya `/lab9_php_modular/assets/css/style.css`), karena path relatif akan bergeser mengikuti URL.

---

### 12. Latihan Terstruktur

| Latihan | Pengerjaan | Hasil |
|---|---|---|
| 1. Template multi-halaman | Halaman Home, Profil, dan Kontak memakai `header.php` dan `footer.php` yang sama (langkah 2) | Tidak ada salinan kode header/footer di file halaman |
| 2. Library function | `helpers/functions.php` berisi `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()` (langkah 7). `formatRupiah()` dan `e()` dipakai di `list.php` dan `dashboard.php` | Function dipakai ulang di lebih dari satu halaman |
| 3. Router aman | Lima rute (`dashboard`, `barang/list`, `barang/add`, `barang/edit`, `barang/delete`) ditambah halaman 404 (langkah 9) | Rute tidak dikenal menghasilkan status 404, input URL tidak dipakai sebagai path file |
| 4. Refactoring CRUD | Aplikasi Praktikum 8 disusun ulang sesuai struktur direktori dan diakses lewat router (langkah 5 - 10) | CRUD tetap berjalan, koneksi database hanya di satu file |

**Tantangan mandiri yang dikerjakan**
- **Menu aktif:** fungsi `menuAktif()` menandai menu sesuai rute yang dibuka.
- **Pesan sukses dan gagal:** `setFlash()` dan `getFlash()` menampilkan pesan setelah operasi CRUD.
- **URL rewrite:** konfigurasi `.htaccess` didokumentasikan pada langkah 11.

---

## Kendala dan Cara Mengatasinya

| Kendala | Penyebab | Solusi |
|---|---|---|
| *Failed opening required* | Path file salah atau file tidak ada | Periksa struktur folder dan bentuk path dengan `__DIR__` |
| *Cannot redeclare function* | File function dimuat lebih dari sekali | Gunakan `require_once` |
| *Headers already sent* saat redirect | Header HTML sudah dikirim sebelum `header('Location: ...')` | Tambahkan `ob_start()` di awal `index.php` dan `ob_end_flush()` di akhir |
| CSS tidak tampil | Path aset salah atau URL berubah | Gunakan path `assets/css/style.css` yang konsisten dengan lokasi `index.php` |
| Halaman 404 dari router | Nilai `page` tidak ada di *whitelist* | Periksa ejaan parameter dan daftar rute |
| Gambar tidak tampil | Folder `assets/img/` belum dibuat atau nama file tidak cocok | Buat folder dan samakan nama file |
| Tombol Hapus menampilkan "Token CSRF tidak valid" | Sesi belum dimulai atau halaman lama dibuka ulang | Pastikan `session_start()` ada di `index.php`, lalu muat ulang halaman daftar |
| URL rewrite tidak bekerja | `mod_rewrite` atau `AllowOverride` belum aktif | Aktifkan di konfigurasi Apache dan letakkan `.htaccess` di folder yang benar |

---

## Pertanyaan Pemahaman

1. **Modularisasi** adalah membagi aplikasi menjadi bagian kecil berdasarkan tanggung jawabnya. Manfaatnya: kode dapat dipakai ulang, perubahan cukup di satu file, dan pemeliharaan serta kerja tim lebih mudah.
2. Jika file tidak ditemukan, `include` hanya memberi *warning* dan program lanjut, sedangkan `require` menghasilkan *fatal error* dan program berhenti.
3. `require_once` cocok untuk konfigurasi database karena file itu wajib ada dan tidak boleh dimuat ganda.
4. **Parameter** adalah variabel pada deklarasi function, **argumen** adalah nilai yang dikirim saat function dipanggil, dan **return** adalah nilai yang dikembalikan ke pemanggil.
5. Header dan footer dipisahkan agar tidak ditulis berulang dan perubahan tampilan cukup dilakukan sekali.
6. `index.php` berfungsi sebagai titik masuk dan router yang menentukan halaman mana yang dimuat.
7. *Whitelist* memastikan hanya halaman terdaftar yang dapat dimuat, sehingga input URL tidak bisa dipakai untuk memanggil file sembarangan.
8. Jika `page` langsung digabung menjadi path `require`, penyerang dapat memanggil file yang tidak dimaksudkan (*path traversal*).
9. `RewriteCond` menentukan syarat aturan berlaku (di sini: bukan file atau folder asli), sedangkan `RewriteRule` mengubah URL dan meneruskannya ke `index.php?page=...`.
10. `config` untuk koneksi database, `views` untuk header, footer, dan dashboard, `helpers` untuk function umum seperti `e()` dan `formatRupiah()`, dan `modules` untuk halaman CRUD (list, add, edit, delete).
