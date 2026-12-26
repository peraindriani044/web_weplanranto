<?php
require 'config.php';
// Harga diambil dari database agar sama dengan harga saat memesan.
$h = $pdo->query('SELECT id_produk, harga FROM produk')->fetchAll(PDO::FETCH_KEY_PAIR);
head('Papan Akrilik');
?>
<section class="hero">
  <div>
    <h1>Papan akrilik untuk wisuda, sempro, dan grand opening.</h1>
    <p>Pilih produk, tulis nama dan tulisan yang ingin dicetak, tentukan kapan dan di mana papan diletakkan.</p>
    <a class="btn" href="#produk">Lihat produk</a>
    <a class="btn lawan" href="riwayat.php">Pesanan saya</a>
  </div>
  <div class="plate"><b></b><span>Tulisan pilihan Anda</span></div>
</section>

<h2 id="produk">Pilihan produk</h2>
<!--
  CARA GANTI FOTO:
  1. Simpan foto baru di folder "images", misalnya images/wisuda-baru.jpg
  2. Ubah alamat pada atribut src di <img> produk yang diinginkan.
  Contoh: <img src="images/produk-1.svg">  menjadi  <img src="images/wisuda-baru.jpg">
  CARA GANTI NAMA PRODUK: ubah teks pada <h3> dan atribut alt (dan nama_produk di database.sql).
-->
<div class="grid">

  <!-- PRODUK 1 (Wisuda) -->
  <article class="card">
    <img class="foto" src="images/produk1.jpeg" alt="Produk 1">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 1</h3>
    <p>Papan akrilik, bertuliskan nama dan pesan pilihan Anda.</p>
    <small>Ukuran 60 x 40 cm</small>
    <div class="row">
      <strong><?= rp($h[1]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=1">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 2 (Wisuda) -->
  <article class="card">
    <img class="foto" src="images/produk2.jpeg" alt="Produk 2">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 2</h3>
    <p>Papan akrilik, bertuliskan nama dan pesan pilihan Anda.</p>
    <small>Ukuran 60 x 40 cm</small>
    <div class="row">
      <strong><?= rp($h[2]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=2">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 3 (Wisuda) -->
  <article class="card">
    <img class="foto" src="images/produk3.jpeg" alt="Produk 3">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 3</h3>
    <p>Papan akrilik, bertuliskan nama dan pesan pilihan Anda.</p>
    <small>Ukuran 60 x 40 cm</small>
    <div class="row">
      <strong><?= rp($h[3]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=3">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 4 (Wisuda) -->
  <article class="card">
    <img class="foto" src="images/produk4.jpeg" alt="Produk 4">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 4</h3>
    <p>Papan akrilik, bertuliskan nama dan pesan pilihan Anda.</p>
    <small>Ukuran 60 x 40 cm</small>
    <div class="row">
      <strong><?= rp($h[4]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=4">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 5 (Sempro) -->
  <article class="card">
    <img class="foto" src="images/produk5.jpeg" alt="Produk 5">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 5</h3>
    <p>Papan akrilik, bertuliskan nama dan judul pilihan Anda.</p>
    <small>Ukuran 50 x 35 cm</small>
    <div class="row">
      <strong><?= rp($h[5]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=5">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 6 (Sempro) -->
  <article class="card">
    <img class="foto" src="images/produk6.jpeg" alt="Produk 6">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 6</h3>
    <p>Papan akrilik, bertuliskan nama dan judul pilihan Anda.</p>
    <small>Ukuran 50 x 35 cm</small>
    <div class="row">
      <strong><?= rp($h[6]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=6">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 7 (Sempro) -->
  <article class="card">
    <img class="foto" src="images/produk7.jpeg" alt="Produk 7">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 7</h3>
    <p>Papan akrilik, bertuliskan nama dan judul pilihan Anda.</p>
    <small>Ukuran 50 x 35 cm</small>
    <div class="row">
      <strong><?= rp($h[7]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=7">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 8 (Grand Opening) -->
  <article class="card">
    <img class="foto" src="images/produk8.jpeg" alt="Produk 8">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 8</h3>
    <p>Papan akrilik, bertuliskan nama usaha dan ucapan pilihan Anda.</p>
    <small>Ukuran 80 x 50 cm</small>
    <div class="row">
      <strong><?= rp($h[8]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=8">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 9 (Grand Opening) -->
  <article class="card">
    <img class="foto" src="images/produk9.jpeg" alt="Produk 9">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 9</h3>
    <p>Papan akrilik, bertuliskan nama usaha dan ucapan pilihan Anda.</p>
    <small>Ukuran 80 x 50 cm</small>
    <div class="row">
      <strong><?= rp($h[9]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=9">Pesan</a>
    </div>
  </article>

  <!-- PRODUK 10 (Grand Opening) -->
  <article class="card">
    <img class="foto" src="images/produk10.jpeg" alt="Produk 10">
    <span class="tag">Papan Akrilik</span>
    <h3>Produk 10</h3>
    <p>Papan akrilik, bertuliskan nama usaha dan ucapan pilihan Anda.</p>
    <small>Ukuran 80 x 50 cm</small>
    <div class="row">
      <strong><?= rp($h[10]) ?></strong>
      <a class="btn kecil" href="pesan.php?id=10">Pesan</a>
    </div>
  </article>

</div>
<?php foot(); ?>
