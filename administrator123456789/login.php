<?php
require_once __DIR__ . '/auth.php';
if (!empty($_SESSION['admin_id'])) { require_admin(); header('Location: index.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username=trim((string)($_POST['username']??'')); $password=(string)($_POST['password']??'');
    if (!verify_csrf($_POST['csrf_token']??null)) {
        $error='Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
        $error='Username atau password salah.';
    } else {
        $st=db()->prepare("SELECT id, username, password, name FROM admins WHERE username=? AND active=1 LIMIT 1"); $st->execute([$username]); $admin=$st->fetch();
    }
    if (!empty($admin) && password_verify($password,$admin['password'])) {
        session_regenerate_id(true);
        $_SESSION = [
            'admin_id' => (int)$admin['id'],
            'admin_name' => $admin['name'],
            'admin_password_hash' => $admin['password'],
            'admin_started_at' => time(),
            'admin_last_activity' => time(),
            'admin_user_agent' => hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? ''),
            'csrf_token' => bin2hex(random_bytes(32)),
        ];
        header('Location: index.php'); exit;
    }
    if ($error === '') $error='Username atau password salah.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin | Desa Wanasaba Daya</title><link rel="stylesheet" href="admin.css?v=3"><link rel="icon" type="image/png" href="../logo.png"><style>.login-brand>div{min-width:0}.login-brand-logo{flex:none;width:44px;height:44px;object-fit:contain}.login-brand strong,.login-brand small{display:block}</style></head>
<body class="login-page"><main class="login-card"><div class="login-brand"><img class="login-brand-logo" src="../logo.png" alt="Logo Desa Wanasaba Daya"><div><strong>Wanasaba Daya</strong><small>Portal Administrasi Desa</small></div></div><div class="login-intro"><span class="eyebrow">AREA PENGELOLA</span><h1>Selamat datang kembali</h1><p>Masuk untuk mengelola informasi Desa Wanasaba Daya.</p></div><?php if($error): ?><div class="notice error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label for="username">Username</label><input id="username" name="username" maxlength="50" autocomplete="username" required autofocus></div><div class="field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div><button class="btn btn-primary login-submit" type="submit"><span>Masuk ke dashboard</span><span aria-hidden="true">&#8594;</span></button></form><p class="login-foot">Akses terbatas untuk pengelola website desa.</p></main></body></html>
