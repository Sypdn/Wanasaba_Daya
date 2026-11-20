<?php
$adminPage = 'officials';
require_once __DIR__ . '/auth.php';
require_admin();

$edit = null;
$error = '';
$form = ['id' => '0', 'position' => '', 'name' => '', 'sort_order' => '0', 'photo' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    if (isset($_POST['delete_id'])) {
        db()->prepare('DELETE FROM officials WHERE id=?')->execute([(int)$_POST['delete_id']]);
        header('Location: officials.php');
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);
    $position = trim((string)($_POST['position'] ?? ''));
    $name = trim((string)($_POST['name'] ?? ''));
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $oldPhoto = '';

    if ($id > 0) {
        $statement = db()->prepare('SELECT photo FROM officials WHERE id=?');
        $statement->execute([$id]);
        $oldPhoto = (string)($statement->fetchColumn() ?: '');
    }

    $newPhoto = '';
    $upload = $_FILES['photo'] ?? null;
    if ($position === '') {
        $error = 'Jabatan wajib diisi.';
    } elseif ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($upload['error'] !== UPLOAD_ERR_OK) {
            $error = 'Foto gagal diunggah. Coba pilih ulang file foto.';
        } elseif ($upload['size'] > 5 * 1024 * 1024) {
            $error = 'Ukuran foto maksimal 5 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($upload['tmp_name']);
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($extensions[$mime]) || getimagesize($upload['tmp_name']) === false) {
                $error = 'Format foto harus JPEG, PNG, atau WebP.';
            } else {
                $uploadDirectory = __DIR__ . '/../uploads/officials';
                if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                    $error = 'Folder penyimpanan foto tidak dapat dibuat.';
                } else {
                    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                    if (!move_uploaded_file($upload['tmp_name'], $uploadDirectory . '/' . $filename)) {
                        $error = 'Foto gagal disimpan ke server.';
                    } else {
                        $newPhoto = 'uploads/officials/' . $filename;
                    }
                }
            }
        }
    }

    if ($error === '') {
        $photo = $newPhoto !== '' ? $newPhoto : $oldPhoto;
        try {
            if ($id > 0) {
                db()->prepare('UPDATE officials SET position=?,name=?,photo=?,sort_order=? WHERE id=?')->execute([$position, $name, $photo ?: null, $sortOrder, $id]);
            } else {
                db()->prepare('INSERT INTO officials(position,name,photo,sort_order) VALUES(?,?,?,?)')->execute([$position, $name, $photo ?: null, $sortOrder]);
            }
            if ($newPhoto !== '' && strpos($oldPhoto, 'uploads/officials/') === 0) {
                $oldPath = __DIR__ . '/../' . $oldPhoto;
                if (is_file($oldPath)) unlink($oldPath);
            }
            header('Location: officials.php');
            exit;
        } catch (Throwable $exception) {
            error_log('Saving official failed: ' . $exception->getMessage());
            if ($newPhoto !== '' && is_file(__DIR__ . '/../' . $newPhoto)) unlink(__DIR__ . '/../' . $newPhoto);
            $error = 'Data pemerintahan gagal disimpan. Periksa koneksi database.';
        }
    }

    $form = ['id' => (string)$id, 'position' => $position, 'name' => $name, 'sort_order' => (string)$sortOrder, 'photo' => $oldPhoto];
} elseif (isset($_GET['edit'])) {
    $statement = db()->prepare('SELECT * FROM officials WHERE id=?');
    $statement->execute([(int)$_GET['edit']]);
    $edit = $statement->fetch();
    if ($edit) {
        foreach ($form as $key => $value) {
            if (array_key_exists($key, $edit)) $form[$key] = (string)$edit[$key];
        }
    }
}

$rows = db()->query('SELECT * FROM officials ORDER BY sort_order,id')->fetchAll();
require __DIR__ . '/header.php';
?>
<div class="admin-head"><b>Pemerintahan</b></div>
<div class="admin-wrap">
  <div class="panel">
    <h2><?= (int)$form['id'] > 0 ? 'Edit' : 'Tambah' ?> perangkat</h2>
    <?php if ($error !== ''): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form-grid">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= e($form['id']) ?>">
      <div class="field"><label for="position">Jabatan</label><input id="position" name="position" value="<?= e($form['position']) ?>" required></div>
      <div class="field"><label for="name"><?= $form['position'] === 'Kepala Desa' ? 'Nama Kepala Desa' : 'Nama' ?></label><input id="name" name="name" value="<?= e($form['name']) ?>"></div>
    <div class="field"><label for="photo">Foto (JPEG, PNG, WebP; maks. 5 MB)</label><input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"><small class="field-help">Foto dapat dipotong menjadi kotak 1:1. Jika fitur crop tidak termuat, foto asli tetap dapat disimpan.</small></div>
    <div class="field official-photo-preview" id="photoPreview" <?= $form['photo'] === '' ? 'hidden' : '' ?>><span class="field-label" id="photoPreviewLabel"><?= $form['photo'] === '' ? 'Pratinjau hasil crop' : 'Foto saat ini' ?></span><img id="photoPreviewImage" src="<?= $form['photo'] !== '' ? '../' . e($form['photo']) : '' ?>" alt="Foto <?= e($form['name'] ?: $form['position']) ?>"></div>
      <div class="field"><label for="sort_order">Urutan</label><input id="sort_order" type="number" name="sort_order" value="<?= e($form['sort_order']) ?>"></div>
      <div class="actions"><button class="btn btn-primary">Simpan</button><?php if ((int)$form['id'] > 0): ?><a class="btn btn-muted" href="officials.php">Batal</a><?php endif; ?></div>
    </form>
  </div>
  <div class="panel table-wrap">
    <table class="table"><thead><tr><th>Jabatan</th><th>Nama</th><th>Foto</th><th>Aksi</th></tr></thead><tbody>
      <?php foreach ($rows as $row): ?><tr>
        <td><?= e($row['position']) ?></td><td><?= e($row['name'] ?: 'Belum diisi') ?></td><td><?= $row['photo'] ? 'Tersedia' : 'Belum ada' ?></td>
        <td class="actions"><a class="btn btn-muted" href="?edit=<?= (int)$row['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus data?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="delete_id" value="<?= (int)$row['id'] ?>"><button class="btn btn-danger">Hapus</button></form></td>
      </tr><?php endforeach; ?>
    </tbody></table>
  </div>
</div>
<dialog class="photo-crop-dialog" id="photoCropDialog" aria-labelledby="photoCropTitle">
    <div class="crop-dialog-head">
        <div><h2 id="photoCropTitle">Potong foto</h2><p>Geser dan atur zoom untuk memilih bagian foto berbentuk bulat.</p></div>
        <button type="button" class="crop-close" id="cancelCrop" aria-label="Tutup crop" title="Tutup">&times;</button>
    </div>
    <div class="crop-stage"><img id="cropImage" alt="Foto yang sedang dipotong"></div>
    <div class="crop-dialog-foot">
        <div class="crop-tools" aria-label="Kontrol crop">
            <button type="button" data-crop-action="rotate-left" aria-label="Putar ke kiri" title="Putar ke kiri">&#8634;</button>
            <button type="button" data-crop-action="zoom-out" aria-label="Perkecil" title="Perkecil">&minus;</button>
            <button type="button" data-crop-action="zoom-in" aria-label="Perbesar" title="Perbesar">+</button>
            <button type="button" data-crop-action="rotate-right" aria-label="Putar ke kanan" title="Putar ke kanan">&#8635;</button>
            <button type="button" data-crop-action="reset" aria-label="Atur ulang" title="Atur ulang">&#8635;</button>
        </div>
        <div class="crop-actions"><button type="button" class="btn btn-muted" id="cancelCropAction">Batal</button><button type="button" class="btn btn-primary" id="applyCrop">Gunakan foto</button></div>
    </div>
</dialog>
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js" defer></script>
<script src="officials-cropper.js" defer></script>
<?php require __DIR__ . '/footer.php'; ?>