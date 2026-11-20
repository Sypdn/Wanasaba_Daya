<?php
$adminPage = 'residents';
require_once __DIR__ . '/auth.php';
require_admin();
$dusunOptions = [
  'Dusun Karang Asem',
  'Dusun Lembak',
  'Dusun Gerisak',
  'Dusun Orong Balu',
  'Dusun Erot Makmur',
];

$edit = null;
$form = [
    'id' => '0', 'name' => '', 'nik' => '', 'kk_number' => '', 'gender' => '',
    'dusun' => '', 'rw' => '', 'rt' => '', 'is_head_of_household' => '0',
    'residency_status' => 'Tetap', 'is_mutation' => '0',
];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    if (isset($_POST['delete_id'])) {
        db()->prepare('DELETE FROM residents WHERE id=?')->execute([(int)$_POST['delete_id']]);
        header('Location: residents.php');
        exit;
    }

    foreach ($form as $key => $value) {
        if ($key === 'id') continue;
        $form[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : $value;
    }
    $form['id'] = (string)(int)($_POST['id'] ?? 0);
    $form['is_head_of_household'] = isset($_POST['is_head_of_household']) ? '1' : '0';
    $form['is_mutation'] = isset($_POST['is_mutation']) ? '1' : '0';

    if ($form['name'] === '' || $form['rw'] === '' || $form['rt'] === '') {
      $error = 'Nama, RW, dan RT wajib diisi.';
    } elseif (!preg_match('/^\d{16}$/', $form['nik']) || !preg_match('/^\d{16}$/', $form['kk_number'])) {
        $error = 'NIK dan nomor KK harus terdiri dari 16 angka.';
    } elseif (!in_array($form['gender'], ['Laki-laki', 'Perempuan'], true)) {
        $error = 'Pilih jenis kelamin yang tersedia.';
    } elseif (!in_array($form['dusun'], $dusunOptions, true)) {
      $error = 'Pilih dusun yang tersedia.';
    } elseif (!in_array($form['residency_status'], ['Tetap', 'Sementara'], true)) {
        $error = 'Pilih status penduduk yang tersedia.';
    } else {
        try {
            $values = [
                $form['name'], $form['nik'], $form['kk_number'], $form['gender'], $form['dusun'],
                $form['rw'], $form['rt'], (int)$form['is_head_of_household'], $form['residency_status'],
                (int)$form['is_mutation'],
            ];
            if ((int)$form['id'] > 0) {
                $values[] = (int)$form['id'];
                db()->prepare('UPDATE residents SET name=?,nik=?,kk_number=?,gender=?,dusun=?,rw=?,rt=?,is_head_of_household=?,residency_status=?,is_mutation=? WHERE id=?')->execute($values);
            } else {
                db()->prepare('INSERT INTO residents(name,nik,kk_number,gender,dusun,rw,rt,is_head_of_household,residency_status,is_mutation) VALUES(?,?,?,?,?,?,?,?,?,?)')->execute($values);
            }
            header('Location: residents.php');
            exit;
        } catch (PDOException $exception) {
            $error = (string)$exception->getCode() === '23000'
                ? 'NIK tersebut sudah terdaftar.'
                : 'Data warga gagal disimpan. Periksa koneksi database.';
        }
    }
} elseif (isset($_GET['edit'])) {
    $statement = db()->prepare('SELECT * FROM residents WHERE id=?');
    $statement->execute([(int)$_GET['edit']]);
    $edit = $statement->fetch();
    if ($edit) {
        foreach ($form as $key => $value) {
            if (array_key_exists($key, $edit)) $form[$key] = (string)$edit[$key];
        }
    }
}

$search = trim((string)($_GET['q'] ?? ''));
if ($search !== '') {
  $statement = db()->prepare('SELECT * FROM residents WHERE name LIKE ? OR nik LIKE ? OR kk_number LIKE ? ORDER BY id DESC');
  $term = '%' . $search . '%';
  $statement->execute([$term, $term, $term]);
  $rows = $statement->fetchAll();
} else {
  $rows = db()->query('SELECT * FROM residents ORDER BY id DESC')->fetchAll();
}
require __DIR__ . '/header.php';
?>
<div class="admin-head"><b>Data Warga</b></div>
<div class="admin-wrap">
  <details class="panel resident-form" <?= (int)$form['id'] > 0 || $error !== '' ? 'open' : '' ?>>
    <summary><h2><?= (int)$form['id'] > 0 ? 'Edit' : 'Tambah' ?> data warga</h2></summary>
    <?php if ($error !== ''): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-grid">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= e($form['id']) ?>">
      <div class="field"><label for="name">Nama lengkap</label><input id="name" name="name" maxlength="150" value="<?= e($form['name']) ?>" required></div>
      <div class="field"><label for="nik">NIK</label><input id="nik" name="nik" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" value="<?= e($form['nik']) ?>" required></div>
      <div class="field"><label for="kk_number">Nomor KK</label><input id="kk_number" name="kk_number" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" value="<?= e($form['kk_number']) ?>" required></div>
      <div class="field"><label for="gender">Jenis kelamin</label><select id="gender" name="gender" required><option value="">Pilih jenis kelamin</option><option value="Laki-laki" <?= $form['gender']==='Laki-laki'?'selected':'' ?>>Laki-laki</option><option value="Perempuan" <?= $form['gender']==='Perempuan'?'selected':'' ?>>Perempuan</option></select></div>
      <div class="field"><label for="dusun">Dusun</label><select id="dusun" name="dusun" required><option value="">Pilih dusun</option><?php foreach ($dusunOptions as $dusun): ?><option value="<?= e($dusun) ?>" <?= $form['dusun']===$dusun?'selected':'' ?>><?= e($dusun) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="rw">RW</label><input id="rw" name="rw" maxlength="10" value="<?= e($form['rw']) ?>" required></div>
      <div class="field"><label for="rt">RT</label><input id="rt" name="rt" maxlength="10" value="<?= e($form['rt']) ?>" required></div>
      <div class="field"><label for="residency_status">Status penduduk</label><select id="residency_status" name="residency_status"><option value="Tetap" <?= $form['residency_status']==='Tetap'?'selected':'' ?>>Tetap</option><option value="Sementara" <?= $form['residency_status']==='Sementara'?'selected':'' ?>>Sementara</option></select></div>
      <div class="field full resident-flags">
        <label><input type="checkbox" name="is_head_of_household" value="1" <?= $form['is_head_of_household']==='1'?'checked':'' ?>> Kepala keluarga</label>
        <label><input type="checkbox" name="is_mutation" value="1" <?= $form['is_mutation']==='1'?'checked':'' ?>> Termasuk data mutasi penduduk</label>
      </div>
      <div class="actions"><button class="btn btn-primary">Simpan data warga</button><?php if ((int)$form['id'] > 0): ?><a class="btn btn-muted" href="residents.php">Batal</a><?php endif; ?></div>
    </form>
  </details>
  <div class="panel table-wrap">
    <div class="resident-list-head">
      <div><h2>Daftar warga</h2><p><?= count($rows) ?> data ditemukan<?= $search !== '' ? ' untuk pencarian ini' : '' ?></p></div>
    </div>
    <form method="get" class="resident-search">
      <label class="sr-only" for="resident-search">Cari berdasarkan nama, NIK, atau nomor KK</label>
      <span class="resident-search-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.8" cy="10.8" r="6.5"/><path d="m16 16 4.2 4.2"/></svg></span>
      <input id="resident-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Nama, NIK, atau nomor KK" autocomplete="off">
      <?php if ($search !== ''): ?><a class="resident-search-reset" href="residents.php" aria-label="Reset pencarian" title="Reset pencarian">&times;</a><?php endif; ?>
      <button class="btn btn-primary"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.5"/><path d="m16 16 4.2 4.2"/></svg><span>Cari</span></button>
    </form>
    <table class="table">
      <thead><tr><th>No.</th><th>Nama</th><th>NIK</th><th>Nomor KK</th><th>Jenis kelamin</th><th>Dusun</th><th>RW</th><th>RT</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody><?php foreach ($rows as $row): ?>
        <tr>
          <td><?= (int)$row['id'] ?></td><td><?= e($row['name']) ?></td><td><?= e($row['nik']) ?></td><td><?= e($row['kk_number']) ?></td>
          <td><?= e($row['gender']) ?></td><td><?= e($row['dusun']) ?></td><td><?= e($row['rw']) ?></td><td><?= e($row['rt']) ?></td>
          <td><?= e($row['residency_status']) ?><?= (int)$row['is_head_of_household'] ? ', Kepala keluarga' : '' ?><?= (int)$row['is_mutation'] ? ', Mutasi' : '' ?></td>
          <td class="actions"><a class="btn btn-muted" href="?edit=<?= (int)$row['id'] ?>">Edit</a>
            <form method="post" onsubmit="return confirm('Hapus data warga ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="delete_id" value="<?= (int)$row['id'] ?>"><button class="btn btn-danger">Hapus</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="10">Tidak ada warga yang cocok dengan pencarian.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>