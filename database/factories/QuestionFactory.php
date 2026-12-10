<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'source_bank_id' => null,
            'type' => 'multiple_choice',
            'question_text' => fake()->sentence(8) . '?',
            'correct_answer_text' => null,
            'weight' => 1,
            'order_number' => fake()->numberBetween(1, 20),
        ];
    }

    public function trueFalse(): static
    {
        return $this->state(fn() => ['type' => 'true_false']);
    }

    public function shortAnswer(): static
    {
        return $this->state(fn() => ['type' => 'short_answer']);
    }
}