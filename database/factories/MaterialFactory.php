<?php

namespace Database\Factories;

use App\Models\Material;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaterialFactory extends Factory
{
    protected $model = Material::class;

    public function definition(): array
    {
        return [
            'subject_id' => Subject::factory(),
            'teacher_id' => User::factory()->guru(),
            'title' => 'Materi: ' . fake()->sentence(4),
            'description' => fake()->paragraph(2),
            'content' => fake()->paragraphs(5, true),
            'file_path' => null,
            'file_original_name' => null,
            'file_type' => null,
            'file_size' => null,
            'is_published' => fake()->boolean(70),
            'published_at' => fake()->optional(0.7)->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function forSubject(Subject $subject): static
    {
        return $this->state([
            'subject_id' => $subject->id,
            'teacher_id' => $subject->teacher_id,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn() => [
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}