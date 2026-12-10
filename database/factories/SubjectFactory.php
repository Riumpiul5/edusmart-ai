<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Matematika', 'Bahasa Indonesia', 'Bahasa Inggris',
                'Pemrograman Web', 'Basis Data', 'Pemrograman Dasar',
                'Fisika', 'Kimia', 'Sejarah', 'PKn',
            ]) . ' ' . fake()->numberBetween(1, 9),
            'code' => strtoupper(fake()->unique()->bothify('???-###')),
            'description' => fake()->sentence(8),
            'teacher_id' => User::factory()->guru(),
            'academic_year_id' => AcademicYear::factory(),
        ];
    }
}