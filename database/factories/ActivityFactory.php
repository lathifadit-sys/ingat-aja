<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-1 week', '+3 weeks');

        return [
            'school_class_id' => SchoolClass::factory(),
            'created_by' => null,
            'title' => fake()->randomElement([
                'Senam Pagi Bersama', 'Pemeriksaan Kesehatan Gigi', 'Kerja Bakti Kelas',
                'Lomba Cerdas Cermat', 'Kunjungan Perpustakaan', 'Latihan Pramuka',
            ]),
            'description' => fake()->sentence(12),
            'category' => fake()->randomElement(array_keys(Activity::CATEGORIES)),
            'location' => fake()->randomElement(['Lapangan', 'Aula', 'Perpustakaan', 'UKS']),
            'starts_at' => $start,
            'ends_at' => (clone $start)->modify('+2 hours'),
            'is_all_day' => false,
        ];
    }
}
