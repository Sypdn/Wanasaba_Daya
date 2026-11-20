<?php
$title='Profil'; $page='profil'; $css='profil.css'; require __DIR__ . '/includes/header.php';
$populationCount = (int)db()->query('SELECT COUNT(*) FROM residents')->fetchColumn();
$fields = ['Kecamatan'=>'kecamatan','Kabupaten'=>'kabupaten','Provinsi'=>'provinsi','Kode pos'=>'kode_pos','Jumlah penduduk'=>'penduduk','Luas wilayah'=>'luas_wilayah','Jumlah dusun'=>'jumlah_dusun'];
$schools=db()->query("SELECT * FROM schools ORDER BY id ASC")->fetchAll();
?>
<main id="utama"><section class="page-head"><div class="wrap"><h1>Profil desa</h1><p class="lead">Data wilayah dan lembaga pendidikan di Desa Wanasaba Daya.</p></div><div class="tenun" aria-hidden="true"></div></section>
<section class="section"><div class="wrap">
	<div class="profil-about"><h2>Tentang desa</h2><p class="intro"><?= nl2br(e(setting('tentang_desa','Wanasaba Daya berada di Kecamatan Wanasaba, Kabupaten Lombok Timur, Nusa Tenggara Barat.'))) ?></p></div>
	<div class="profil-prinsip" aria-label="Sejarah, visi, dan misi">
		<section class="prinsip-item"><h2>Sejarah</h2><p><?= setting('sejarah') !== '' ? nl2br(e(setting('sejarah'))) : '<span class="kosong-teks">Belum diisi.</span>' ?></p></section>
		<section class="prinsip-item"><h2>Visi</h2><p><?= setting('visi') !== '' ? nl2br(e(setting('visi'))) : '<span class="kosong-teks">Belum diisi.</span>' ?></p></section>
		<section class="prinsip-item"><h2>Misi</h2><p><?= setting('misi') !== '' ? nl2br(e(setting('misi'))) : '<span class="kosong-teks">Belum diisi.</span>' ?></p></section>
	</div>
	<div class="profil-grid"><div><dl class="data"><?php foreach($fields as $label=>$key): ?><dt><?= e($label) ?></dt><dd><?= $key === 'penduduk' ? number_format($populationCount, 0, ',', '.') : empty_text(setting($key)) ?></dd><?php endforeach; ?></dl><h3>Lembaga pendidikan</h3><ul class="sekolah"><?php foreach($schools as $s): ?><li><strong><?= e($s['name']) ?></strong><small><?= e($s['address']) ?></small></li><?php endforeach; ?></ul></div></div>
</div></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
