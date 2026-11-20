<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function setting(string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (db()->query("SELECT setting_key, setting_value FROM settings") as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            return $default;
        }
    }
    return $cache[$key] ?? $default;
}

function whatsapp_url(string $message = ''): ?string {
    $number = preg_replace('/\D+/', '', setting('whatsapp'));
    if (!$number) return null;
    return 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');
}

function empty_text(?string $value): string {
    return trim((string)$value) !== '' ? e($value) : '<span class="kosong-teks">Belum diisi</span>';
}

function latest_news(int $limit = 3): array {
    $stmt = db()->prepare("SELECT * FROM news ORDER BY COALESCE(published_at,'9999-12-31') DESC, id DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function all_news(): array {
    return db()->query("SELECT * FROM news ORDER BY COALESCE(published_at,'9999-12-31') DESC, id DESC")->fetchAll();
}

function legal_products(): array {
    return db()->query("SELECT * FROM legal_products ORDER BY year DESC, id DESC")->fetchAll();
}

function services(): array {
    return db()->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();
}

function service_requirements(int $serviceId): array {
    $stmt = db()->prepare("SELECT requirement FROM service_requirements WHERE service_id=? ORDER BY id ASC");
    $stmt->execute([$serviceId]);
    return array_column($stmt->fetchAll(), 'requirement');
}

function page_title(string $title = ''): string {
    return $title ? e($title . ' | Desa Wanasaba Daya') : 'Desa Wanasaba Daya';
}
