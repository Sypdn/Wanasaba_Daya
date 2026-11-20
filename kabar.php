<?php
$title='Kabar desa'; $page='kabar'; $css='kabar.css';
require __DIR__ . '/includes/header.php';
$filter = trim($_GET['kategori'] ?? '');
$news = all_news();
$categories = array_values(array_unique(array_column($news, 'category')));
?>
<main id="utama">
<section class="page-head"><div class="wrap"><h1>Kabar desa</h1><p class="lead">Pengumuman dan kegiatan terbaru dari pemerintah desa.</p></div><div class="tenun" aria-hidden="true"></div></section>
<section class="section"><div class="wrap">
<div class="chips" role="group" aria-label="Saring kabar">
<a class="chip" aria-pressed="<?= $filter===''?'true':'false' ?>" href="kabar">Semua</a>
<?php foreach($categories as $c): ?><a class="chip" aria-pressed="<?= $filter===$c?'true':'false' ?>" href="kabar?kategori=<?= urlencode($c) ?>"><?= e($c) ?></a><?php endforeach; ?>
</div>
<div class="kabar-list">
<?php $shown=0; foreach($news as $k): if($filter!=='' && $filter!==$k['category']) continue; $shown++; ?>
<article class="kabar-item"><div class="kabar-meta"><span class="kategori"><?= e($k['category']) ?></span><?php if($k['published_at']): ?><span class="tanggal"><?= e(date('d M Y',strtotime($k['published_at']))) ?></span><?php endif; ?></div><div><?php if(!empty($k['photo'])): ?><img class="kabar-photo" src="<?= e($k['photo']) ?>" alt="Foto kabar: <?= e($k['title']) ?>" loading="lazy"><?php endif; ?><h3><?= e($k['title']) ?></h3><p><?= nl2br(e($k['summary'])) ?></p></div></article>
<?php endforeach; if(!$shown): ?><p class="kabar-kosong">Belum ada kabar di kategori ini.</p><?php endif; ?>
</div></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
