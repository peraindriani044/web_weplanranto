<?php require 'config.php'; wajib_login();
$d = $_SESSION['draft'] ?? null; if (!$d) { header('Location: index.php'); exit; }
$s = $pdo->prepare('SELECT * FROM produk WHERE id_produk=?'); $s->execute([$d['id_produk']]); $p = $s->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_csrf();
  $kode = 'WR-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
  $pdo->prepare('INSERT INTO pesanan (kode,id_pelanggan,id_produk,nama_akrilik,tulisan,tanggal_peletakan,tempat_peletakan,total) VALUES (?,?,?,?,?,?,?,?)')
      ->execute([$kode,$_SESSION['pid'],$p['id_produk'],$d['nama'],$d['tulisan'],$d['tanggal'],$d['tempat'],$p['harga']]);
  $idp = $pdo->lastInsertId(); unset($_SESSION['draft']);
  header("Location: bayar.php?id=$idp"); exit;
}
head('Ringkasan Pesanan'); ?>
<h2>Periksa pesanan Anda</h2>
<div class="dua"><div class="form">
<dl>
<dt>Produk</dt><dd><?= e($p['nama_produk']) ?> (<?= e($p['ukuran']) ?>)</dd>
<dt>Nama</dt><dd><?= e($d['nama']) ?></dd>
<dt>Tulisan</dt><dd><?= nl2br(e($d['tulisan'])) ?></dd>
<dt>Tanggal peletakan</dt><dd><?= date('d-m-Y', strtotime($d['tanggal'])) ?></dd>
<dt>Tempat peletakan</dt><dd><?= e($d['tempat']) ?></dd>
<dt>Total</dt><dd><strong><?= rp($p['harga']) ?></strong></dd>
</dl>
<form method="post"><input type="hidden" name="t" value="<?= csrf() ?>">
<button class="btn">Konfirmasi pesanan</button> <a class="btn kecil lawan" href="pesan.php?id=<?= $p['id_produk'] ?>">Ubah data</a></form></div>
<div class="plate"><b><?= e($d['nama']) ?></b><span><?= e($d['tulisan']) ?></span></div></div>
<?php foot();
