<?php

namespace Database\Factories;

use App\Models\Major;
use Illuminate\Database\Eloquent\Factories\Factory;

class MajorFactory extends Factory
{
    protected $model = Major::class;

    public function definition(): array
    {
        $code = strtoupper(fake()->unique()->bothify('??'));
        return [
            'name' => 'Jurusan ' . fake()->words(2, true),
            'code' => $code . '-' . fake()->unique()->numerify('###'),
            'description' => fake()->sentence(10),
        ];
    }
}