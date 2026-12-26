<?php require 'config.php'; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_csrf();
  $nama = trim($_POST['nama']); $email = trim($_POST['email']); $hp = trim($_POST['no_hp']); $pw = $_POST['password'];
  if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9+]{8,16}$/', $hp)) $err = 'Periksa kembali nama, email, dan nomor HP (hanya angka, 8-16 digit).';
  elseif (strlen($pw) < 6) $err = 'Kata sandi minimal 6 karakter.';
  else {
    $c = $pdo->prepare('SELECT 1 FROM pelanggan WHERE email=?'); $c->execute([$email]);
    if ($c->fetch()) $err = 'Email sudah terdaftar. Silakan masuk.';
    else {
      $pdo->prepare('INSERT INTO pelanggan (nama,email,no_hp,password) VALUES (?,?,?,?)')->execute([$nama,$email,$hp,password_hash($pw, PASSWORD_DEFAULT)]);
      header('Location: login.php?daftar=1'); exit;
    }
  }
}
head('Daftar'); ?>
<form class="form" method="post"><h2>Buat akun pelanggan</h2>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
<input type="hidden" name="t" value="<?= csrf() ?>">
<label>Nama lengkap<input name="nama" required value="<?= e($_POST['nama'] ?? '') ?>"></label>
<label>Email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Nomor HP<input name="no_hp" required value="<?= e($_POST['no_hp'] ?? '') ?>"></label>
<label>Kata sandi<input type="password" name="password" required minlength="6"></label>
<button class="btn">Daftar</button><p>Sudah punya akun? <a href="login.php">Masuk</a></p></form>
<?php foot();
