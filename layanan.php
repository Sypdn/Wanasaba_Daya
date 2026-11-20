<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/config/functions.php';

if (empty($_SESSION['feedback_csrf'])) {
    $_SESSION['feedback_csrf'] = bin2hex(random_bytes(32));
}

$title = 'Kritik dan Saran';
$page = 'layanan';
$css = 'layanan.css';
$error = '';
$form = ['name' => '', 'whatsapp' => '', 'category' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $value) {
        $form[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : $value;
    }

    if (!is_string($_POST['csrf_token'] ?? null) || !hash_equals($_SESSION['feedback_csrf'], $_POST['csrf_token'])) {
        http_response_code(400);
        $error = 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu kirim kembali.';
    } elseif ($form['name'] === '' || strlen($form['name']) > 150) {
        $error = 'Nama wajib diisi dan maksimal 150 karakter.';
    } elseif (!preg_match('/^[0-9+()\s.-]{8,20}$/', $form['whatsapp'])) {
        $error = 'Masukkan nomor WhatsApp yang valid.';
    } elseif (!in_array($form['category'], ['Kritik', 'Saran'], true)) {
        $error = 'Pilih jenis pesan: Kritik atau Saran.';
    } elseif ($form['message'] === '' || strlen($form['message']) > 5000) {
        $error = 'Isi pesan wajib diisi dan maksimal 5.000 karakter.';
    } else {
        $digits = preg_replace('/\D+/', '', $form['whatsapp']);
        if (strlen($digits) < 8 || strlen($digits) > 15) {
            $error = 'Nomor WhatsApp harus berisi 8 sampai 15 angka.';
        } else {
            $statement = db()->prepare('INSERT INTO feedback(reporter_name,whatsapp,category,message) VALUES(?,?,?,?)');
            $statement->execute([$form['name'], $form['whatsapp'], $form['category'], $form['message']]);
            header('Location: kritik-saran?terkirim=1');
            exit;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<main id="utama">
  <section class="page-head"><div class="wrap"><h1>Kritik dan Saran</h1><p class="lead">Sampaikan masukan Anda untuk membantu pelayanan dan pembangunan Desa Wanasaba Daya.</p></div><div class="tenun" aria-hidden="true"></div></section>
  <section class="section feedback-section">
    <div class="wrap feedback-layout">
      <div class="feedback-aside"><span class="feedback-kicker">SUARA WARGA</span><h2>Masukan Anda berarti.</h2><p>Isi formulir ini. Nama dan nomor WhatsApp hanya digunakan oleh admin desa untuk menindaklanjuti pesan.</p></div>
      <div class="feedback-form-wrap">
        <?php if (isset($_GET['terkirim'])): ?><div class="feedback-success" role="status"><strong>Pesan sudah diterima.</strong><span>Terima kasih telah menyampaikan masukan kepada pemerintah desa.</span></div><?php endif; ?>
        <?php if ($error !== ''): ?><div class="feedback-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="feedback-form">
          <input type="hidden" name="csrf_token" value="<?= e($_SESSION['feedback_csrf']) ?>">
          <div class="feedback-form-heading"><span>FORMULIR WARGA</span><h3>Kirim masukan</h3><p>Lengkapi informasi berikut agar admin dapat menindaklanjuti pesan Anda.</p></div>
          <div class="feedback-contact-grid">
            <div class="field"><label for="reporter-name">Nama lengkap</label><input id="reporter-name" name="name" autocomplete="name" maxlength="150" value="<?= e($form['name']) ?>" required></div>
            <div class="field"><label for="reporter-whatsapp">Nomor WhatsApp</label><input id="reporter-whatsapp" type="tel" name="whatsapp" autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx" maxlength="20" value="<?= e($form['whatsapp']) ?>" required></div>
          </div>
          <fieldset class="feedback-category"><legend>Jenis pesan</legend>
            <label><input type="radio" name="category" value="Kritik" <?= $form['category']==='Kritik'?'checked':'' ?> required><span>Kritik</span></label>
            <label><input type="radio" name="category" value="Saran" <?= $form['category']==='Saran'?'checked':'' ?>><span>Saran</span></label>
          </fieldset>
          <div class="field"><label for="feedback-message">Isi pesan</label><textarea id="feedback-message" name="message" rows="7" maxlength="5000" placeholder="Tuliskan kritik atau saran Anda dengan jelas..." required><?= e($form['message']) ?></textarea><small>Maksimal 5.000 karakter.</small></div>
          <button class="btn btn-main feedback-submit" type="submit"><span>Kirim pesan</span><span aria-hidden="true">&#8594;</span></button>
        </form>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>