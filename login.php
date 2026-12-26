<?php require 'config.php'; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_csrf();
  $s = $pdo->prepare('SELECT * FROM pelanggan WHERE email=?'); $s->execute([trim($_POST['email'])]); $u = $s->fetch();
  if ($u && password_verify($_POST['password'], $u['password'])) {
    session_regenerate_id(true);
    $_SESSION['pid'] = $u['id_pelanggan']; $_SESSION['pnama'] = $u['nama'];
    $go = $_SESSION['kembali'] ?? 'index.php'; unset($_SESSION['kembali']); header("Location: $go"); exit;
  }
  $err = 'Email atau kata sandi salah.';
}
head('Masuk'); ?>
<form class="form" method="post"><h2>Masuk</h2>
<?php if (isset($_GET['daftar'])): ?><p class="ok">Akun dibuat. Silakan masuk.</p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
<input type="hidden" name="t" value="<?= csrf() ?>">
<label>Email<input type="email" name="email" required></label>
<label>Kata sandi<input type="password" name="password" required></label>
<button class="btn">Masuk</button><p>Belum punya akun? <a href="register.php">Daftar</a></p></form>
<?php foot();
