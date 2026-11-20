# Website Desa Wanasaba Daya

Website informasi dan pelayanan publik Desa Wanasaba Daya, Kecamatan Wanasaba, Kabupaten Lombok Timur. Aplikasi ini menyajikan informasi desa dan menyediakan panel administrasi untuk mengelola konten, data warga, serta masukan masyarakat.

## Fitur

### Website publik

- Beranda dengan ringkasan data penduduk.
- Profil desa, sejarah, visi, misi, wilayah, dan lembaga pendidikan.
- Informasi perangkat desa dan kepala desa.
- Kabar desa dengan pemilahan berdasarkan kategori.
- Daftar produk hukum beserta tautan dokumen.
- Kontak kantor desa, alamat, jam layanan, dan WhatsApp.
- Formulir kritik dan saran dengan perlindungan token CSRF.
- Navigasi responsif dan tampilan yang mendukung seluler.

### Panel administrasi

Panel tersedia di `/administrator123456789/` dan mencakup pengelolaan:

- Profil dan informasi kontak desa.
- Kabar desa beserta foto.
- Produk hukum.
- Kritik dan saran dari warga.
- Data perangkat desa beserta foto.
- Data lembaga pendidikan.
- Data penduduk dan status kependudukan.
- Akun administrator dan pengaturan layanan.

## Teknologi

- PHP 8+ dengan PDO dan MySQL.
- MySQL atau MariaDB.
- Apache dan konfigurasi URL rewrite.
- HTML5, CSS, dan JavaScript biasa.
- Tanpa framework atau proses build.

## Struktur proyek

```text
wanasabadaya/
├── administrator123456789/  # Panel administrasi
├── config/                  # Konfigurasi dan fungsi aplikasi
├── css/                     # Gaya halaman publik dan admin
├── includes/                # Header dan footer website publik
├── js/                      # JavaScript website
├── uploads/                 # Foto kabar dan perangkat desa
├── .env                     # Konfigurasi koneksi database lokal
├── .htaccess                # Rewrite URL dan pembatasan akses
├── database.sql             # Struktur tabel dan data awal
├── index.php                # Halaman beranda
├── kabar.php                # Halaman kabar desa
├── layanan.php              # Formulir kritik dan saran
├── profil.php               # Profil desa
├── pemerintahan.php         # Informasi perangkat desa
├── produk-hukum.php         # Produk hukum desa
└── kontak.php               # Informasi kontak kantor desa
```

## Persyaratan

- XAMPP atau lingkungan PHP/Apache yang setara.
- PHP 8.0 atau lebih baru.
- Ekstensi `pdo_mysql`.
- Ekstensi `fileinfo`, jika fitur unggah foto digunakan.
- MySQL atau MariaDB.
- Apache `mod_rewrite` aktif.

## Instalasi lokal

1. Letakkan folder proyek pada direktori web server, misalnya:

   ```text
   C:\xampp\htdocs\wanasabadaya
   ```

2. Jalankan Apache dan MySQL dari XAMPP Control Panel.

3. Buka `http://localhost/phpmyadmin`, lalu buat database baru, misalnya `desa_wanasaba_daya`.

4. Import file `database.sql` ke database tersebut.

5. Buat atau perbarui file `.env` di folder utama proyek dengan data database lokal:

   ```ini
   DB_HOST=localhost
   DB_PORT=3306
   DB_NAME=desa_wanasaba_daya
   DB_USER=root
   DB_PASS=
   ```

   Variabel lingkungan server memiliki prioritas atas nilai dalam file `.env`.

6. Pastikan folder `uploads/news/` dan `uploads/officials/` dapat ditulisi oleh Apache.

7. Buka:

   ```text
   http://localhost/wanasabadaya/
   ```

## Konfigurasi dan keamanan

- Jangan mengunggah atau membagikan file `.env`.
- Gunakan kredensial database khusus untuk deployment produksi.
- File `.env` sudah dikecualikan dari Git melalui `.gitignore`.
- Apache memblokir akses HTTP langsung ke file `.env` melalui `.htaccess`.
- Lakukan pencadangan database dan folder `uploads/` sebelum memperbarui data.
- Ubah akun administrator bawaan dan gunakan kata sandi yang kuat.
- Kelola data warga sesuai kebijakan perlindungan data yang berlaku.

## URL aplikasi

| Halaman | URL |
| --- | --- |
| Beranda | `/beranda` |
| Kritik dan saran | `/kritik-saran` |
| Kabar desa | `/kabar` |
| Produk hukum | `/produk-hukum` |
| Profil desa | `/profil` |
| Perangkat desa | `/pemerintahan` |
| Kontak | `/kontak` |
| Login administrasi | `/administrator123456789/login.php` |

`index.php`, `layanan.php`, `kabar.php`, `produk-hukum.php`, `profil.php`, `pemerintahan.php`, dan `kontak.php` dialihkan atau dipetakan ke URL ramah melalui `.htaccess`.

## Unggah foto

Panel administrasi mendukung unggahan foto JPEG, PNG, dan WebP dengan batas ukuran 5 MB untuk kabar dan perangkat desa. File disimpan pada folder `uploads/`. Sertakan seluruh isi folder tersebut saat membuat pencadangan.

## Pengelolaan database

Gunakan `database.sql` untuk instalasi baru. Jika database sudah berjalan, buat pencadangan sebelum mengubah skema dan hindari mengimpor ulang data awal secara langsung.

Contoh penambahan kolom foto kabar untuk basis data lama:

```sql
ALTER TABLE news ADD COLUMN photo VARCHAR(255) NULL;
```

Skema utama mencakup tabel `admins`, `settings`, `news`, `legal_products`, `services`, `service_requirements`, `officials`, `schools`, `residents`, dan `feedback`.
