<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/functions.php';
$page = $page ?? '';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= page_title($title ?? '') ?></title>
<meta name="description" content="Website resmi Desa Wanasaba Daya, Kecamatan Wanasaba, Kabupaten Lombok Timur.">
<link rel="icon" type="image/png" href="logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Young+Serif&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/base.css?v=13">
<?php if (!empty($css)) : ?><link rel="stylesheet" href="css/<?= e($css) ?>?v=9"><?php endif; ?>
</head>
<body>
<a class="skip" href="#utama">Lewati ke isi halaman</a>
<header class="topbar">
  <div class="wrap topbar-in">
    <a class="brand" href="beranda" aria-label="Beranda Desa Wanasaba Daya">
      <img src="logo.png" alt="" width="38" height="38">
      <span class="brand-text"><strong>Desa Wanasaba Daya</strong><small>Kabupaten Lombok Timur</small></span>
    </a>
    <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-utama">
      <span></span><span></span><span></span>
    </button>
    <nav class="nav" id="menu-utama" aria-label="Menu utama">
      <a href="beranda" <?= $page==='home'?'aria-current="page"':'' ?>>Beranda</a>
      <a href="kritik-saran" <?= $page==='layanan'?'aria-current="page"':'' ?>>Kritik &amp; Saran</a>
      <a href="kabar" <?= $page==='kabar'?'aria-current="page"':'' ?>>Kabar desa</a>
      <a href="produk-hukum" <?= $page==='produk-hukum'?'aria-current="page"':'' ?>>Produk hukum</a>
      <a href="profil" <?= $page==='profil'?'aria-current="page"':'' ?>>Profil</a>
      <a href="pemerintahan" <?= $page==='pemerintahan'?'aria-current="page"':'' ?>>STOK</a>
      <a href="kontak" <?= $page==='kontak'?'aria-current="page"':'' ?>>Kontak</a>
    </nav>
  </div>
</header>
