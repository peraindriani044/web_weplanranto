<?php
// Koneksi database & fungsi bantu. Sesuaikan user/password MySQL Anda (XAMPP default: root, kosong).
session_start();
try {
  $pdo = new PDO('mysql:host=localhost;dbname=weplan_ranto;charset=utf8mb4', 'root', '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (PDOException $ex) { die('Koneksi database gagal. Pastikan MySQL aktif dan database.sql sudah diimpor.'); }

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n){ return 'Rp ' . number_format($n, 0, ',', '.'); }
function wajib_login(){ if (empty($_SESSION['pid'])) { header('Location: login.php'); exit; } }
function csrf(){ return $_SESSION['t'] ??= bin2hex(random_bytes(16)); }
function cek_csrf(){ if (!hash_equals($_SESSION['t'] ?? '', $_POST['t'] ?? '')) die('Sesi formulir tidak valid. Muat ulang halaman.'); }

function head($judul){ ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul) ?> - Weplan Ranto</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body>
<header class="bar"><a class="logo" href="index.php">Weplan Ranto</a>
<nav><a href="index.php">Produk</a>
<?php if (!empty($_SESSION['pid'])): ?>
<a href="riwayat.php">Pesanan saya</a><a href="logout.php">Keluar (<?= e($_SESSION['pnama']) ?>)</a>
<?php else: ?><a href="login.php">Masuk</a><a class="btn kecil" href="register.php">Daftar</a><?php endif; ?>
</nav></header><main>
<?php }
function foot(){ ?></main><footer>&copy; <?= date('Y') ?> Weplan Ranto. Papan akrilik wisuda, sempro, dan grand opening.</footer></body></html>
<?php }
