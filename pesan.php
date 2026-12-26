<?php require 'config.php';
if (empty($_SESSION['pid'])) { $_SESSION['kembali'] = 'pesan.php?id=' . (int)($_GET['id'] ?? 0); header('Location: login.php'); exit; }
$id = (int)($_GET['id'] ?? $_POST['id_produk'] ?? 0);
$s = $pdo->prepare('SELECT * FROM produk WHERE id_produk=?'); $s->execute([$id]); $p = $s->fetch();
if (!$p) { header('Location: index.php'); exit; }
$d = $_SESSION['draft'] ?? []; if (($d['id_produk'] ?? 0) != $id) $d = [];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_csrf();
  $d = ['id_produk'=>$id, 'nama'=>trim($_POST['nama']), 'tulisan'=>trim($_POST['tulisan']), 'tanggal'=>$_POST['tanggal'], 'tempat'=>trim($_POST['tempat'])];
  $tgl = DateTime::createFromFormat('Y-m-d', $d['tanggal']);
  if ($d['nama']==='' || $d['tulisan']==='' || $d['tempat']==='') $err = 'Nama, tulisan, dan tempat peletakan wajib diisi.';
  elseif (!$tgl || $tgl < new DateTime('today')) $err = 'Pilih tanggal peletakan hari ini atau setelahnya.';
  else { $_SESSION['draft'] = $d; header('Location: ringkasan.php'); exit; }
}
head('Pesan ' . $p['nama_produk']); ?>
<h2>Pesan <?= e($p['nama_produk']) ?></h2>
<div class="dua">
<form class="form" method="post">
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
<input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="id_produk" value="<?= $id ?>">
<label>Nama yang dicantumkan<input id="nama" name="nama" maxlength="100" required value="<?= e($d['nama'] ?? '') ?>"></label>
<label>Tulisan<textarea id="tulisan" name="tulisan" maxlength="200" rows="3" required><?= e($d['tulisan'] ?? '') ?></textarea></label>
<label>Tanggal akrilik diletakkan<input type="date" name="tanggal" min="<?= date('Y-m-d') ?>" required value="<?= e($d['tanggal'] ?? '') ?>"></label>
<label>Tempat akrilik diletakkan<input name="tempat" maxlength="200" placeholder="Contoh: Aula Kampus, Rantau Prapat" required value="<?= e($d['tempat'] ?? '') ?>"></label>
<button class="btn">Lanjut ke ringkasan</button></form>
<div><div class="plate"><b id="pn">Nama Anda</b><span id="pt">Tulisan pilihan Anda</span></div>
<p class="catatan">Pratinjau tampilan teks. Ukuran, bentuk, dan desain mengikuti produk: <?= e($p['ukuran']) ?>. Harga <?= rp($p['harga']) ?>.</p></div>
</div>
<script>
const n=document.getElementById('nama'),t=document.getElementById('tulisan'),pn=document.getElementById('pn'),pt=document.getElementById('pt');
function up(){pn.textContent=n.value||'Nama Anda';pt.textContent=t.value||'Tulisan pilihan Anda';}
n.oninput=t.oninput=up;up();
</script>
<?php foot();
