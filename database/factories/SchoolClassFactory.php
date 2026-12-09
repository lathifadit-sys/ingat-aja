<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['1A', '2B', '5A', '8B', '11 IPA 1']),
            'level' => fake()->randomElement(SchoolClass::LEVELS),
            'academic_year' => '2026/2027',
        ];
    }
}
