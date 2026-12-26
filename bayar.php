<?php require 'config.php'; wajib_login();
$s = $pdo->prepare('SELECT ps.*, pr.nama_produk FROM pesanan ps JOIN produk pr USING(id_produk) WHERE id_pesanan=? AND id_pelanggan=?');
$s->execute([(int)($_GET['id'] ?? 0), $_SESSION['pid']]); $o = $s->fetch();
if (!$o) { header('Location: riwayat.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $o['status'] === 'Menunggu Pembayaran') {
  cek_csrf();
  $metode = $_POST['metode'] ?? ''; $f = $_FILES['bukti'] ?? null;
  $ext = $f ? strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)) : '';
  if (!in_array($metode, ['Transfer Bank','QRIS','E-Wallet'])) $err = 'Pilih metode pembayaran.';
  elseif (!$f || $f['error'] !== 0 || !in_array($ext, ['jpg','jpeg','png']) || $f['size'] > 2097152 || !getimagesize($f['tmp_name'])) $err = 'Unggah bukti pembayaran berupa gambar JPG/PNG maksimal 2 MB.';
  else {
    $nama = $o['kode'] . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $nama);
    $pdo->prepare('INSERT INTO pembayaran (id_pesanan,metode,jumlah,bukti) VALUES (?,?,?,?)')->execute([$o['id_pesanan'],$metode,$o['total'],$nama]);
    $pdo->prepare("UPDATE pesanan SET status='Menunggu Verifikasi' WHERE id_pesanan=?")->execute([$o['id_pesanan']]);
    header('Location: riwayat.php?bayar=1'); exit;
  }
}
head('Pembayaran'); ?>
<h2>Pembayaran pesanan <?= e($o['kode']) ?></h2>
<div class="form">
<p><?= e($o['nama_produk']) ?> untuk <strong><?= e($o['nama_akrilik']) ?></strong>. Total <strong><?= rp($o['total']) ?></strong>.</p>
<?php if ($o['status'] !== 'Menunggu Pembayaran'): ?>
  <p class="ok">Status pesanan: <?= e($o['status']) ?>.</p><a class="btn" href="riwayat.php">Lihat pesanan saya</a>
<?php else: ?>
  <p class="catatan">Transfer ke rekening Weplan Ranto (isi nomor rekening/QRIS asli di file bayar.php), lalu unggah bukti pembayaran.</p>
  <?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data"><input type="hidden" name="t" value="<?= csrf() ?>">
  <label>Metode pembayaran<select name="metode"><option>Transfer Bank</option><option>QRIS</option><option>E-Wallet</option></select></label>
  <label>Bukti pembayaran (JPG/PNG)<input type="file" name="bukti" accept=".jpg,.jpeg,.png" required></label>
  <button class="btn">Kirim bukti pembayaran</button></form>
<?php endif; ?></div>
<?php foot();
