<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\DailyRoutine;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Task;
use App\Models\TaskCompletion;
use App\Models\User;
use App\Notifications\AnnouncementPublished;
use App\Notifications\RoutineReminder;
use App\Notifications\TestPushNotification;
use App\Services\DocxRoutineImporter;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class IngatAjaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_protected_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    }

    public function test_privacy_page_is_public(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Kebijakan Privasi');
    }

    public function test_login_page_only_shows_demo_account_when_enabled(): void
    {
        config([
            'app.show_demo_account' => true,
            'app.demo_username' => 'demo',
            'app.demo_password' => 'DemoPass123!',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('demo')
            ->assertSee('DemoPass123!')
            ->assertDontSee('LocalAdminPass123!')
            ->assertDontSee('LocalAnnisaPass123!');

        config(['app.show_demo_account' => false]);

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('DemoPass123!');
    }

    public function test_admin_can_login_with_username(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'LocalAdminPass123!']);

        $response = $this->post(route('login.store'), [
            'login' => 'admin',
            'password' => 'LocalAdminPass123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_inactive_student_cannot_login(): void
    {
        User::factory()->inactive()->create([
            'username' => 'siswa-nonaktif',
            'password' => 'LocalStudentPass123!',
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'login' => 'siswa-nonaktif',
            'password' => 'LocalStudentPass123!',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_admin_can_open_all_management_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create(['name' => '7A', 'level' => 'SMP']);
        $subject = Subject::factory()->create();
        $student = User::factory()->forClass($class)->create();
        $schedule = Schedule::factory()->create([
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
        ]);
        $task = Task::factory()->create([
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
            'created_by' => $admin->id,
        ]);
        $activity = Activity::factory()->create([
            'school_class_id' => $class->id,
            'created_by' => $admin->id,
        ]);
        $announcement = Announcement::factory()->create(['created_by' => $admin->id]);
        $routine = DailyRoutine::create([
            'user_id' => $student->id,
            'title' => 'Bangun tidur',
            'category' => 'kesehatan',
            'start_time' => '05:00',
            'end_time' => '05:15',
            'reminder_minutes_before' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        $pages = [
            route('admin.dashboard'),
            route('admin.students.index'),
            route('admin.students.create'),
            route('admin.students.edit', $student),
            route('admin.classes.index'),
            route('admin.classes.create'),
            route('admin.classes.edit', $class),
            route('admin.subjects.index'),
            route('admin.subjects.create'),
            route('admin.subjects.edit', $subject),
            route('admin.schedules.index'),
            route('admin.schedules.create'),
            route('admin.schedules.edit', $schedule),
            route('admin.tasks.index'),
            route('admin.tasks.create'),
            route('admin.tasks.edit', $task),
            route('admin.tasks.progress', $task),
            route('admin.activities.index'),
            route('admin.activities.create'),
            route('admin.activities.edit', $activity),
            route('admin.announcements.index'),
            route('admin.announcements.create'),
            route('admin.announcements.edit', $announcement),
            route('admin.routines.index'),
            route('admin.routines.create'),
            route('admin.routines.edit', $routine),
        ];

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_admin_can_create_school_data(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('admin.classes.store'), [
            'name' => '7A',
            'level' => 'SMP',
            'academic_year' => '2025/2026',
        ])->assertRedirect(route('admin.classes.index'));

        $class = SchoolClass::where('name', '7A')->firstOrFail();

        $this->post(route('admin.subjects.store'), [
            'name' => 'Matematika',
            'code' => 'MTK',
            'color' => 'sky',
        ])->assertRedirect(route('admin.subjects.index'));

        $subject = Subject::where('code', 'MTK')->firstOrFail();

        $this->post(route('admin.students.store'), [
            'name' => 'Aisyah Putri',
            'username' => 'siswa01',
            'email' => 'aisyah@example.test',
            'school_class_id' => $class->id,
            'password' => 'LocalStudentPass123!',
            'password_confirmation' => 'LocalStudentPass123!',
            'is_active' => '1',
        ])->assertRedirect(route('admin.students.index'));

        $student = User::where('username', 'siswa01')->firstOrFail();
        $this->assertSame(User::ROLE_STUDENT, $student->role);

        $this->post(route('admin.schedules.store'), [
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
            'day_of_week' => 1,
            'start_time' => '07:00',
            'end_time' => '08:30',
            'room' => 'Ruang 7A',
            'teacher' => 'Bu Rina',
        ])->assertRedirect(route('admin.schedules.index'));

        $this->post(route('admin.tasks.store'), [
            'title' => 'Latihan pecahan',
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
            'due_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.tasks.index'));

        $this->post(route('admin.activities.store'), [
            'title' => 'Lomba Cerdas Cermat',
            'category' => 'akademik',
            'school_class_id' => $class->id,
            'location' => 'Aula',
            'starts_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.activities.index'));

        $this->post(route('admin.announcements.store'), [
            'title' => 'Persiapan ujian',
            'body' => 'Belajar yang rajin, ya.',
            'publish_now' => '1',
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('schedules', ['school_class_id' => $class->id, 'day_of_week' => 1]);
        $this->assertDatabaseHas('tasks', ['title' => 'Latihan pecahan']);
        $this->assertDatabaseHas('activities', ['title' => 'Lomba Cerdas Cermat']);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => AnnouncementPublished::class,
        ]);
    }

    public function test_admin_can_update_and_delete_data(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create(['name' => '7A']);
        $student = User::factory()->forClass($class)->create();
        $task = Task::factory()->create(['school_class_id' => $class->id]);

        $this->actingAs($admin);

        $this->patch(route('admin.students.update', $student), [
            'name' => 'Nama Baru',
            'username' => $student->username,
            'email' => $student->email,
            'school_class_id' => $class->id,
            'is_active' => '1',
        ])->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('users', ['id' => $student->id, 'name' => 'Nama Baru']);

        $this->delete(route('admin.tasks.destroy', $task))->assertRedirect(route('admin.tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_student_can_open_pages_and_complete_tasks(): void
    {
        $class = SchoolClass::factory()->create(['name' => '7A']);
        $otherClass = SchoolClass::factory()->create(['name' => '8B']);
        $subject = Subject::factory()->create();
        $student = User::factory()->forClass($class)->create();
        $schedule = Schedule::factory()->create([
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
            'day_of_week' => now()->isoWeekday(),
        ]);
        $task = Task::factory()->create([
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
            'due_at' => now()->addDay(),
        ]);
        $foreignTask = Task::factory()->create([
            'school_class_id' => $otherClass->id,
            'due_at' => now()->addDay(),
        ]);
        $activity = Activity::factory()->create([
            'school_class_id' => $class->id,
            'starts_at' => now()->setTime(9, 0),
        ]);
        Announcement::factory()->create(['published_at' => now(), 'school_class_id' => null]);
        DailyRoutine::create([
            'user_id' => $student->id,
            'title' => 'Bangun tidur',
            'category' => 'kesehatan',
            'start_time' => '05:00',
            'end_time' => '05:15',
            'reminder_minutes_before' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($student);

        $this->get(route('student.dashboard'))->assertOk();
        $this->get(route('student.schedule'))->assertOk()->assertSee($schedule->subject->name);
        $this->get(route('student.tasks.index'))->assertOk()->assertSee($task->title);
        $this->get(route('student.activities.index'))->assertOk()->assertSee($activity->title);
        $this->get(route('student.calendar', ['month' => now()->format('Y-m')]))->assertOk();
        $this->get(route('student.notifications.index'))->assertOk();
        $this->get(route('student.routines.index'))->assertOk()->assertSee('Bangun tidur');

        $this->post(route('student.tasks.complete', $task))->assertRedirect();
        $this->assertDatabaseHas('task_completions', ['task_id' => $task->id, 'user_id' => $student->id]);

        $this->post(route('student.tasks.complete', $task))->assertRedirect();
        $this->assertDatabaseMissing('task_completions', ['task_id' => $task->id, 'user_id' => $student->id]);

        $this->post(route('student.tasks.complete', $foreignTask))->assertForbidden();
    }

    public function test_student_can_manage_notifications(): void
    {
        $student = User::factory()->create();
        $student->notify(new TestPushNotification);

        $this->actingAs($student);

        $this->getJson(route('notifications.unread-count'))
            ->assertOk()
            ->assertJson(['count' => 1]);

        $this->get(route('student.notifications.index'))
            ->assertOk()
            ->assertSee('Notifikasi uji coba');

        $this->post(route('student.notifications.read-all'))->assertRedirect();
        $this->assertSame(0, $student->fresh()->unreadNotifications()->count());
    }

    public function test_student_can_subscribe_to_push_notifications(): void
    {
        $student = User::factory()->create();
        $endpoint = 'https://example.com/push/subscription/abc123';

        $this->actingAs($student);

        $this->postJson(route('push.subscribe'), [
            'endpoint' => $endpoint,
            'keys' => [
                'p256dh' => 'public-key-value',
                'auth' => 'auth-token-value',
            ],
            'contentEncoding' => 'aes128gcm',
        ])->assertOk()->assertJson(['subscribed' => true]);

        $this->assertDatabaseHas('push_subscriptions', [
            'subscribable_id' => $student->id,
            'endpoint' => $endpoint,
        ]);

        $this->deleteJson(route('push.unsubscribe'), ['endpoint' => $endpoint])
            ->assertOk()
            ->assertJson(['unsubscribed' => true]);

        $this->assertDatabaseMissing('push_subscriptions', ['endpoint' => $endpoint]);
    }

    public function test_reminder_command_sends_once_per_day_and_skips_completed_tasks(): void
    {
        $class = SchoolClass::factory()->create();
        $student = User::factory()->forClass($class)->create();

        $task = Task::factory()->create([
            'school_class_id' => $class->id,
            'due_at' => now()->addHours(2),
        ]);

        $completedTask = Task::factory()->create([
            'school_class_id' => $class->id,
            'due_at' => now()->addHours(3),
        ]);

        TaskCompletion::create([
            'task_id' => $completedTask->id,
            'user_id' => $student->id,
            'completed_at' => now(),
        ]);

        $this->artisan('ingataja:send-reminders')->assertSuccessful();
        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('reminder_deliveries', [
            'user_id' => $student->id,
            'type' => 'task',
            'related_id' => $task->id,
        ]);

        $this->artisan('ingataja:send-reminders')->assertSuccessful();
        $this->assertDatabaseCount('notifications', 1);
    }

    public function test_annisa_account_is_seeded_with_class_12(): void
    {
        config([
            'app.seed_annisa_name' => 'Klien Contoh',
            'app.seed_annisa_email' => 'annisa@example.test',
            'app.seed_annisa_password' => 'LocalAnnisaPass123!',
        ]);

        $this->seed(DatabaseSeeder::class);

        $annisa = User::where('username', 'anisa')->firstOrFail();

        $this->assertSame('Klien Contoh', $annisa->name);
        $this->assertSame('annisa@example.test', $annisa->email);
        $this->assertSame('12', $annisa->schoolClass->name);
        $this->assertSame('SMA', $annisa->schoolClass->level);
        $this->assertTrue(Hash::check('LocalAnnisaPass123!', $annisa->password));

        $this->post(route('login.store'), [
            'login' => 'annisa@example.test',
            'password' => 'LocalAnnisaPass123!',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($annisa);
    }

    public function test_docx_import_creates_14_routines_without_duplicates(): void
    {
        $class = SchoolClass::factory()->create();
        $client = User::factory()->forClass($class)->create();
        $importer = app(DocxRoutineImporter::class);
        $file = base_path('tests/Fixtures/jadwal-kegiatan-sehari.docx');

        $first = $importer->import($file, $client);

        $this->assertSame(14, $first['processed']);
        $this->assertSame(14, $first['created']);
        $this->assertSame(14, DailyRoutine::where('user_id', $client->id)->count());

        $firstRoutine = DailyRoutine::where('user_id', $client->id)->orderBy('start_time')->firstOrFail();
        $this->assertSame('05:00', substr($firstRoutine->start_time, 0, 5));
        $this->assertSame('Bangun tidur, merapikan tempat tidur', $firstRoutine->title);
        $this->assertSame('kesehatan', $firstRoutine->category);
        $this->assertSame(10, $firstRoutine->reminder_minutes_before);
        $this->assertTrue($firstRoutine->is_active);

        $second = $importer->import($file, $client);

        $this->assertSame(14, $second['processed']);
        $this->assertSame(0, $second['created']);
        $this->assertSame(14, $second['updated']);
        $this->assertSame(14, DailyRoutine::where('user_id', $client->id)->count());
    }

    public function test_admin_can_manage_daily_routines(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create();
        $client = User::factory()->forClass($class)->create();
        $this->actingAs($admin);

        $this->get(route('admin.routines.index'))->assertOk();
        $this->get(route('admin.routines.create'))->assertOk();

        $this->post(route('admin.routines.store'), [
            'user_id' => $client->id,
            'title' => 'Sarapan pagi',
            'category' => 'kesehatan',
            'start_time' => '06:00',
            'end_time' => '06:30',
            'reminder_minutes_before' => 10,
            'is_active' => '1',
        ])->assertRedirect(route('admin.routines.index'));

        $routine = DailyRoutine::where('title', 'Sarapan pagi')->firstOrFail();
        $this->assertSame($client->id, $routine->user_id);
        $this->assertNull($routine->days_of_week);

        $this->patch(route('admin.routines.update', $routine), [
            'user_id' => $client->id,
            'title' => 'Sarapan bersama',
            'category' => 'sosial',
            'start_time' => '06:15',
            'end_time' => '06:45',
            'reminder_minutes_before' => 15,
            'is_active' => '1',
        ])->assertRedirect(route('admin.routines.index'));

        $this->assertDatabaseHas('daily_routines', [
            'id' => $routine->id,
            'title' => 'Sarapan bersama',
            'category' => 'sosial',
            'reminder_minutes_before' => 15,
        ]);

        $this->patch(route('admin.routines.toggle', $routine))->assertRedirect();
        $this->assertFalse($routine->fresh()->is_active);

        $this->delete(route('admin.routines.destroy', $routine))->assertRedirect(route('admin.routines.index'));
        $this->assertDatabaseMissing('daily_routines', ['id' => $routine->id]);
    }

    public function test_routine_reminder_is_sent_10_minutes_before_and_deduplicated(): void
    {
        $this->travelTo(Carbon::parse('2026-12-07 04:50:00'));

        $client = User::factory()->create(['is_active' => true]);

        $routine = DailyRoutine::create([
            'user_id' => $client->id,
            'title' => 'Bangun tidur',
            'category' => 'kesehatan',
            'start_time' => '05:00',
            'end_time' => '05:15',
            'days_of_week' => null,
            'reminder_minutes_before' => 10,
            'is_active' => true,
        ]);

        DailyRoutine::create([
            'user_id' => $client->id,
            'title' => 'Kegiatan hari Selasa',
            'category' => 'lainnya',
            'start_time' => '05:00',
            'end_time' => '05:15',
            'days_of_week' => [2],
            'reminder_minutes_before' => 10,
            'is_active' => true,
        ]);

        $this->artisan('ingataja:send-routine-reminders')->assertSuccessful();

        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $client->id,
            'type' => RoutineReminder::class,
        ]);
        $this->assertDatabaseHas('reminder_deliveries', [
            'user_id' => $client->id,
            'type' => 'routine',
            'related_id' => $routine->id,
        ]);

        $this->artisan('ingataja:send-routine-reminders')->assertSuccessful();
        $this->assertDatabaseCount('notifications', 1);

        $this->travelBack();
    }

    public function test_admin_student_actions_work(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create(['is_active' => true]);

        $this->actingAs($admin);

        $this->patch(route('admin.students.toggle', $student))->assertRedirect();
        $this->assertFalse($student->fresh()->is_active);

        $response = $this->patch(route('admin.students.password', $student));

        $response->assertRedirect()->assertSessionHas('success');

        preg_match('/Password baru: (\S+)/', (string) session('success'), $matches);

        $this->assertArrayHasKey(1, $matches);
        $this->assertTrue(Hash::check($matches[1], $student->fresh()->password));
        $this->assertFalse(Hash::check('LocalStudentPass123!', $student->fresh()->password));
    }

    public function test_create_admin_command_creates_an_active_admin(): void
    {
        $this->artisan('ingataja:create-admin', [
            '--name' => 'Admin IPE',
            '--username' => 'admin_ipe',
            '--email' => 'admin_ipe@example.test',
        ])
            ->expectsQuestion('Password admin (minimal 12 karakter)', 'AdminIPE2026!')
            ->expectsQuestion('Ulangi password admin', 'AdminIPE2026!')
            ->assertSuccessful();

        $admin = User::where('username', 'admin_ipe')->firstOrFail();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertNull($admin->school_class_id);
        $this->assertTrue(Hash::check('AdminIPE2026!', $admin->password));
    }

    public function test_demo_seeder_creates_isolated_demo_data(): void
    {
        $admin = User::factory()->admin()->create();
        $class = SchoolClass::factory()->create(['name' => '12', 'level' => 'SMA']);
        $annisa = User::factory()->forClass($class)->create(['username' => 'anisa']);

        $this->seed(DemoSeeder::class);

        $demo = User::where('username', config('app.demo_username'))->firstOrFail();

        $this->assertSame(User::ROLE_STUDENT, $demo->role);
        $this->assertTrue($demo->is_active);
        $this->assertSame('Demo IPE', $demo->schoolClass->name);
        $this->assertNotSame($class->id, $demo->school_class_id);
        $this->assertSame(0, $annisa->dailyRoutines()->count());

        $this->assertSame(3, Schedule::where('school_class_id', $demo->school_class_id)->count());
        $this->assertSame(2, Task::where('school_class_id', $demo->school_class_id)->count());
        $this->assertSame(1, Activity::where('school_class_id', $demo->school_class_id)->count());
        $this->assertSame(1, Announcement::where('school_class_id', $demo->school_class_id)->count());
        $this->assertSame(4, $demo->dailyRoutines()->count());
        $this->assertSame(1, TaskCompletion::where('user_id', $demo->id)->count());

        $this->seed(DemoSeeder::class);

        $this->assertSame(3, Schedule::where('school_class_id', $demo->school_class_id)->count());
        $this->assertSame(2, Task::where('school_class_id', $demo->school_class_id)->count());
        $this->assertSame(4, $demo->dailyRoutines()->count());
        $this->assertSame(1, TaskCompletion::where('user_id', $demo->id)->count());
        $this->assertSame(0, $annisa->dailyRoutines()->count());
        $this->assertSame($admin->id, Task::where('school_class_id', $demo->school_class_id)->firstOrFail()->created_by);
    }

    public function test_demo_account_can_login(): void
    {
        User::factory()->admin()->create();

        $this->seed(DemoSeeder::class);

        $demo = User::where('username', config('app.demo_username'))->firstOrFail();
        $password = config('app.demo_password') ?: 'DemoIPE2026!';

        $this->post(route('login.store'), [
            'login' => $demo->username,
            'password' => $password,
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($demo);
    }

    public function test_database_seeder_is_blocked_in_production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->expectException(\RuntimeException::class);

        $this->artisan('db:seed', [
            '--class' => DatabaseSeeder::class,
            '--force' => true,
        ]);
    }
}
