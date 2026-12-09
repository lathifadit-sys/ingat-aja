# Panduan PWA dan Notifikasi HP

## Ringkasan arsitektur

```text
Browser klien
  -> daftar service worker (public/sw.js)
  -> minta izin notifikasi
  -> buat PushSubscription (endpoint + public key + auth token)
  -> POST /push/langganan
  -> tabel push_subscriptions

Admin / scheduler
  -> Notification::send(...)
  -> kanal database  -> tabel notifications -> lonceng notifikasi
  -> kanal Web Push  -> push service (FCM/APNs) -> service worker -> notifikasi HP
```

Komponen utama:

- `resources/js/pwa.js`: mendaftarkan service worker, banner push, dan lonceng notifikasi.
- `public/sw.js`: menerima event `push`, menampilkan notifikasi, dan membuka URL saat diklik.
- `public/manifest.webmanifest`: nama aplikasi, warna, ikon, dan `start_url` `/klien`.
- `app/Http/Controllers/PushSubscriptionController.php`: menyimpan dan menghapus subscription, serta mengirim notifikasi uji.
- `app/Notifications/*`: notifikasi database + Web Push, termasuk `RoutineReminder`.
- `app/Console/Commands/SendReminders.php`: pengingat tugas dan kegiatan.
- `app/Console/Commands/SendRoutineReminders.php`: pengingat jadwal harian per menit.
- `routes/console.php`: jadwal perintah setiap jam dan setiap menit.

## Prasyarat

1. PHP dengan ekstensi `openssl`, `mbstring`, `curl`, `fileinfo`.
2. HTTPS untuk perangkat HP. `http://localhost` hanya berlaku di komputer yang sama.
3. VAPID key di `.env`:

```dotenv
VAPID_SUBJECT=mailto:admin@ingataja.test
VAPID_PUBLIC_KEY=...
VAPID_PRIVATE_KEY=...
```

Jika key belum ada:

```powershell
$env:OPENSSL_CONF="C:\php-8.6.0\extras\ssl\openssl.cnf"
php artisan webpush:vapid
```

Jangan mengganti key setelah klien berlangganan; subscription lama akan ditolak. Jangan commit private key.

## Demo di Android

1. Jalankan Laravel:

```powershell
php artisan serve --host=0.0.0.0 --port=8000
```

2. Jalankan tunnel HTTPS:

```powershell
cloudflared tunnel --url http://localhost:8000
```

3. Salin URL `https://...trycloudflare.com` dan buka di Chrome Android.
4. Login dengan akun lokal yang Anda buat lewat `DatabaseSeeder`.
5. Tekan **Aktifkan** pada banner notifikasi, lalu izinkan notifikasi.
6. Notifikasi uji coba akan muncul. Jika tidak, buka Pengaturan Chrome > Situs > Notifikasi dan pastikan situs diizinkan.

Catatan: notifikasi yang dikirim oleh scheduler/CLI memakai URL relatif (`/klien/...`) agar tetap mengarah ke origin tunnel yang benar.

## Alur langganan

1. `pwa.js` memeriksa dukungan `serviceWorker`, `PushManager`, dan `Notification`.
2. Service worker didaftarkan dari `/sw.js`.
3. Aplikasi meminta izin `Notification.requestPermission()`.
4. Browser membuat subscription menggunakan `NEXT_PUBLIC_VAPID_PUBLIC_KEY` yang diberikan melalui meta tag.
5. `POST /push/langganan` menyimpan endpoint, `public_key`, dan `auth_token`.
6. Server mengirim `TestPushNotification`.
7. `DELETE /push/langganan` menghapus subscription saat pengguna mematikan notifikasi.

Endpoint terkait:

| Metode | URL | Fungsi |
| --- | --- | --- |
| POST | `/push/langganan` | Simpan/perbarui subscription |
| DELETE | `/push/langganan` | Hapus subscription |
| POST | `/push/uji` | Kirim notifikasi uji |
| GET | `/notifikasi/jumlah` | Jumlah notifikasi belum dibaca |

## Notifikasi dalam aplikasi

- Setiap notifikasi juga disimpan di tabel `notifications`.
- Lonceng di topbar memanggil `/notifikasi/jumlah` setiap 60 detik.
- Halaman `/klien/notifikasi` menampilkan daftar, tautan aksi, dan tombol tandai semua dibaca.
- Notifikasi pengumuman, tugas, kegiatan, dan jadwal harian memiliki ikon serta warna berbeda.

## Pengingat otomatis

Perintah:

```powershell
php artisan ingataja:send-reminders
php artisan ingataja:send-reminders --hours=48
```

Aturan:

- Tugas: dikirim jika `due_at` berada dalam rentang sekarang sampai `--hours` (default 24 jam) dan klien belum menyelesaikan tugas.
- Kegiatan: dikirim jika `starts_at` berada dalam rentang yang sama; sasaran semua kelas atau kelas kegiatan.
- Setiap penerima mendapat satu pengingat per objek per hari. Kunci unik disimpan di `reminder_deliveries.dedupe_key`.
- Jika pengiriman gagal, catatan delivery dihapus agar dapat dicoba lagi.

### Pengingat jadwal harian

```powershell
php artisan ingataja:send-routine-reminders
```

Aturan:

- Dijalankan scheduler setiap menit.
- Mengirim notifikasi 10 menit sebelum jam mulai kegiatan.
- Hanya untuk klien aktif dan jadwal yang berlaku pada hari tersebut.
- Dedupe memakai kunci `routine:{id}:user:{id}:{tanggal}:{jam}`.
- Contoh: kegiatan 05.00 mengirim pengingat pukul 04.50.

Jadwal Annisa berisi 14 kegiatan per hari, sehingga totalnya sekitar 14 notifikasi harian.

Menjalankan scheduler:

```powershell
php artisan schedule:work
```

Produksi Linux biasanya memakai cron:

```cron
* * * * * cd /path/ke/ingataja && php artisan schedule:run >> /dev/null 2>&1
```

## Pengujian tanpa HP

- Jalankan `php artisan test` untuk memastikan subscription, notifikasi database, import Word, dan dedupe pengingat bekerja.
- Gunakan `php artisan tinker` untuk memeriksa data:

```php
App\Models\PushSubscription::count();
App\Models\DailyRoutine::count();
App\Models\ReminderDelivery::latest()->take(5)->get();
```

- Notifikasi uji dari halaman klien juga mengisi tabel `notifications`, sehingga dapat diverifikasi di `/klien/notifikasi`.

## Troubleshooting

| Gejala | Penyebab umum | Solusi |
| --- | --- | --- |
| Tombol Aktifkan tidak muncul | Browser tidak mendukung push atau bukan HTTPS | Gunakan Chrome/Edge terbaru dan HTTPS tunnel |
| Izin notifikasi diblokir | Pengguna menolak sebelumnya | Reset izin situs di pengaturan browser |
| Subscription tersimpan tetapi push gagal | VAPID key berubah atau subscription kedaluwarsa | Hapus lalu daftarkan ulang; jangan ganti key |
| Push masuk, klik membuka localhost | URL absolut dari `APP_URL` lama | Gunakan URL relatif seperti implementasi saat ini |
| Notifikasi uji tidak masuk | Service worker belum aktif | Muat ulang halaman, periksa Application > Service Workers |
| Scheduler tidak berjalan | `schedule:work` belum dijalankan | Jalankan scheduler atau cron produksi |
| Error `OpenSSL config not found` saat membuat VAPID | Konfigurasi OpenSSL Windows | Set `OPENSSL_CONF` seperti contoh di atas |
