<?php
$title='Pemerintahan'; $page='pemerintahan'; $css='pemerintahan.css'; require __DIR__ . '/includes/header.php';
$officials=db()->query("SELECT * FROM officials ORDER BY sort_order ASC,id ASC")->fetchAll();
$kades='';
foreach($officials as $o) if($o['position']==='Kepala Desa') {$kades=$o; break;}
?>
<main id="utama"><section class="page-head"><div class="wrap"><h1>STOK desa</h1><p class="lead">Perangkat desa yang melayani warga. Data ini dikelola melalui menu admin.</p></div><div class="tenun" aria-hidden="true"></div></section>
<section class="section"><div class="wrap"><h2>Kepala desa</h2><div class="kades"><div class="foto"><?= $kades && $kades['photo'] ? '<img src="'.e($kades['photo']).'" alt="Foto '.e($kades['name'] ?: 'Kepala Desa').'">':'<span aria-hidden="true">Foto</span>' ?></div><div><h3>Kepala Desa</h3><p><?= $kades ? e($kades['name']) : '<span class="kosong-teks">Belum diisi</span>' ?></p></div></div>
<h2 class="bagian-2">Perangkat desa</h2>
<ul class="perangkat">
<?php foreach($officials as $o): if($o['position']==='Kepala Desa') continue; ?>
	<li>
		<?php if ($o['photo']): ?><img class="perangkat-foto" src="<?= e($o['photo']) ?>" alt="Foto <?= e($o['name'] ?: $o['position']) ?>" loading="lazy"><?php else: ?><span class="berlian" aria-hidden="true"></span><?php endif; ?>
		<div><strong><?= e($o['position']) ?></strong><?= $o['name'] ? '<span>'.e($o['name']).'</span>':'<span class="kosong-teks">Belum diisi</span>' ?></div>
	</li>
<?php endforeach; ?>
</ul>
</div></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
