<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_class_id' => SchoolClass::factory(),
            'subject_id' => Subject::factory(),
            'created_by' => null,
            'title' => fake()->randomElement([
                'Latihan Soal Bab 3', 'Menulis Ringkasan Cerita', 'Membuat Poster Kesehatan',
                'Menghafal Kosakata Baru', 'Proyek Kelompok IPA', 'Laporan Praktikum',
            ]),
            'description' => fake()->sentence(14),
            'due_at' => fake()->dateTimeBetween('now', '+10 days'),
        ];
    }
}
