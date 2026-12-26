<?php require 'config.php'; wajib_login();
$s = $pdo->prepare('SELECT ps.*, pr.nama_produk FROM pesanan ps JOIN produk pr USING(id_produk) WHERE id_pelanggan=? ORDER BY id_pesanan DESC');
$s->execute([$_SESSION['pid']]); $rows = $s->fetchAll();
head('Pesanan Saya'); ?>
<h2>Pesanan saya</h2>
<?php if (isset($_GET['bayar'])): ?><p class="ok">Bukti pembayaran terkirim. Pesanan Anda menunggu verifikasi.</p><?php endif; ?>
<?php if (!$rows): ?><p>Anda belum punya pesanan. <a href="index.php">Pilih produk</a></p><?php endif; ?>
<div class="grid">
<?php foreach ($rows as $r): ?>
<article class="card"><h3><?= e($r['kode']) ?></h3>
<p><?= e($r['nama_produk']) ?><br>Nama: <?= e($r['nama_akrilik']) ?><br>Tulisan: <?= e($r['tulisan']) ?><br>
Diletakkan <?= date('d-m-Y', strtotime($r['tanggal_peletakan'])) ?> di <?= e($r['tempat_peletakan']) ?></p>
<div class="row"><strong><?= rp($r['total']) ?></strong><span class="tag"><?= e($r['status']) ?></span></div>
<?php if ($r['status'] === 'Menunggu Pembayaran'): ?><a class="btn kecil" href="bayar.php?id=<?= $r['id_pesanan'] ?>">Bayar sekarang</a><?php endif; ?>
</article>
<?php endforeach; ?></div>
<?php foot();
