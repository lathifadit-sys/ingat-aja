# Deploy IngatAja ke Uppcoder Spark

Panduan ini untuk proyek IPE dengan satu klien utama dan satu akun demo publik. Hosting memakai **Uppcoder Spark** (gratis, tanpa kartu), database **MariaDB**, HTTPS, SSH/terminal, dan scheduler `php artisan schedule:work`.

Uppcoder Spark cocok untuk demo akademik/non-komersial: 1 aplikasi + 1 database, RAM 2 GB, disk 2 GB, backup malam, dan tidak memerlukan kartu. Keterbatasannya: bukan provider lama, kuota CPU free dilaporkan sekitar 500 detik/hari, tidak ada custom domain di free plan, dan scheduler free perlu diverifikasi setelah deploy.

## 1. Sebelum deploy

Siapkan:

- Akun Uppcoder dan email aktif.
- Repositori Git privat berisi proyek ini, atau akses SSH/terminal Uppcoder untuk upload manual.
- URL HTTPS dari stack Uppcoder; ini akan menjadi `APP_URL` final.
- Email admin untuk `MAIL_FROM_ADDRESS` dan `VAPID_SUBJECT`.
- Password admin dan password Annisa yang baru dan kuat.
- Hasil build frontend di `public/build` yang ikut terkirim ke server.

Jangan mengunggah `.env` lokal, `database/database.sqlite`, `vendor`, atau `node_modules`.

Di terminal Uppcoder, cek ekstensi PHP yang dibutuhkan:

```bash
php -m
```

Pastikan ada `pdo_mysql`, `curl`, `openssl`, `mbstring`, `fileinfo`, `zip`, dan `bcmath`. Tanpa `curl`/`openssl`, Web Push gagal; tanpa `fileinfo`/`zip`, impor Word gagal.

## 2. Daftar dan pilih paket

1. Buka `https://portal.uppcoder.com`.
2. Daftar dengan email atau Google, lalu konfirmasi email.
3. Masuk **Billing > Available Plans > Spark > Start free**.
4. Pastikan status paket adalah **Spark** dan tidak ada payment method.

Jangan memakai AI builder untuk proyek ini. Pilih stack Laravel + MariaDB secara eksplisit.

## 3. Buat stack Laravel + MariaDB

1. Buka **Stacks > Create**.
2. Pilih template **Laravel + MariaDB**.
3. Beri nama, misalnya `ingataja`.
4. Pilih MariaDB 11 sebagai database.
5. Deploy dan tunggu. Alamat pertama bisa menjawab 502 sekitar satu menit setelah status deployment selesai.
6. Simpan URL HTTPS stack. Jangan mengganti-ganti URL setelah PWA dipakai karena langganan push terikat pada origin.

Jika memakai repositori sendiri:

1. Pada kartu Laravel, tempel URL HTTPS repo privat dan access token bila perlu.
2. Repo harus memiliki `artisan` di root dan direktori publik `public`.
3. Uppcoder menjalankan `composer install`, menyalin `.env.example` jika belum ada `.env`, mengisi `APP_KEY` bila kosong, lalu menjalankan migrasi.
4. Pastikan `public/build` ikut ter-commit. Jangan hanya mengandalkan build saat deploy.

Jika tidak memakai GitHub:

1. Buat stack Laravel + MariaDB terlebih dahulu.
2. Buka terminal/SSH dari panel stack.
3. Upload arsip proyek, ekstrak, lalu jalankan perintah pada bagian 5.
4. Cara ini lebih manual dan tidak otomatis saat redeploy; simpan salinan kode di lokal.

## 4. Isi environment

Uppcoder menyuntikkan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` ke aplikasi. Jangan menimpa nilai tersebut dengan kredensial lokal.

Buka pengaturan environment stack, lalu isi nilai dari [.env.uppcoder.example](../.env.uppcoder.example). Nilai penting:

```env
APP_NAME=IngatAja
APP_ENV=production
APP_DEBUG=false
APP_URL=https://URL-STACK-UPPCODER
APP_TIMEZONE=Asia/Jakarta

SHOW_DEMO_ACCOUNT=true
DEMO_USERNAME=demo
DEMO_PASSWORD=DemoIPE2026!

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
LOG_STACK=daily
LOG_LEVEL=warning
```

Catatan:

- `APP_URL` harus sama persis dengan URL HTTPS stack.
- Uppcoder mengisi `APP_KEY` bila belum ada. Jangan menjalankan `key:generate` berulang setelah aplikasi dipakai.
- `MAIL_MAILER=log` dipakai karena free plan tidak menyediakan SMTP. Reset password klien dilakukan oleh admin. Jika ingin email, isi SMTP eksternal.
- `SESSION_SECURE_COOKIE=true` hanya aktifkan setelah HTTPS berfungsi. Uppcoder sudah menyediakan HTTPS.
- `SHOW_DEMO_ACCOUNT=true` selama masa tugas. Set `false` setelah demo selesai.

## 5. Perintah deploy

Uppcoder menyalin `.env.example` jika `.env` belum ada. File itu untuk lokal, jadi segera timpa dengan template produksi:

```bash
cp .env.uppcoder.example .env
```

Jalankan di terminal stack, dari root proyek:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
# Jika APP_KEY masih kosong:
php artisan key:generate --force
# Jika VAPID key masih kosong (hanya sekali):
php artisan webpush:vapid
php artisan migrate --force
chmod -R u+rwX storage bootstrap/cache
php artisan about
```

Uppcoder biasanya menjalankan `composer install` dan migrasi otomatis. Perintah di atas dipakai jika deploy manual atau ada langkah yang terlewat.

Salin nilai `APP_KEY`, `VAPID_PUBLIC_KEY`, dan `VAPID_PRIVATE_KEY` ke pengaturan environment Uppcoder agar stabil saat redeploy. Jangan menjalankan `key:generate` atau `webpush:vapid` lagi setelah aplikasi dipakai.

Pastikan `php artisan about` menunjukkan `APP_ENV=production`, debug mati, dan koneksi MariaDB, bukan SQLite. Jika masih SQLite, periksa environment platform dan `.env`.

Jika `public/build` belum ada di server, build di lokal lalu kirim ulang:

```powershell
npm.cmd run build
```

Jangan menjalankan `npm` di server free jika toolchain tidak tersedia. `public/build` sudah tidak diabaikan `.gitignore`, jadi ikutkan lewat `git add public/build`.

## 6. Buat admin, Annisa, dan akun demo

Urutannya penting: admin dulu, baru Annisa, lalu demo.

```bash
php artisan ingataja:create-admin
php artisan db:seed --class=DemoSeeder --force
```

Buat akun Annisa melalui menu admin **Data Klien** dengan username `anisa`, kelas 12, dan password baru yang kuat. Jangan memakai password seed lokal.

Setelah akun Annisa dibuat, impor jadwal harian:

```bash
php artisan ingataja:import-daily-routine --user=anisa
```

Pastikan file `storage/app/imports/jadwal-kegiatan-sehari.docx` ada di server. File ini tidak disimpan di Git; jika deploy lewat repository, unggah manual ke `storage/app/imports/` melalui SSH/terminal Uppcoder.

Akun demo memakai kelas terpisah `Demo IPE` dan data fiktif. Kredensial admin dan Annisa tidak boleh ditampilkan di halaman login.

## 7. Scheduler

Uppcoder menjalankan aplikasi dengan `php artisan serve` dan scheduler dengan `php artisan schedule:work` di dalam container. Verifikasi:

```bash
php artisan schedule:list
```

Cek log aplikasi dan log supervisor di `~/log`. Pengingat memakai `routes/console.php` dan perintah:

```bash
php artisan ingataja:send-reminders
php artisan ingataja:send-routine-reminders
```

Jika scheduler free ternyata tidak berjalan, jangan mengandalkan cron internal. Gunakan cron eksternal ke endpoint terjadwal atau pindah ke provider yang mendukung cron setiap menit. Perubahan tersebut memerlukan penyesuaian kode.

## 8. Publikasikan dan uji

1. Stack awalnya **Private** dan hanya bisa dibuka setelah login Uppcoder.
2. Setelah login, admin, Annisa, dan demo siap, ubah menjadi **Public**.
3. Uji:
   - halaman login,
   - login admin,
   - login Annisa,
   - login demo,
   - halaman jadwal, tugas, kalender, dan pengumuman,
   - impor jadwal harian,
   - HTTPS dan cookie sesi,
   - Web Push di Android.
4. Web Push hanya bekerja di HTTPS. Gunakan URL final Uppcoder, bukan URL sementara.
5. Jika tautan atau aset masih `http://`, pastikan `APP_URL` benar dan `trustProxies(at: '*')` tetap ada di `bootstrap/app.php`.

Jangan memakai path `/health` untuk aplikasi karena dijawab oleh platform. Health check Laravel proyek ini memakai `/up`.

## 9. Backup

Uppcoder menyediakan backup malam, tetapi tetap simpan salinan sendiri:

```bash
mysqldump -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" > ~/backup-ingataja.sql
tar -czf ~/backup-storage-ingataja.tar.gz storage/app storage/logs
```

Unduh backup secara berkala. Jangan hanya bergantung pada backup platform.

## 10. Setelah masa tugas

1. Set `SHOW_DEMO_ACCOUNT=false`.
2. Nonaktifkan akun demo dari admin.
3. Jalankan:

```bash
php artisan optimize:clear
php artisan optimize
```

4. Simpan backup database dan file.
5. Jangan mengganti `APP_KEY` atau VAPID key setelah ada pengguna berlangganan push.

## 11. Troubleshooting

- **502 setelah deploy:** tunggu 1-2 menit; cek log deploy.
- **Login kembali ke halaman masuk:** periksa `APP_URL`, HTTPS, dan `SESSION_SECURE_COOKIE`.
- **Aset/CSS hilang:** pastikan `public/build/manifest.json` ada dan ikut terkirim.
- **Tautan `http://`:** periksa `trustProxies` dan `APP_URL`.
- **Scheduler tidak jalan:** cek log `~/log`, `schedule:list`, dan status komponen scheduler.
- **Kuota CPU habis:** kurangi frekuensi tugas atau pindah ke provider lain. Free plan tidak cocok untuk beban berat.
- **Database terasa lambat:** cek koneksi MariaDB dan jumlah query; free plan berbagi resource.

## 12. Checklist

- [ ] Paket Spark aktif, tanpa kartu.
- [ ] Ekstensi PHP `pdo_mysql`, `curl`, `openssl`, `mbstring`, `fileinfo`, `zip`, `bcmath` tersedia.
- [ ] Stack Laravel + MariaDB dibuat.
- [ ] `APP_URL` HTTPS final diisi.
- [ ] `APP_ENV=production` dan `APP_DEBUG=false` terverifikasi.
- [ ] `APP_KEY` stabil.
- [ ] Koneksi database memakai MariaDB, bukan SQLite.
- [ ] `public/build` tersedia.
- [ ] Migrasi berhasil.
- [ ] Admin dibuat.
- [ ] Annisa dibuat dengan password baru.
- [ ] Jadwal harian Annisa diimpor.
- [ ] DemoSeeder dijalankan.
- [ ] Scheduler terverifikasi.
- [ ] Login admin, Annisa, dan demo diuji.
- [ ] Web Push diuji di Android.
- [ ] Backup database dan storage diunduh.
