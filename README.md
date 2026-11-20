# Website Desa Wanasaba Daya

Website dinamis berbasis PHP dan MySQL untuk informasi publik dan administrasi Desa Wanasaba Daya.

## Kebutuhan

- PHP 8.0 atau lebih baru
- Apache dengan `mod_rewrite`
- MySQL atau MariaDB
- Ekstensi PHP `PDO` dan `pdo_mysql`
- Ekstensi `fileinfo` untuk validasi foto

## Menjalankan dengan XAMPP

1. Letakkan folder proyek di `C:\xampp\htdocs\wanasabadaya-update`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin di `http://localhost/phpmyadmin` dan buat database, misalnya `desa_wanasaba_daya`.
4. Import `database.sql` ke database tersebut.
5. Salin `.env.example` menjadi `.env`, lalu isi host, port, nama database, username, dan password MySQL lokal Anda.
6. Buka `http://localhost/wanasabadaya-update/`.

File `.env` dibaca langsung oleh PHP tanpa paket tambahan. Variabel lingkungan server memiliki prioritas atas nilai dalam `.env`. Jangan membagikan atau mengunggah `.env`; file tersebut sudah dikecualikan dari Git dan akses HTTP diblokir melalui `.htaccess`.

## Pembaruan database

Untuk instalasi yang sudah berjalan, jangan mengimpor ulang seluruh `database.sql` tanpa membuat cadangan terlebih dahulu. Terapkan migrasi berikut jika kolom foto kabar belum tersedia:

```sql
ALTER TABLE news ADD COLUMN photo VARCHAR(255) NULL;
```

Tabel `legal_products` dan tabel baru lainnya dapat dibuat dengan menjalankan perintah `CREATE TABLE IF NOT EXISTS` terkait dari `database.sql`.

## Panel admin

Buka `http://localhost/wanasabadaya-update/admin/` dan masuk menggunakan akun administrator yang disiapkan untuk database tersebut. Setelah masuk, panel dapat digunakan untuk mengelola kabar desa, produk hukum, data warga, perangkat desa, pendidikan, layanan, dan pengaturan situs.

## Foto kabar dan perangkat

Panel admin menerima foto JPEG, PNG, dan WebP hingga 5 MB. File disimpan di direktori `uploads/`. Pastikan direktori tersebut dapat ditulisi oleh Apache dan sertakan berkas unggahan saat melakukan pencadangan.

## Struktur utama

- `admin/` — panel admin
- `config/` — koneksi database dan fungsi aplikasi
- `includes/` — header dan footer halaman publik
- `css/`, `js/` — aset tampilan dan JavaScript
- `uploads/` — foto yang diunggah melalui panel
- `database.sql` — skema dan data awal database
- `.env.example` — contoh konfigurasi untuk disalin ke `.env`
