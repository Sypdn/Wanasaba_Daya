<?php $adminPage='dashboard'; require __DIR__.'/header.php';
$counts=[
'Kabar'=>db()->query("SELECT COUNT(*) c FROM news")->fetch()['c'],
'Pelayanan'=>db()->query("SELECT COUNT(*) c FROM feedback")->fetch()['c'],
'Perangkat'=>db()->query("SELECT COUNT(*) c FROM officials")->fetch()['c'],
'Sekolah'=>db()->query("SELECT COUNT(*) c FROM schools")->fetch()['c'],
];
?>
<div class="page-heading"><div><span class="eyebrow">RINGKASAN</span><h1>Dashboard Admin</h1><p>Kelola informasi publik Desa Wanasaba Daya dari satu tempat.</p></div><a class="btn btn-primary" href="../beranda" target="_blank">Lihat website <span aria-hidden="true">&#8599;</span></a></div>
<div class="admin-wrap"><div class="cards"><?php foreach($counts as $k=>$v): ?><div class="card"><span class="card-label"><?=e($k)?></span><b><?=e((string)$v)?></b><span class="card-caption">Total data tersimpan</span></div><?php endforeach; ?></div>
<div class="panel welcome-panel"><span class="eyebrow">PUSAT KONTROL</span><h2>Halo, <?=e($_SESSION['admin_name']??'Admin')?>.</h2><p>Gunakan menu di samping untuk memperbarui konten website desa dengan cepat dan teratur.</p></div></div>
<?php require __DIR__.'/footer.php'; ?>
