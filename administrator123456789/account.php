<?php
require_once __DIR__ . '/auth.php';
require_admin();

$adminPage = 'account';
$error = '';
$success = '';
$adminId = (int)$_SESSION['admin_id'];

$statement = db()->prepare('SELECT username, password FROM admins WHERE id = ? AND active = 1 LIMIT 1');
$statement->execute([$adminId]);
$admin = $statement->fetch();

if (!$admin) {
    destroy_admin_session();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
    $newUsername = trim(is_string($_POST['new_username'] ?? null) ? $_POST['new_username'] : '');
    $newPassword = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if (!password_verify($currentPassword, $admin['password'])) {
        $error = 'Password saat ini salah.';
    } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $newUsername)) {
        $error = 'Username baru harus 3-50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    } elseif (strlen($newPassword) < 12 ||
        !preg_match('/[a-z]/', $newPassword) ||
        !preg_match('/[A-Z]/', $newPassword) ||
        !preg_match('/[0-9]/', $newPassword) ||
        !preg_match('/[^a-zA-Z0-9]/', $newPassword)) {
        $error = 'Password baru minimal 12 karakter dan harus memuat huruf besar, huruf kecil, angka, serta simbol.';
    } elseif (!hash_equals($newPassword, $confirmPassword)) {
        $error = 'Konfirmasi password baru tidak sama.';
    } else {
        try {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = db()->prepare('UPDATE admins SET username = ?, password = ? WHERE id = ? AND active = 1');
            $update->execute([$newUsername, $passwordHash, $adminId]);
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['admin_password_hash'] = $passwordHash;
            $admin['username'] = $newUsername;
            $admin['password'] = $passwordHash;
            $success = 'Username dan password berhasil diperbarui.';
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $error = 'Username tersebut sudah digunakan. Pilih username lain.';
            } else {
                $error = 'Perubahan akun gagal disimpan. Silakan coba lagi.';
            }
        }
    }
}

require __DIR__ . '/header.php';
?>
<div class="admin-head"><b>Akun Admin</b></div>
<div class="admin-wrap">
  <?php if ($error !== ''): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <?php if ($success !== ''): ?><div class="notice" role="status"><?= e($success) ?></div><?php endif; ?>
  <form method="post" class="panel form-grid" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="field full"><label for="current-password">Password saat ini</label><input id="current-password" type="password" name="current_password" autocomplete="current-password" required></div>
    <div class="field full"><label for="new-username">Username baru</label><input id="new-username" name="new_username" value="<?= e($admin['username']) ?>" minlength="3" maxlength="50" autocomplete="username" required></div>
    <div class="field"><label for="new-password">Password baru</label><input id="new-password" type="password" name="new_password" minlength="12" autocomplete="new-password" required><small>Minimal 12 karakter, dengan huruf besar, huruf kecil, angka, dan simbol.</small></div>
    <div class="field"><label for="confirm-password">Ketik ulang password baru</label><input id="confirm-password" type="password" name="confirm_password" minlength="12" autocomplete="new-password" required></div>
    <div class="actions full"><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
  </form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
