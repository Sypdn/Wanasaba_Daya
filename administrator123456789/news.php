<?php
$adminPage = 'news';
require_once __DIR__ . '/auth.php';
require_admin();

$error = '';
$form = [
    'id' => '0',
    'category' => 'Pengumuman',
    'title' => '',
    'summary' => '',
    'published_at' => '',
    'photo' => '',
];
$removePhoto = static function (string $photo): void {
    if (preg_match('/\Auploads\/news\/[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $photo)) {
        $path = __DIR__ . '/../' . $photo;
        if (is_file($path)) unlink($path);
    }
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        $statement = db()->prepare('SELECT photo FROM news WHERE id=?');
        $statement->execute([$id]);
        $photo = (string)($statement->fetchColumn() ?: '');
        db()->prepare('DELETE FROM news WHERE id=?')->execute([$id]);
        $removePhoto($photo);
        header('Location: news.php');
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);
    $category = trim((string)($_POST['category'] ?? ''));
    $title = trim((string)($_POST['title'] ?? ''));
    $summary = trim((string)($_POST['summary'] ?? ''));
    $publishedAt = trim((string)($_POST['published_at'] ?? ''));
    $publishedAt = $publishedAt !== '' ? $publishedAt : null;
    $oldPhoto = '';

    if ($id > 0) {
        $statement = db()->prepare('SELECT photo FROM news WHERE id=?');
        $statement->execute([$id]);
        $existing = $statement->fetch();
        if (!$existing) {
            $error = 'Kabar yang akan diedit tidak ditemukan.';
        } else {
            $oldPhoto = (string)($existing['photo'] ?? '');
        }
    }

    if ($error === '' && ($category === '' || $title === '' || $summary === '')) {
        $error = 'Kategori, judul, dan ringkasan wajib diisi.';
    }

    $newPhoto = '';
    $upload = $_FILES['photo'] ?? null;
    if ($error === '' && $upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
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
                $uploadDirectory = __DIR__ . '/../uploads/news';
                if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                    $error = 'Folder penyimpanan foto tidak dapat dibuat.';
                } else {
                    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                    if (!move_uploaded_file($upload['tmp_name'], $uploadDirectory . '/' . $filename)) {
                        $error = 'Foto gagal disimpan ke server.';
                    } else {
                        $newPhoto = 'uploads/news/' . $filename;
                    }
                }
            }
        }
    }

    if ($error === '') {
        $photo = $newPhoto !== ''
            ? $newPhoto
            : (isset($_POST['remove_photo']) ? '' : $oldPhoto);
        try {
            if ($id > 0) {
                db()->prepare('UPDATE news SET category=?,title=?,summary=?,published_at=?,photo=? WHERE id=?')
                    ->execute([$category, $title, $summary, $publishedAt, $photo ?: null, $id]);
            } else {
                db()->prepare('INSERT INTO news(category,title,summary,published_at,photo) VALUES(?,?,?,?,?)')
                    ->execute([$category, $title, $summary, $publishedAt, $photo ?: null]);
            }
            if ($photo !== $oldPhoto) $removePhoto($oldPhoto);
            header('Location: news.php');
            exit;
        } catch (Throwable $exception) {
            error_log('Saving news failed: ' . $exception->getMessage());
            if ($newPhoto !== '') $removePhoto($newPhoto);
            $error = 'Kabar gagal disimpan. Periksa koneksi database.';
        }
    } elseif ($newPhoto !== '') {
        $removePhoto($newPhoto);
    }

    $form = [
        'id' => (string)$id,
        'category' => $category,
        'title' => $title,
        'summary' => $summary,
        'published_at' => $publishedAt ?? '',
        'photo' => $oldPhoto,
    ];
} elseif (isset($_GET['edit'])) {
    $statement = db()->prepare('SELECT * FROM news WHERE id=?');
    $statement->execute([(int)$_GET['edit']]);
    $edit = $statement->fetch();
    if ($edit) {
        foreach ($form as $key => $value) {
            if (array_key_exists($key, $edit)) $form[$key] = (string)$edit[$key];
        }
    }
}

$rows = all_news();
require __DIR__ . '/header.php';
?>
<div class="admin-head"><b>Kabar Desa</b></div>
<div class="admin-wrap">
  <div class="panel">
    <h2><?= (int)$form['id'] > 0 ? 'Edit' : 'Tambah' ?> kabar</h2>
    <?php if ($error !== ''): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form-grid">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= e($form['id']) ?>">
      <div class="field"><label for="category">Kategori</label><input id="category" name="category" value="<?= e($form['category']) ?>" required></div>
      <div class="field"><label for="published_at">Tanggal</label><input id="published_at" type="date" name="published_at" value="<?= e($form['published_at']) ?>"></div>
      <div class="field full"><label for="title">Judul</label><input id="title" name="title" value="<?= e($form['title']) ?>" required></div>
      <div class="field full"><label for="summary">Ringkasan</label><textarea id="summary" name="summary" required><?= e($form['summary']) ?></textarea></div>
      <div class="field full">
        <label for="photo">Foto (JPEG, PNG, WebP; maks. 5 MB)</label>
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        <small class="field-help">Kosongkan jika tidak ingin mengganti foto saat ini.</small>
        <?php if ($form['photo'] !== ''): ?>
          <div class="news-photo-preview"><img src="../<?= e($form['photo']) ?>" alt="Foto kabar saat ini"><label><input type="checkbox" name="remove_photo" value="1"> Hapus foto saat ini</label></div>
        <?php endif; ?>
      </div>
      <div class="actions"><button class="btn btn-primary">Simpan</button><?php if ((int)$form['id'] > 0): ?><a class="btn btn-muted" href="news.php">Batal</a><?php endif; ?></div>
    </form>
  </div>
  <div class="panel table-wrap">
    <h2>Daftar kabar</h2>
    <table class="table"><thead><tr><th>Tanggal</th><th>Kategori</th><th>Judul</th><th>Foto</th><th>Aksi</th></tr></thead><tbody>
      <?php foreach ($rows as $row): ?><tr>
        <td><?= e($row['published_at'] ? date('d-m-Y', strtotime($row['published_at'])) : '-') ?></td>
        <td><?= e($row['category']) ?></td><td><?= e($row['title']) ?></td><td><?= $row['photo'] ? 'Tersedia' : 'Belum ada' ?></td>
        <td class="actions"><a class="btn btn-muted" href="?edit=<?= (int)$row['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus kabar ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="delete_id" value="<?= (int)$row['id'] ?>"><button class="btn btn-danger">Hapus</button></form></td>
      </tr><?php endforeach; ?>
    </tbody></table>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
