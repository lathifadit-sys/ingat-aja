# Deploy IngatAja ke alwaysdata Free

Panduan ini untuk proyek IPE dengan satu klien utama dan satu akun demo publik. Hosting memakai paket **alwaysdata Free**, database MariaDB, subdomain `*.alwaysdata.net`, dan scheduler setiap menit.

alwaysdata Free cocok untuk proyek akademik/non-komersial skala kecil. Paket ini tidak memiliki SLA, RAM sekitar 256 MB, dan situs berhenti setelah 30 menit idle. Cron tetap berjalan meskipun situs idle.

## 1. Sebelum deploy

Siapkan:

- Akun alwaysdata Free dan nama akun yang akan menjadi subdomain.
- Database MariaDB dari panel alwaysdata.
- Email admin nyata untuk `MAIL_FROM_ADDRESS` dan `VAPID_SUBJECT`.
- Password admin dan password Annisa yang kuat.
- Hasil build frontend di `public/build`.

Jangan pernah mengunggah `.env` lokal, `database/database.sqlite`, `vendor`, atau `node_modules`.

## 2. Build dan kemas

Di Windows, dari root proyek:

```powershell
npm.cmd run build
```

Buat arsip tanpa file lokal dan tanpa dependency yang akan dipasang di server:

```powershell
tar -czf ingataja.tar.gz --exclude=".env" --exclude=".env.production" --exclude="vendor" --exclude="node_modules" --exclude="database/database.sqlite" --exclude=".git" --exclude=".phpunit.cache" --exclude="storage/logs/*" .
```

Pastikan `public/build/manifest.json`, `public/icons`, `public/sw.js`, dan `storage/app/imports/jadwal-kegiatan-sehari.docx` ada di dalam arsip.

## 3. Buat site dan database

Di panel alwaysdata:

1. Buat site **PHP 8.6**.
2. Isi alamat dengan `AKUN.alwaysdata.net`.
3. Arahkan document root ke `/home/AKUN/ingataja/public`.
4. Aktifkan HTTPS untuk alamat tersebut.
5. Buat database **MariaDB**, user database, dan catat host, nama database, username, serta password.
6. Aktifkan akses SSH/SFTP.

Jangan memakai auto-installer Laravel di marketplace jika muncul permintaan validasi kartu. Pilih setup manual.

## 4. Unggah dan ekstrak

Ganti `AKUN` dengan nama akun alwaysdata.

```powershell
scp .\ingataja.tar.gz AKUN@ssh-AKUN.alwaysdata.net:~/
ssh AKUN@ssh-AKUN.alwaysdata.net
```

Di server:

```bash
mkdir -p ~/ingataja
tar -xzf ~/ingataja.tar.gz -C ~/ingataja
cd ~/ingataja
```

## 5. Pasang dependency

```bash
composer install --no-dev --optimize-autoloader --no-interaction
```

Jika proses kehabisan memori pada paket Free, jalankan dengan batas memori yang tersedia atau unggah folder `vendor` hasil `composer install --no-dev --optimize-autoloader` dari lokal.

## 6. Konfigurasi produksi

```bash
cp .env.production.example .env
php artisan key:generate --force
php artisan webpush:vapid
```

Setelah perintah VAPID, buka `.env` dan isi:

```env
APP_URL=https://AKUN.alwaysdata.net
DB_HOST=...
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
MAIL_FROM_ADDRESS="email-admin@example.com"
VAPID_SUBJECT="mailto:email-admin@example.com"
VAPID_PUBLIC_KEY=...
VAPID_PRIVATE_KEY=...
```

Nilai penting yang harus tetap:

```env
APP_ENV=production
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
LOG_STACK=daily
LOG_LEVEL=warning
SHOW_DEMO_ACCOUNT=true
DEMO_USERNAME=demo
DEMO_PASSWORD=DemoIPE2026!
```

`SESSION_SECURE_COOKIE=true` hanya boleh dipakai setelah HTTPS berfungsi. Jika login berulang kembali ke halaman masuk, periksa `APP_URL` dan HTTPS.

Jangan mengganti `APP_KEY` atau VAPID key setelah aplikasi dipakai.

## 7. Migrasi dan data awal

```bash
php artisan migrate --force
chmod -R u+rwX storage bootstrap/cache
php artisan optimize
```

Jangan menjalankan `php artisan db:seed`, `migrate:fresh`, atau `migrate:fresh --seed` di production. `DatabaseSeeder` demo akan menolak berjalan di production.

Buat admin pertama:

```bash
php artisan ingataja:create-admin
```

Lalu buka `https://AKUN.alwaysdata.net`:

1. Login sebagai admin.
2. Buat kelas `12`, level `SMA`, tahun ajaran `2026/2027`.
3. Buat akun Annisa dengan password kuat.
4. Jalankan impor jadwal:

```bash
php artisan ingataja:import-daily-routine --user=anisa
```

5. Buat akun demo di kelas terpisah:

```bash
php artisan db:seed --class=DemoSeeder --force
```

DemoSeeder membuat kelas `Demo IPE`, akun `demo`, dan data fiktif. Data Annisa tidak disentuh. Jika `DEMO_PASSWORD` diubah, jalankan `php artisan optimize` lalu ulang `php artisan db:seed --class=DemoSeeder --force` agar password akun demo dan kartu login kembali sama.

## 8. Scheduler

Di panel alwaysdata, buat **Scheduled task** dengan interval setiap **1 menit**:

```bash
php /home/AKUN/ingataja/artisan schedule:run >> /home/AKUN/ingataja/storage/logs/scheduler.log 2>&1
```

Verifikasi:

```bash
php artisan schedule:list
php artisan ingataja:send-routine-reminders
```

Jangan memakai `schedule:work` di paket Free karena itu proses jangka panjang.

## 9. Web Push

1. Buka aplikasi melalui HTTPS.
2. Login sebagai Annisa atau akun demo.
3. Aktifkan notifikasi browser.
4. Kirim notifikasi uji dari halaman profil.
5. Uji pengingat routine dengan membuat kegiatan 11 menit dari waktu sekarang.

Akun demo dipakai bersama. Semua perangkat yang berlangganan akun demo akan menerima notifikasi akun demo. Untuk pengujian push pribadi, gunakan akun Annisa atau akun klien terpisah.

## 10. Backup

alwaysdata menyediakan backup singkat. Tetap unduh backup sendiri:

```bash
mysqldump --single-transaction -h HOST -u USER -p DATABASE > ~/backup-ingataja-$(date +%F).sql
```

Simpan juga:

- `storage/app/` untuk file impor.
- `.env` di penyimpanan aman, bukan repositori.
- `APP_KEY` dan VAPID keys di password manager.

Uji restore sebelum aplikasi dipakai.

## 11. Setelah masa tugas

Matikan akses demo:

1. Set `SHOW_DEMO_ACCOUNT=false` di `.env`.
2. Jalankan `php artisan optimize`.
3. Nonaktifkan akun `demo` dari menu admin.

Hapus atau nonaktifkan data demo jika tidak diperlukan.

## 12. Update aplikasi

Sebelum update:

1. Backup database.
2. Simpan `.env`.
3. Unggah kode baru tanpa menimpa `.env` dan `storage/`.
4. Jalankan:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan optimize
```

5. Uji login, jadwal Annisa, akun demo, dan scheduler.

## 13. Jika terjadi masalah

- **500 setelah upload:** periksa `storage/logs/laravel.log`, permission `storage`/`bootstrap/cache`, dan keberadaan `public/build/manifest.json`.
- **Login kembali ke halaman masuk:** periksa HTTPS, `APP_URL`, dan `SESSION_SECURE_COOKIE`.
- **Aset tidak muncul:** jalankan `npm.cmd run build` di lokal dan unggah `public/build`.
- **Pengingat tidak terkirim:** periksa scheduled task, `php artisan schedule:list`, dan `storage/logs/scheduler.log`.
- **Push gagal:** pastikan HTTPS, VAPID cocok, dan izin browser aktif.
