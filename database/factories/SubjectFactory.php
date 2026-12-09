<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Matematika', 'Bahasa Indonesia', 'IPA', 'IPS', 'Bahasa Inggris',
            'PPKn', 'Seni Budaya', 'PJOK', 'Informatika', 'Pendidikan Agama',
        ]);

        return [
            'name' => $name,
            'code' => strtoupper(fake()->unique()->bothify('??##')),
            'color' => fake()->randomElement(['sky', 'emerald', 'amber', 'violet', 'rose', 'cyan']),
        ];
    }
}
