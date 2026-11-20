<?php
$title='Kontak'; $page='kontak'; $css='kontak.css'; require __DIR__ . '/includes/header.php';
$wa=whatsapp_url('Halo, saya warga Desa Wanasaba Daya. Saya ingin bertanya.');
$peta='https://www.google.com/maps/search/?api=1&query='.rawurlencode('Kantor Desa Wanasaba Daya, Wanasaba, Lombok Timur');
?>
<main id="utama"><section class="page-head"><div class="wrap"><h1>Hubungi kantor desa</h1><p class="lead">Datang langsung ke kantor desa, kirim pertanyaan lewat WhatsApp, atau sampaikan kritik dan saran melalui formulir.</p></div><div class="tenun" aria-hidden="true"></div></section>
<section class="section"><div class="wrap kontak-grid"><div><h2>Cara menghubungi</h2><p class="intro">Gunakan WhatsApp untuk bertanya langsung, atau kirim masukan melalui formulir Kritik dan Saran.</p><div class="kontak-aksi"><?php if($wa): ?><a class="btn btn-main" href="<?=e($wa)?>" target="_blank" rel="noopener">Kirim pesan WhatsApp</a><?php else: ?><span class="btn btn-main" aria-disabled="true">WhatsApp belum diisi</span><?php endif; ?><a class="btn btn-line-terang" href="kritik-saran">Kirim Kritik &amp; Saran</a><a class="btn btn-line-terang" href="<?=e($peta)?>" target="_blank" rel="noopener">Buka di Google Maps</a></div></div>
<dl class="kontak-list"><div><dt>Wilayah</dt><dd>Kecamatan Wanasaba, Kabupaten Lombok Timur, Nusa Tenggara Barat <?=e(setting('kode_pos','83658'))?></dd></div><div><dt>Alamat kantor desa</dt><dd><?=empty_text(setting('alamat_jalan'))?></dd></div><div><dt>Jam pelayanan</dt><dd><?=empty_text(setting('jam_layanan'))?></dd></div><div><dt>WhatsApp</dt><dd><?= $wa ? ''.e(preg_replace('/\D+/','',setting('whatsapp'))) : '<span class="kosong-teks">Belum diisi</span>' ?></dd></div></dl>
</div></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
