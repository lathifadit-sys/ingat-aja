<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_class_id' => null,
            'created_by' => null,
            'title' => fake()->sentence(5),
            'body' => fake()->paragraph(3),
            'published_at' => now(),
        ];
    }
}
