<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    protected $model = AcademicYear::class;

    public function definition(): array
    {
        $startYear = fake()->numberBetween(2020, 2030);
        return [
            'name' => "{$startYear}/" . ($startYear + 1),
            'semester' => fake()->randomElement(['Ganjil', 'Genap']),
            'start_date' => "{$startYear}-07-15",
            'end_date' => ($startYear + 1) . '-06-30',
            'is_active' => false,
        ];
    }

    public function active(): static
    {
        return $this->state(fn() => ['is_active' => true]);
    }
}