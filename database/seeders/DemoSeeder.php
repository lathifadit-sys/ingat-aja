<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\DailyRoutine;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Task;
use App\Models\TaskCompletion;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->orderBy('id')->first();

        if (! $admin) {
            throw new \RuntimeException('Buat admin terlebih dahulu dengan ingataja:create-admin sebelum menjalankan DemoSeeder.');
        }

        $username = config('app.demo_username') ?: 'demo';
        $email = 'demo@ingataja.test';

        if (User::where('email', $email)->where('username', '!=', $username)->exists()) {
            throw new \RuntimeException("Email {$email} sudah dipakai akun lain.");
        }

        $class = SchoolClass::updateOrCreate(
            ['name' => 'Demo IPE', 'level' => 'SMA'],
            ['academic_year' => '2026/2027']
        );

        $demo = User::firstOrNew(['username' => $username]);

        if ($demo->exists && $demo->isAdmin()) {
            throw new \RuntimeException("Username {$username} sudah dipakai akun admin.");
        }

        $demo->fill([
            'name' => 'Klien Demo IPE',
            'email' => $email,
            'password' => config('app.demo_password') ?: 'DemoIPE2026!',
            'role' => User::ROLE_STUDENT,
            'is_active' => true,
            'school_class_id' => $class->id,
        ])->save();

        $subjects = collect([
            ['name' => 'Matematika Demo', 'code' => 'DMTK', 'color' => 'sky'],
            ['name' => 'Bahasa Indonesia Demo', 'code' => 'DBIN', 'color' => 'emerald'],
            ['name' => 'Ilmu Pengetahuan Alam Demo', 'code' => 'DIPA', 'color' => 'amber'],
        ])->mapWithKeys(function (array $data) {
            $subject = Subject::updateOrCreate(['code' => $data['code']], $data);

            return [$data['code'] => $subject];
        });

        $schedules = [
            ['day_of_week' => 1, 'start_time' => '07:30', 'end_time' => '09:00', 'subject' => 'DMTK', 'room' => 'Ruang Demo', 'teacher' => 'Guru Demo'],
            ['day_of_week' => 2, 'start_time' => '07:30', 'end_time' => '09:00', 'subject' => 'DBIN', 'room' => 'Ruang Demo', 'teacher' => 'Guru Demo'],
            ['day_of_week' => 3, 'start_time' => '09:15', 'end_time' => '10:45', 'subject' => 'DIPA', 'room' => 'Lab Demo', 'teacher' => 'Guru Demo'],
        ];

        foreach ($schedules as $row) {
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
                ]
            );
        }

        Task::firstOrCreate(
            ['school_class_id' => $class->id, 'title' => 'Latihan pecahan demo'],
            [
                'subject_id' => $subjects['DMTK']->id,
                'created_by' => $admin->id,
                'description' => 'Kerjakan lima soal pecahan sebagai contoh tugas.',
                'due_at' => now()->addDays(2)->setTime(17, 0),
            ]
        );

        $completedTask = Task::firstOrCreate(
            ['school_class_id' => $class->id, 'title' => 'Membaca cerita pendek demo'],
            [
                'subject_id' => $subjects['DBIN']->id,
                'created_by' => $admin->id,
                'description' => 'Contoh tugas yang sudah ditandai selesai.',
                'due_at' => now()->addDay()->setTime(19, 0),
            ]
        );

        TaskCompletion::firstOrCreate(
            ['task_id' => $completedTask->id, 'user_id' => $demo->id],
            ['completed_at' => now()]
        );

        Activity::firstOrCreate(
            ['school_class_id' => $class->id, 'title' => 'Diskusi kelompok demo'],
            [
                'created_by' => $admin->id,
                'description' => 'Contoh kegiatan kelas untuk mencoba kalender.',
                'category' => 'akademik',
                'location' => 'Ruang Demo',
                'starts_at' => now()->addDays(3)->setTime(9, 0),
                'ends_at' => now()->addDays(3)->setTime(11, 0),
                'is_all_day' => false,
            ]
        );

        Announcement::firstOrCreate(
            ['school_class_id' => $class->id, 'title' => 'Selamat datang di akun demo'],
            [
                'created_by' => $admin->id,
                'body' => 'Akun ini berisi data fiktif untuk mencoba fitur IngatAja. Data klien utama tidak ditampilkan di sini.',
                'published_at' => now(),
            ]
        );

        $routines = [
            ['title' => 'Bangun pagi demo', 'category' => 'kesehatan', 'start_time' => '05:00', 'end_time' => '05:15', 'sort_order' => 1],
            ['title' => 'Sarapan demo', 'category' => 'kesehatan', 'start_time' => '06:00', 'end_time' => '06:30', 'sort_order' => 2],
            ['title' => 'Belajar sore demo', 'category' => 'akademik', 'start_time' => '16:00', 'end_time' => '17:00', 'sort_order' => 3],
            ['title' => 'Istirahat malam demo', 'category' => 'kesehatan', 'start_time' => '21:00', 'end_time' => '21:30', 'sort_order' => 4],
        ];

        foreach ($routines as $routine) {
            DailyRoutine::updateOrCreate(
                [
                    'user_id' => $demo->id,
                    'start_time' => $routine['start_time'],
                    'title' => $routine['title'],
                ],
                [
                    'category' => $routine['category'],
                    'end_time' => $routine['end_time'],
                    'days_of_week' => null,
                    'reminder_minutes_before' => 10,
                    'is_active' => true,
                    'sort_order' => $routine['sort_order'],
                ]
            );
        }
    }
}
