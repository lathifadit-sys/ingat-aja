<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Task;
use App\Models\TaskCompletion;
use App\Models\User;
use App\Notifications\AnnouncementPublished;
use App\Notifications\TaskReminder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('DatabaseSeeder demo tidak boleh dijalankan di production. Gunakan ingataja:create-admin dan DemoSeeder.');
        }

        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin IngatAja',
                'email' => 'admin@ingataja.test',
                'password' => Hash::make(config('app.seed_admin_password')),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'school_class_id' => null,
            ]
        );

        $class = SchoolClass::firstOrCreate(
            ['name' => '7A', 'level' => 'SMP'],
            ['academic_year' => '2025/2026']
        );

        $class8 = SchoolClass::firstOrCreate(
            ['name' => '8B', 'level' => 'SMP'],
            ['academic_year' => '2025/2026']
        );

        $class12 = SchoolClass::firstOrCreate(
            ['name' => '12', 'level' => 'SMA'],
            ['academic_year' => '2026/2027']
        );

        $annisa = User::updateOrCreate(
            ['username' => 'anisa'],
            [
                'name' => config('app.seed_annisa_name'),
                'email' => config('app.seed_annisa_email'),
                'password' => Hash::make(config('app.seed_annisa_password')),
                'role' => User::ROLE_STUDENT,
                'is_active' => true,
                'school_class_id' => $class12->id,
            ]
        );

        $subjects = collect([
            ['name' => 'Matematika', 'code' => 'MTK', 'color' => 'sky'],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN', 'color' => 'emerald'],
            ['name' => 'Ilmu Pengetahuan Alam', 'code' => 'IPA', 'color' => 'amber'],
            ['name' => 'Bahasa Inggris', 'code' => 'BIG', 'color' => 'violet'],
            ['name' => 'Informatika', 'code' => 'INF', 'color' => 'cyan'],
        ])->mapWithKeys(function (array $data) {
            $subject = Subject::updateOrCreate(['code' => $data['code']], $data);

            return [$data['code'] => $subject];
        });

        $students = collect([
            ['username' => 'siswa01', 'name' => 'Aisyah Putri', 'email' => 'aisyah@ingataja.test'],
            ['username' => 'siswa02', 'name' => 'Budi Santoso', 'email' => 'budi@ingataja.test'],
            ['username' => 'siswa03', 'name' => 'Citra Dewi', 'email' => 'citra@ingataja.test'],
        ])->mapWithKeys(function (array $data) use ($class) {
            $student = User::updateOrCreate(
                ['username' => $data['username']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make(config('app.seed_student_password')),
                    'role' => User::ROLE_STUDENT,
                    'is_active' => true,
                    'school_class_id' => $class->id,
                ]
            );

            return [$data['username'] => $student];
        });

        $demoStudent = $students['siswa01'];

        $scheduleRows = [
            ['day_of_week' => 1, 'start_time' => '07:30', 'end_time' => '09:00', 'subject' => 'MTK', 'room' => 'Ruang 7A', 'teacher' => 'Bu Rina'],
            ['day_of_week' => 1, 'start_time' => '09:15', 'end_time' => '10:45', 'subject' => 'BIN', 'room' => 'Ruang 7A', 'teacher' => 'Pak Andi'],
            ['day_of_week' => 2, 'start_time' => '07:30', 'end_time' => '09:00', 'subject' => 'IPA', 'room' => 'Lab IPA', 'teacher' => 'Bu Sari'],
            ['day_of_week' => 2, 'start_time' => '09:15', 'end_time' => '10:45', 'subject' => 'BIG', 'room' => 'Ruang 7A', 'teacher' => 'Miss Lina'],
            ['day_of_week' => 3, 'start_time' => '07:30', 'end_time' => '09:00', 'subject' => 'MTK', 'room' => 'Ruang 7A', 'teacher' => 'Bu Rina'],
            ['day_of_week' => 3, 'start_time' => '09:15', 'end_time' => '10:45', 'subject' => 'INF', 'room' => 'Lab Komputer', 'teacher' => 'Pak Dedi'],
            ['day_of_week' => 4, 'start_time' => '07:30', 'end_time' => '09:00', 'subject' => 'IPA', 'room' => 'Lab IPA', 'teacher' => 'Bu Sari'],
            ['day_of_week' => 5, 'start_time' => '07:30', 'end_time' => '09:00', 'subject' => 'BIN', 'room' => 'Ruang 7A', 'teacher' => 'Pak Andi', 'note' => 'Bawa buku cerita favoritmu.'],
        ];

        foreach ($scheduleRows as $row) {
            Schedule::updateOrCreate(
                [
                    'school_class_id' => $class->id,
                    'day_of_week' => $row['day_of_week'],
                    'start_time' => $row['start_time'],
                ],
                [
                    'subject_id' => $subjects[$row['subject']]->id,
                    'end_time' => $row['end_time'],
                    'room' => $row['room'],
                    'teacher' => $row['teacher'],
                    'note' => $row['note'] ?? null,
                ]
            );
        }

        $mathTask = Task::firstOrCreate(
            ['school_class_id' => $class->id, 'title' => 'Latihan 20 soal pecahan'],
            [
                'subject_id' => $subjects['MTK']->id,
                'created_by' => $admin->id,
                'description' => 'Kerjakan di buku latihan. Tulis caranya, bukan hanya jawaban akhir.',
                'due_at' => now()->addDays(2)->setTime(15, 0),
            ]
        );

        Task::firstOrCreate(
            ['school_class_id' => $class->id, 'title' => 'Menulis cerita pengalaman liburan'],
            [
                'subject_id' => $subjects['BIN']->id,
                'created_by' => $admin->id,
                'description' => 'Minimal satu halaman. Gunakan tanda baca yang benar.',
                'due_at' => now()->addDay()->setTime(20, 0),
            ]
        );

        $overdueTask = Task::firstOrCreate(
            ['school_class_id' => $class->id, 'title' => 'Menghafal kosakata bahasa Inggris'],
            [
                'subject_id' => $subjects['BIG']->id,
                'created_by' => $admin->id,
                'description' => 'Hafalkan 15 kosakata tentang kegiatan sehari-hari.',
                'due_at' => now()->subDay()->setTime(19, 0),
            ]
        );

        TaskCompletion::firstOrCreate(
            ['task_id' => $overdueTask->id, 'user_id' => $demoStudent->id],
            ['completed_at' => now()->subDays(2)]
        );

        Task::firstOrCreate(
            ['school_class_id' => $class8->id, 'title' => 'Rangkuman bab sistem pencernaan'],
            [
                'subject_id' => $subjects['IPA']->id,
                'created_by' => $admin->id,
                'description' => 'Buat rangkuman satu halaman beserta gambar sederhana.',
                'due_at' => now()->addDays(3)->setTime(15, 0),
            ]
        );

        Activity::firstOrCreate(
            ['title' => 'Upacara Bendera'],
            [
                'created_by' => $admin->id,
                'description' => 'Upacara rutin setiap Senin. Gunakan seragam lengkap.',
                'category' => 'akademik',
                'school_class_id' => null,
                'location' => 'Lapangan sekolah',
                'starts_at' => now()->next('Monday')->setTime(7, 0),
                'ends_at' => now()->next('Monday')->setTime(7, 45),
                'is_all_day' => false,
            ]
        );

        Activity::firstOrCreate(
            ['title' => 'Lomba Cerdas Cermat'],
            [
                'created_by' => $admin->id,
                'description' => 'Setiap kelas mengirim satu tim berisi tiga klien. Daftar ke wali kelas.',
                'category' => 'akademik',
                'school_class_id' => $class->id,
                'location' => 'Aula sekolah',
                'starts_at' => now()->addDays(5)->setTime(9, 0),
                'ends_at' => now()->addDays(5)->setTime(12, 0),
                'is_all_day' => false,
            ]
        );

        Activity::firstOrCreate(
            ['title' => 'Jumat Bersih'],
            [
                'created_by' => $admin->id,
                'description' => 'Bersih-bersih kelas dan lingkungan sekolah bersama.',
                'category' => 'sosial',
                'school_class_id' => null,
                'location' => 'Lingkungan sekolah',
                'starts_at' => now()->next('Friday')->setTime(7, 30),
                'ends_at' => now()->next('Friday')->setTime(9, 0),
                'is_all_day' => false,
            ]
        );

        $announcement = Announcement::firstOrCreate(
            ['title' => 'Selamat datang di IngatAja'],
            [
                'created_by' => $admin->id,
                'body' => 'Mulai sekarang jadwal, tugas, kegiatan, dan pengumuman sekolah bisa kamu lihat di satu tempat. Jangan lupa aktifkan notifikasi HP agar tidak ada tugas yang terlewat.',
                'school_class_id' => null,
                'published_at' => now(),
            ]
        );

        if ($announcement->wasRecentlyCreated) {
            $demoStudent->notify(new AnnouncementPublished($announcement));
        }

        if ($mathTask->wasRecentlyCreated) {
            $demoStudent->notify(new TaskReminder($mathTask));
        }
    }
}
