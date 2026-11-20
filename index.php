<?php
$title = 'Beranda';
$page = 'home';
$css = 'beranda.css';
require __DIR__ . '/includes/header.php';
$population = db()->query("SELECT COUNT(*) AS residents,
  COALESCE(SUM(CASE WHEN gender='Laki-laki' THEN 1 ELSE 0 END),0) AS male,
  COALESCE(SUM(CASE WHEN is_head_of_household=1 THEN 1 ELSE 0 END),0) AS households,
  COALESCE(SUM(CASE WHEN gender='Perempuan' THEN 1 ELSE 0 END),0) AS female,
  COALESCE(SUM(CASE WHEN residency_status='Sementara' THEN 1 ELSE 0 END),0) AS temporary,
  COALESCE(SUM(CASE WHEN is_mutation=1 THEN 1 ELSE 0 END),0) AS mutations
  FROM residents")->fetch();
?>
<main id="utama">
  <section class="hero">
    <svg class="motif" viewBox="0 0 400 400" aria-hidden="true" focusable="false">
      <path d="M200 10 L390 200 L200 390 L10 200Z"/>
      <path d="M200 50 L350 200 L200 350 L50 200Z"/>
      <path d="M200 90 L310 200 L200 310 L90 200Z"/>
      <path d="M200 130 L270 200 L200 270 L130 200Z"/>
      <path class="core" d="M200 170 L230 200 L200 230 L170 200Z"/>
    </svg>
    <div class="wrap hero-in">
      <h1>Wanasaba Daya</h1>
      <p class="lead">Desa di Kecamatan Wanasaba, Kabupaten Lombok Timur, Nusa Tenggara Barat. Sampaikan kritik dan saran, baca kabar desa, dan hubungi kantor desa dari satu tempat.</p>
      <div class="hero-actions">
        <a class="btn btn-gold" href="kritik-saran">Kirim kritik atau saran</a>
        <a class="btn btn-line" href="kabar">Baca kabar desa</a>
      </div>
    </div>
    <div class="tenun" aria-hidden="true"></div>
  </section>
  <section class="population section section-alt" aria-labelledby="h-penduduk">
    <div class="wrap">
      <h2 id="h-penduduk">Data penduduk</h2>
      <div class="population-grid">
        <article class="population-item"><span>Penduduk</span><strong><?= number_format((int)$population['residents'], 0, ',', '.') ?></strong></article>
        <article class="population-item"><span>Laki-laki</span><strong><?= number_format((int)$population['male'], 0, ',', '.') ?></strong></article>
        <article class="population-item"><span>Kepala keluarga</span><strong><?= number_format((int)$population['households'], 0, ',', '.') ?></strong></article>
        <article class="population-item"><span>Perempuan</span><strong><?= number_format((int)$population['female'], 0, ',', '.') ?></strong></article>
        <article class="population-item"><span>Penduduk sementara</span><strong><?= number_format((int)$population['temporary'], 0, ',', '.') ?></strong></article>
        <article class="population-item"><span>Mutasi penduduk</span><strong><?= number_format((int)$population['mutations'], 0, ',', '.') ?></strong></article>
      </div>
    </div>
  </section>
  <section class="section" aria-labelledby="h-jalan">
    <div class="wrap">
      <h2 id="h-jalan">Yang bisa Anda lakukan di sini</h2>
      <div class="jalan">
        <a class="jalan-item" href="kritik-saran"><span class="berlian" aria-hidden="true"></span><h3>Kritik dan saran</h3><p>Sampaikan masukan untuk pelayanan dan pembangunan desa.</p></a>
        <a class="jalan-item" href="kabar"><span class="berlian" aria-hidden="true"></span><h3>Membaca kabar desa</h3><p>Pengumuman dan kegiatan terbaru dari pemerintah desa.</p></a>
        <a class="jalan-item" href="profil"><span class="berlian" aria-hidden="true"></span><h3>Mengenal desa</h3><p>Data wilayah dan lembaga pendidikan di Wanasaba Daya.</p></a>
        <a class="jalan-item" href="pemerintahan"><span class="berlian" aria-hidden="true"></span><h3>Mengenal perangkat desa</h3><p>Kepala desa dan perangkat yang melayani warga.</p></a>
      </div>
    </div>
  </section>
  <section class="section section-alt" aria-labelledby="h-terbaru">
    <div class="wrap">
      <h2 id="h-terbaru">Kabar terbaru</h2>
      <div class="kabar-list">
      <?php foreach (latest_news(3) as $k): ?>
        <article class="kabar-item">
          <div class="kabar-meta"><span class="kategori"><?= e($k['category']) ?></span><?php if ($k['published_at']): ?><span class="tanggal"><?= e(date('d M Y', strtotime($k['published_at']))) ?></span><?php endif; ?></div>
          <div><?php if (!empty($k['photo'])): ?><img class="kabar-photo" src="<?= e($k['photo']) ?>" alt="Foto kabar: <?= e($k['title']) ?>" loading="lazy"><?php endif; ?><h3><?= e($k['title']) ?></h3><p><?= e($k['summary']) ?></p></div>
        </article>
      <?php endforeach; ?>
      <?php if (!latest_news(1)): ?><p class="kabar-kosong">Belum ada kabar desa.</p><?php endif; ?>
      </div>
      <p class="lihat-semua"><a class="btn btn-main" href="kabar">Lihat semua kabar</a></p>
    </div>
  </section>
  <section class="cta-band" aria-labelledby="h-cta">
    <div class="wrap">
      <div><h2 id="h-cta">Perlu bantuan?</h2><p>Datang langsung ke kantor desa atau kirim pertanyaan lewat WhatsApp.</p></div>
      <div class="cta-aksi">
        <?php $wa = whatsapp_url('Halo, saya warga Desa Wanasaba Daya. Saya ingin bertanya.'); ?>
        <?php if ($wa): ?><a class="btn btn-gold" href="<?= e($wa) ?>" target="_blank" rel="noopener">Kirim pesan WhatsApp</a><?php else: ?><span class="btn btn-gold" aria-disabled="true">WhatsApp belum diisi</span><?php endif; ?>
        <a class="btn btn-line" href="kontak">Lihat kontak lengkap</a>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
