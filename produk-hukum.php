<?php
$title = 'Produk hukum';
$page = 'produk-hukum';
$css = 'produk-hukum.css';
require __DIR__ . '/includes/header.php';
$products = legal_products();
?>
<main id="utama">
    <section class="page-head">
        <div class="wrap">
            <h1>Produk hukum desa</h1>
            <p class="lead">Peraturan dan dokumen hukum Desa Wanasaba Daya yang dapat diakses oleh masyarakat.</p>
        </div>
        <div class="tenun" aria-hidden="true"></div>
    </section>
    <section class="section">
        <div class="wrap">
            <?php if ($products): ?>
                <div class="produk-hukum-list">
                    <?php foreach ($products as $product): ?>
                        <article class="produk-hukum-item">
                            <div class="produk-hukum-meta">
                                <span class="tag"><?= e($product['product_type']) ?></span>
                                <span class="produk-hukum-tahun"><?= e((string)$product['year']) ?></span>
                            </div>
                            <div class="produk-hukum-content">
                                <p class="produk-hukum-nomor"><?= e($product['law_number']) ?></p>
                                <h2><?= e($product['title']) ?></h2>
                                <?php if (trim($product['summary']) !== ''): ?><p class="produk-hukum-ringkasan"><?= nl2br(e($product['summary'])) ?></p><?php endif; ?>
                                <?php
                                $documentUrl = $product['document_url'];
                                $documentScheme = strtolower((string)parse_url($documentUrl, PHP_URL_SCHEME));
                                ?>
                                <?php if (filter_var($documentUrl, FILTER_VALIDATE_URL) && in_array($documentScheme, ['http', 'https'], true)): ?>
                                    <a class="btn btn-main" href="<?= e($documentUrl) ?>" target="_blank" rel="noopener noreferrer">Lihat dokumen <span aria-hidden="true">&#8599;</span></a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="produk-hukum-kosong">Belum ada produk hukum yang dipublikasikan.</p>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
