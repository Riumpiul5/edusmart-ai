<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizFactory extends Factory
{
    protected $model = Quiz::class;

    public function definition(): array
    {
        return [
            'subject_id' => Subject::factory(),
            'material_id' => null,
            'teacher_id' => User::factory()->guru(),
            'title' => 'Quiz: ' . fake()->sentence(3),
            'description' => fake()->paragraph(1),
            'instructions' => 'Baca setiap soal dengan teliti.',
            'duration_minutes' => fake()->numberBetween(15, 90),
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(7),
            'kkm' => 75,
            'max_attempts' => 1,
            'shuffle_questions' => true,
            'shuffle_options' => true,
            'show_result_immediately' => true,
            'show_answers_after' => null,
            'status' => 'draft',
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
        return $this->state(fn() => ['status' => 'published']);
    }
}