<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizAttemptFactory extends Factory
{
    protected $model = QuizAttempt::class;

    public function definition(): array
    {
        $started = now()->subMinutes(fake()->numberBetween(10, 60));
        return [
            'quiz_id' => Quiz::factory(),
            'student_id' => User::factory()->siswa(),
            'attempt_number' => 1,
            'started_at' => $started,
            'expires_at' => $started->copy()->addMinutes(60),
            'submitted_at' => null,
            'duration_seconds' => null,
            'score' => null,
            'correct_count' => 0,
            'wrong_count' => 0,
            'total_questions' => 0,
            'is_passed' => null,
            'status' => 'in_progress',
            'ip_address' => fake()->ipv4(),
        ];
    }

    public function completed(float $score = 80, bool $passed = true): static
    {
        return $this->state(fn() => [
            'status' => 'graded',
            'submitted_at' => now(),
            'duration_seconds' => fake()->numberBetween(300, 1800),
            'score' => $score,
            'is_passed' => $passed,
        ]);
    }
}