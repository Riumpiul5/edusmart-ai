<?php

namespace Database\Factories;

use App\Models\QuestionBank;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionBankFactory extends Factory
{
    protected $model = QuestionBank::class;

    public function definition(): array
    {
        return [
            'teacher_id' => User::factory()->guru(),
            'subject_id' => Subject::factory(),
            'type' => 'multiple_choice',
            'question_text' => fake()->sentence(8) . '?',
            'options' => [
                ['text' => fake()->sentence(3), 'is_correct' => false],
                ['text' => fake()->sentence(3), 'is_correct' => true],
                ['text' => fake()->sentence(3), 'is_correct' => false],
                ['text' => fake()->sentence(3), 'is_correct' => false],
            ],
            'correct_answer_text' => null,
            'weight' => 1,
            'tags' => null,
        ];
    }
}