<?php

namespace Database\Factories;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->randomElement(['07:00', '08:00', '09:30', '10:30', '13:00']);

        return [
            'school_class_id' => SchoolClass::factory(),
            'subject_id' => Subject::factory(),
            'day_of_week' => fake()->numberBetween(1, 5),
            'start_time' => $start,
            'end_time' => date('H:i', strtotime($start.' +90 minutes')),
            'room' => 'Ruang '.fake()->numberBetween(1, 12),
            'teacher' => fake()->name(),
            'note' => null,
        ];
    }
}
