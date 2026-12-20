# ASAP — Aplikasi Siaga Api & Penyelamatan

**Lapor Cepat, Tangani Tepat.** Bagian 10 berisi design system, identitas visual, feature test, dan panduan operasional aplikasi Laravel + MySQL.

## Setup lokal

1. Pastikan PHP, Composer, ekstensi `pdo_mysql`, dan MySQL tersedia. Salin konfigurasi: `copy .env.example .env` (Windows) atau `cp .env.example .env`.
2. Buat database dan user MySQL dengan hak minimum:
   ```sql
   CREATE DATABASE asap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'asap_app'@'localhost' IDENTIFIED BY 'ganti-password-kuat';
   GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES ON asap.* TO 'asap_app'@'localhost';
   FLUSH PRIVILEGES;
   ```
3. Isi `DB_*` di `.env`, lalu jalankan `composer install`, `php artisan key:generate`, `php artisan migrate --seed`.
4. Jalankan `php artisan serve`. Akses `/` untuk publik, `/lapor` untuk laporan, `/cek-tiket` untuk status, dan `/internal/login` untuk staf.

### Memuat ulang wilayah Jawa Timur

Data wilayah bertingkat disimpan offline pada `database/data/jawa-timur.json` dan mencakup 38 Kabupaten/Kota, seluruh Kecamatan, serta seluruh Desa/Kelurahan Jawa Timur. Seeder menormalkan nama menjadi `Kab. ...` atau `Kota ...` dan aman dijalankan berulang berdasarkan kode administrasi.

Jalankan setelah migrasi:

```bash
php artisan db:seed --class=AdministrativeRegionSeeder --force
```

Atau ulangi seluruh data awal (gunakan hanya pada database development/yang memang boleh di-seed):

```bash
php artisan migrate:fresh --seed --force
```

Dataset bersumber dari [ibnux/data-indonesia](https://github.com/ibnux/data-indonesia), disalin ke repository agar proses seed tidak membutuhkan koneksi internet.

Seeder membuat akun ujicoba dengan username sederhana (`admin`, `pimpinan`, `operator`, `petugas`, `bnpb`, `polri`, `bpbd`) dan password `123`; login juga menerima email. Kredensial ini **hanya untuk lokal/ujicoba dan wajib diganti atau dinonaktifkan sebelum produksi**. Daftar lengkap ada di `akun-ujicoba.txt`.

## Test otomatis

Gunakan database test terpisah (jangan database development):

```env
APP_ENV=testing
DB_CONNECTION=mysql
DB_DATABASE=asap_testing
DB_USERNAME=asap_app_test
DB_PASSWORD=...
```

```bash
php artisan test --testsuite=Feature
```

`tests/Feature/AsapFeatureTest.php` mencakup pelaporan publik/tiket, penolakan RBAC, verifikasi dan penugasan, eskalasi idempotent, evidence terenkripsi, dan audit log.

## Deployment MySQL

- Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS, `LOG_LEVEL=warning`, dan gunakan password database unik dari secret manager.
- Jalankan `composer install --no-dev --optimize-autoloader`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`, lalu `php artisan migrate --force --seed`.
- Web server harus menunjuk ke folder `public/`, bukan root proyek. Aktifkan HTTPS dan backup MySQL terenkripsi.
- Gunakan user database non-root. Batasi host database/firewall dan aktifkan TLS MySQL bila database berada di server terpisah.

## Scheduler eskalasi

Scheduler menjalankan `reports:escalate-overdue` setiap 5 menit dengan `withoutOverlapping()`.
Tambahkan satu cron pada server Linux:

```cron
* * * * * cd /var/www/asap && php artisan schedule:run >> /dev/null 2>&1
```

Untuk Windows Task Scheduler, jalankan `php artisan schedule:work` sebagai service yang selalu aktif, atau buat task per menit yang memanggil `php artisan schedule:run` dari folder aplikasi.

## Penyimpanan bukti terenkripsi

`EvidenceStorageService` tidak memakai `public` disk. File foto divalidasi (JPG/PNG/WebP, maksimum 10 MB), dienkripsi dengan `Crypt::encryptString()` (AES-256-CBC berbasis `APP_KEY`), disimpan pada disk `private`, dan setiap upload/download dicatat pada `audit_logs`.

- Jangan commit `.env` atau `APP_KEY`; backup `APP_KEY` secara terpisah dan aman karena rotasi key tanpa prosedur re-enkripsi membuat bukti lama tidak dapat dibuka.
- Pastikan disk `private` tidak berada di document root, permission hanya untuk user proses aplikasi, dan backup file storage berjalan bersama backup database.
- Unduh bukti hanya melalui route internal yang dilindungi autentikasi + policy `viewEvidence`; jangan membuat symlink publik.

## Identitas visual

Layout utama memakai kontras navy-oranye-teal, fokus keyboard terlihat, tombol minimum 50px, layout responsif, dan label form yang jelas. `logo.jpeg` dipakai sebagai logo ASAP; mark UNESA ditampilkan sebagai wordmark proporsional karena aset logo UNESA terpisah belum ada di repositori.