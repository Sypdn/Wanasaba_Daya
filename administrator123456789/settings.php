<?php
$adminPage='settings'; require __DIR__.'/header.php';
$keys=['tentang_desa','sejarah','visi','misi','kecamatan','kabupaten','provinsi','kode_pos','luas_wilayah','jumlah_dusun','alamat_jalan','jam_layanan','whatsapp'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  foreach($keys as $key){$st=db()->prepare("INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");$st->execute([$key,trim($_POST[$key]??'')]);}
  $msg='Data profil dan kontak berhasil disimpan.';
}
?>
<div class="admin-head"><b>Profil & Kontak</b></div><div class="admin-wrap"><?php if(isset($msg)): ?><div class="notice"><?=e($msg)?></div><?php endif; ?>
<form method="post" class="panel"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="form-grid">
<?php foreach($keys as $key): $labels=['tentang_desa'=>'Tentang desa','sejarah'=>'Sejarah','visi'=>'Visi','misi'=>'Misi','kecamatan'=>'Kecamatan','kabupaten'=>'Kabupaten','provinsi'=>'Provinsi','kode_pos'=>'Kode pos','luas_wilayah'=>'Luas wilayah','jumlah_dusun'=>'Jumlah dusun','alamat_jalan'=>'Alamat kantor desa','jam_layanan'=>'Jam pelayanan','whatsapp'=>'Nomor WhatsApp']; ?>
<div class="field <?=in_array($key,['tentang_desa','sejarah','visi','misi','alamat_jalan','jam_layanan'])?'full':''?>"><label for="setting-<?=e($key)?>"><?=e($labels[$key])?></label><?php $v=setting($key); if(in_array($key,['tentang_desa','sejarah','visi','misi'])): ?><textarea id="setting-<?=e($key)?>" name="<?=e($key)?>"><?=e($v)?></textarea><?php else: ?><input id="setting-<?=e($key)?>" name="<?=e($key)?>" value="<?=e($v)?>"><?php endif; ?></div>
<?php endforeach; ?></div><button class="btn btn-primary">Simpan</button></form></div>
<?php require __DIR__.'/footer.php'; ?>
