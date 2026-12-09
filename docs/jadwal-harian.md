# Jadwal Harian dari File Word

## Ringkasan

Jadwal harian klien contoh (username `anisa`) diimpor sekali dari file:

```text
storage/app/imports/jadwal-kegiatan-sehari.docx
```

File asli berasal dari `Jadwal Kegiatan Sehari.docx`. Isinya 14 baris kegiatan, mulai pukul 05.00 sampai 21.00. Jadwal berlaku setiap hari dan pengingat dikirim 10 menit sebelum kegiatan.

## Data yang dibuat

- Kelas `12`, level `SMA`, tahun ajaran `2026/2027`
- Akun klien:
  - Username: `anisa`
  - Nama, email, dan password mengikuti variabel `SEED_ANNISA_*` di `.env` lokal
- 14 baris `daily_routines` milik klien tersebut

## Perintah import

```powershell
php artisan ingataja:import-daily-routine
```

Perintah ini idempotent. Jika dijalankan lagi dengan file yang sama, data diperbarui, bukan diduplikasi. Untuk file lain:

```powershell
php artisan ingataja:import-daily-routine "C:\path\jadwal.docx" --user=anisa
```

## Hasil parsing

| Jam | Kegiatan | Kategori |
| --- | --- | --- |
| 05.00-05.15 | Bangun tidur, merapikan tempat tidur | Kesehatan |
| 05.15-05.35 | Peregangan dan olahraga ringan | Kesehatan |
| 05.35-07.00 | Mandi, sarapan, bersiap, dan berangkat sekolah | Kesehatan |
| 07.00-14.00 | Belajar di sekolah | Akademik |
| 14.00-14.30 | Perjalanan pulang | Lainnya |
| 14.30-15.00 | Makan dan istirahat | Kesehatan |
| 15.00-15.45 | Olahraga: bersepeda, jalan cepat, atau bermain olahraga | Kesehatan |
| 15.45-16.15 | Mandi dan bersantai | Kesehatan |
| 16.15-17.15 | Mengerjakan PR atau mengulang pelajaran | Akademik |
| 17.15-17.45 | Membantu pekerjaan rumah | Sosial |
| 17.45-19.00 | Ibadah, makan malam, dan waktu bersama keluarga | Sosial |
| 19.00-20.30 | Belajar atau mempersiapkan tugas esok hari | Akademik |
| 20.30-21.00 | Mengurangi penggunaan HP dan bersiap tidur | Kesehatan |
| 21.00-05.00 | Tidur malam | Kesehatan |

## Pengingat

Scheduler menjalankan:

```powershell
php artisan ingataja:send-routine-reminders
```

Setiap menit, sistem memeriksa jadwal aktif dan mengirim notifikasi 10 menit sebelum jam mulai. Contoh:

- Kegiatan 05.00 -> notifikasi 04.50
- Kegiatan 21.00 -> notifikasi 20.50

Dedupe disimpan di `reminder_deliveries` dengan kunci:

```text
routine:{routine_id}:user:{user_id}:{tanggal}:{jam}
```

Artinya, satu kegiatan hanya dikirim sekali per klien per hari.

## Halaman terkait

- Admin: `/admin/routines`
- Klien: `/klien/jadwal-harian`

Admin dapat mengubah nama kegiatan, kategori, jam, waktu pengingat, dan status aktif tanpa mengimpor ulang Word.

## Pengujian

```powershell
php artisan test --filter=docx_import
php artisan test --filter=routine_reminder
```

Test menggunakan fixture `tests/Fixtures/jadwal-kegiatan-sehari.docx` dan memastikan:

- 14 baris terbaca
- import ulang tidak membuat duplikat
- notifikasi terkirim 10 menit sebelum kegiatan
- notifikasi tidak dobel saat perintah dijalankan dua kali
- jadwal dengan hari yang tidak sesuai dilewati
