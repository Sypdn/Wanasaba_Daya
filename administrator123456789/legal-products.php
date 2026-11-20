<?php
$adminPage = 'legal-products';
require __DIR__ . '/header.php';

$edit = null;
if (isset($_GET['edit'])) {
    $statement = db()->prepare("SELECT * FROM legal_products WHERE id = ?");
    $statement->execute([(int)$_GET['edit']]);
    $edit = $statement->fetch() ?: null;
}

$form = [
    'product_type' => $edit['product_type'] ?? '',
    'law_number' => $edit['law_number'] ?? '',
    'year' => (string)($edit['year'] ?? date('Y')),
    'title' => $edit['title'] ?? '',
    'summary' => $edit['summary'] ?? '',
    'document_url' => $edit['document_url'] ?? '',
];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        db()->prepare("DELETE FROM legal_products WHERE id = ?")->execute([(int)$_POST['delete_id']]);
        header('Location: legal-products.php');
        exit;
    }

    foreach ($form as $key => $value) {
        $form[$key] = trim((string)($_POST[$key] ?? ''));
    }

    $year = filter_var($form['year'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1900, 'max_range' => (int)date('Y') + 10],
    ]);

    if ($form['product_type'] === '' || $form['law_number'] === '' || $form['title'] === '') {
        $error = 'Jenis, nomor, dan judul produk hukum wajib diisi.';
    } elseif ($year === false) {
        $error = 'Tahun harus berupa angka yang valid.';
    } elseif (!filter_var($form['document_url'], FILTER_VALIDATE_URL) ||
        !in_array(strtolower((string)parse_url($form['document_url'], PHP_URL_SCHEME)), ['http', 'https'], true)) {
        $error = 'Tautan dokumen harus berupa URL lengkap yang diawali http:// atau https://.';
    } else {
        $values = [
            $form['product_type'],
            $form['law_number'],
            $year,
            $form['title'],
            $form['summary'],
            $form['document_url'],
        ];

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $values[] = $id;
            db()->prepare("UPDATE legal_products SET product_type = ?, law_number = ?, year = ?, title = ?, summary = ?, document_url = ? WHERE id = ?")->execute($values);
        } else {
            db()->prepare("INSERT INTO legal_products (product_type, law_number, year, title, summary, document_url) VALUES (?, ?, ?, ?, ?, ?)")->execute($values);
        }

        header('Location: legal-products.php');
        exit;
    }
}

$rows = legal_products();
?>
<div class="admin-head"><b>Produk Hukum</b></div>
<div class="admin-wrap">
    <div class="panel">
        <h2><?= $edit ? 'Edit' : 'Tambah' ?> produk hukum</h2>
        <?php if ($error !== ''): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? '0')) ?>">
            <div class="field">
                <label for="product_type">Jenis produk hukum</label>
                <input id="product_type" name="product_type" value="<?= e($form['product_type']) ?>" placeholder="Contoh: Peraturan Desa" required>
            </div>
            <div class="field">
                <label for="law_number">Nomor</label>
                <input id="law_number" name="law_number" value="<?= e($form['law_number']) ?>" placeholder="Contoh: 1 Tahun 2026" required>
            </div>
            <div class="field">
                <label for="year">Tahun</label>
                <input id="year" type="number" name="year" min="1900" max="<?= (int)date('Y') + 10 ?>" value="<?= e($form['year']) ?>" required>
            </div>
            <div class="field">
                <label for="title">Judul</label>
                <input id="title" name="title" value="<?= e($form['title']) ?>" maxlength="200" required>
            </div>
            <div class="field full">
                <label for="summary">Ringkasan</label>
                <textarea id="summary" name="summary"><?= e($form['summary']) ?></textarea>
            </div>
            <div class="field full">
                <label for="document_url">Tautan dokumen</label>
                <input id="document_url" type="url" name="document_url" value="<?= e($form['document_url']) ?>" maxlength="1000" placeholder="https://..." required>
                <small class="field-help">Masukkan tautan dokumen yang dapat diakses publik.</small>
            </div>
            <div class="actions">
                <button class="btn btn-primary">Simpan</button>
                <?php if ($edit): ?><a class="btn btn-muted" href="legal-products.php">Batal</a><?php endif; ?>
            </div>
        </form>
    </div>

    <div class="panel table-wrap">
        <h2>Daftar produk hukum</h2>
        <table class="table">
            <tr><th>Jenis / Nomor</th><th>Tahun</th><th>Judul</th><th>Aksi</th></tr>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['product_type']) ?><br><?= e($row['law_number']) ?></td>
                    <td><?= e((string)$row['year']) ?></td>
                    <td><?= e($row['title']) ?></td>
                    <td class="actions">
                        <a class="btn btn-muted" href="?edit=<?=(int)$row['id']?>">Edit</a>
                        <form method="post" onsubmit="return confirm('Hapus produk hukum ini?')">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="delete_id" value="<?=(int)$row['id']?>">
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="4">Belum ada produk hukum.</td></tr><?php endif; ?>
        </table>
    </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
