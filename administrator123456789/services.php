<?php
$adminPage='services'; require __DIR__.'/header.php';
if(isset($_GET['edit'])){$st=db()->prepare("SELECT * FROM services WHERE id=?");$st->execute([(int)$_GET['edit']]);$edit=$st->fetch();}else{$edit=null;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(isset($_POST['delete_id'])){db()->prepare("DELETE FROM services WHERE id=?")->execute([(int)$_POST['delete_id']]);header('Location: services.php');exit;}
 $id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$desc=trim($_POST['description']??'');$reqs=array_filter(array_map('trim',preg_split('/\r\n|\r|\n/',$_POST['requirements']??'')));
 if($id){db()->prepare("UPDATE services SET name=?,description=? WHERE id=?")->execute([$name,$desc,$id]);db()->prepare("DELETE FROM service_requirements WHERE service_id=?")->execute([$id]);}else{$st=db()->prepare("INSERT INTO services(name,description) VALUES(?,?)");$st->execute([$name,$desc]);$id=(int)db()->lastInsertId();}
 $st=db()->prepare("INSERT INTO service_requirements(service_id,requirement) VALUES(?,?)");foreach($reqs as $r)$st->execute([$id,$r]);header('Location: services.php');exit;
}
$rows=services();
?>
<div class="admin-head"><b>Layanan Surat</b></div><div class="admin-wrap"><div class="panel"><h2><?= $edit?'Edit':'Tambah' ?> layanan</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=e($edit['id']??'0')?>"><div class="field"><label>Nama layanan</label><input name="name" value="<?=e($edit['name']??'')?>" required></div><div class="field"><label>Deskripsi</label><textarea name="description"><?=e($edit['description']??'')?></textarea></div><div class="field"><label>Syarat (satu per baris)</label><textarea name="requirements"><?php if($edit) echo e(implode("\n",service_requirements((int)$edit['id']))); ?></textarea></div><button class="btn btn-primary">Simpan</button></form></div>
<div class="panel table-wrap"><table class="table"><tr><th>Layanan</th><th>Syarat</th><th>Aksi</th></tr><?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=count(service_requirements((int)$r['id']))?></td><td class="actions"><a class="btn btn-muted" href="?edit=<?=(int)$r['id']?>">Edit</a><form method="post" onsubmit="return confirm('Hapus layanan?')"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="delete_id" value="<?=(int)$r['id']?>"><button class="btn btn-danger">Hapus</button></form></td></tr><?php endforeach; ?></table></div></div>
<?php require __DIR__.'/footer.php'; ?>
