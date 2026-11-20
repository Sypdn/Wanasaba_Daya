<?php
$adminPage = 'feedback';
require_once __DIR__ . '/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['delete_id'])) {
        db()->prepare('DELETE FROM feedback WHERE id=?')->execute([(int)$_POST['delete_id']]);
    } elseif ($id > 0 && ($_POST['action'] ?? '') === 'read') {
        db()->prepare("UPDATE feedback SET status='Dibaca' WHERE id=?")->execute([$id]);
    }
    $query = trim((string)($_POST['q'] ?? ''));
    header('Location: feedback.php' . ($query !== '' ? '?q=' . rawurlencode($query) : ''));
    exit;
}

$search = trim((string)($_GET['q'] ?? ''));
if ($search !== '') {
    $statement = db()->prepare('SELECT * FROM feedback WHERE reporter_name LIKE ? ORDER BY created_at DESC,id DESC');
    $statement->execute(['%' . $search . '%']);
    $messages = $statement->fetchAll();
} else {
    $messages = db()->query('SELECT * FROM feedback ORDER BY created_at DESC,id DESC')->fetchAll();
}
$newCount = (int)db()->query("SELECT COUNT(*) FROM feedback WHERE status='Baru'")->fetchColumn();
$whatsappLink = static function (string $number): string {
  $digits = preg_replace('/\D+/', '', $number);
  if (str_starts_with($digits, '0')) $digits = '62' . substr($digits, 1);
  return $digits;
};
require __DIR__ . '/header.php';
?>
<div class="page-heading"><div><span class="eyebrow">PESAN WARGA</span><h1>Pelayanan</h1><p>Kritik dan saran yang dikirim melalui website.</p></div></div>
<div class="admin-wrap">
  <div class="panel table-wrap">
    <div class="resident-list-head"><div><h2>Pesan masuk</h2><p><?= count($messages) ?> pesan ditampilkan · <?= $newCount ?> belum dibaca</p></div></div>
    <form method="get" class="resident-search">
      <label class="sr-only" for="feedback-search">Cari nama pelapor</label>
      <span class="resident-search-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.8" cy="10.8" r="6.5"/><path d="m16 16 4.2 4.2"/></svg></span>
      <input id="feedback-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Cari nama pelapor" autocomplete="off">
      <?php if ($search !== ''): ?><a class="resident-search-reset" href="feedback.php" aria-label="Reset pencarian" title="Reset pencarian">&times;</a><?php endif; ?>
      <button class="btn btn-primary"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.5"/><path d="m16 16 4.2 4.2"/></svg><span>Cari</span></button>
    </form>
    <table class="table feedback-table">
      <thead><tr><th>Tanggal</th><th>Pelapor</th><th>Jenis</th><th>Pesan</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($messages as $message): ?>
        <tr>
          <td><?= e(date('d-m-Y H:i', strtotime($message['created_at']))) ?></td>
          <td><strong><?= e($message['reporter_name']) ?></strong><a class="feedback-whatsapp" href="https://wa.me/<?= e($whatsappLink($message['whatsapp'])) ?>" target="_blank" rel="noopener"><?= e($message['whatsapp']) ?></a></td>
          <td><span class="feedback-tag feedback-tag-<?= strtolower(e($message['category'])) ?>"><?= e($message['category']) ?></span></td>
          <td class="feedback-message"><?= nl2br(e($message['message'])) ?></td>
          <td><span class="feedback-status <?= $message['status']==='Baru'?'is-new':'' ?>"><?= e($message['status']) ?></span></td>
          <td class="actions feedback-actions">
            <?php if ($message['status'] === 'Baru'): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$message['id'] ?>"><input type="hidden" name="action" value="read"><input type="hidden" name="q" value="<?= e($search) ?>"><button class="btn btn-muted">Tandai dibaca</button></form><?php endif; ?>
            <form method="post" onsubmit="return confirm('Hapus pesan ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="delete_id" value="<?= (int)$message['id'] ?>"><input type="hidden" name="q" value="<?= e($search) ?>"><button class="btn btn-danger">Hapus</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$messages): ?><tr><td colspan="6">Tidak ada pesan yang cocok.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>