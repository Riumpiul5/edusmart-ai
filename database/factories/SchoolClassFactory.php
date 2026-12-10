<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    public function definition(): array
    {
        $level = fake()->randomElement(['X', 'XI', 'XII']);
        $suffix = fake()->numberBetween(1, 4);

        return [
            'name' => "{$level} " . fake()->randomElement(['RPL', 'TKJ', 'MM', 'AKL']) . " {$suffix}",
            'level' => $level,
            'major_id' => Major::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'homeroom_teacher_id' => User::factory()->guru(),
        ];
    }
}