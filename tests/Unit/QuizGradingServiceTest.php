<?php

namespace Tests\Unit;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\QuizGradingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizGradingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_correct_gives_100(): void
    {
        [$quiz, $attempt] = $this->setupQuizAttempt(3);

        foreach ($quiz->questions as $q) {
            $correctOpt = $q->options->firstWhere('is_correct', true);
            $attempt->answers()->create([
                'question_id' => $q->id,
                'selected_option_id' => $correctOpt->id,
            ]);
        }

        $graded = app(QuizGradingService::class)->grade($attempt);

        $this->assertEquals(100, (float) $graded->score);
        $this->assertEquals(3, $graded->correct_count);
        $this->assertEquals(0, $graded->wrong_count);
        $this->assertTrue($graded->is_passed);
    }

    public function test_partial_correct_gives_proportional_score(): void
    {
        [$quiz, $attempt] = $this->setupQuizAttempt(4);

        foreach ($quiz->questions as $i => $q) {
            $correct = $q->options->firstWhere('is_correct', true);
            $wrong = $q->options->firstWhere('is_correct', false);
            $attempt->answers()->create([
                'question_id' => $q->id,
                'selected_option_id' => $i < 2 ? $correct->id : $wrong->id,
            ]);
        }

        $graded = app(QuizGradingService::class)->grade($attempt);

        $this->assertEquals(50, (float) $graded->score);
        $this->assertEquals(2, $graded->correct_count);
    }

    public function test_unanswered_counted_as_wrong(): void
    {
        [$quiz, $attempt] = $this->setupQuizAttempt(3);

        // Jawab hanya 1 benar
        $q = $quiz->questions->first();
        $correct = $q->options->firstWhere('is_correct', true);
        $attempt->answers()->create([
            'question_id' => $q->id,
            'selected_option_id' => $correct->id,
        ]);

        $graded = app(QuizGradingService::class)->grade($attempt);

        $this->assertEquals(33.33, (float) $graded->score);
        $this->assertEquals(1, $graded->correct_count);
        $this->assertEquals(2, $graded->wrong_count);
        $this->assertEquals(3, $graded->answers()->count());
    }

    public function test_weighted_scoring(): void
    {
        [$quiz, $attempt] = $this->setupQuizAttempt(2);

        // Soal 1 bobot 1 (benar), soal 2 bobot 3 (salah)
        $quiz->questions[0]->update(['weight' => 1]);
        $quiz->questions[1]->update(['weight' => 3]);
        $quiz->refresh()->load('questions.options');

        $correct1 = $quiz->questions[0]->options->firstWhere('is_correct', true);
        $wrong2 = $quiz->questions[1]->options->firstWhere('is_correct', false);

        $attempt->answers()->create(['question_id' => $quiz->questions[0]->id, 'selected_option_id' => $correct1->id]);
        $attempt->answers()->create(['question_id' => $quiz->questions[1]->id, 'selected_option_id' => $wrong2->id]);

        $graded = app(QuizGradingService::class)->grade($attempt);

        // (1/4) * 100 = 25
        $this->assertEquals(25.00, (float) $graded->score);
    }

    public function test_short_answer_case_insensitive(): void
    {
        $quiz = Quiz::factory()->create(['kkm' => 75]);
        $q = Question::factory()->shortAnswer()->create([
            'quiz_id' => $quiz->id,
            'correct_answer_text' => 'SELECT',
            'weight' => 1,
        ]);

        $attempt = QuizAttempt::factory()->create([
            'quiz_id' => $quiz->id,
            'status' => 'in_progress',
        ]);

        $attempt->answers()->create([
            'question_id' => $q->id,
            'answer_text' => 'select',
        ]);

        $graded = app(QuizGradingService::class)->grade($attempt);

        $this->assertEquals(100, (float) $graded->score);
    }

    public function test_short_answer_trims_and_collapses_spaces(): void
    {
        $quiz = Quiz::factory()->create();
        $q = Question::factory()->shortAnswer()->create([
            'quiz_id' => $quiz->id,
            'correct_answer_text' => 'Budi Santoso',
            'weight' => 1,
        ]);

        $attempt = QuizAttempt::factory()->create([
            'quiz_id' => $quiz->id,
            'status' => 'in_progress',
        ]);

        $attempt->answers()->create([
            'question_id' => $q->id,
            'answer_text' => '  budi   santoso  ',
        ]);

        $graded = app(QuizGradingService::class)->grade($attempt);

        $this->assertEquals(100, (float) $graded->score);
    }

    public function test_expired_status_set_when_auto_submitted(): void
    {
        [$quiz, $attempt] = $this->setupQuizAttempt(1);
        $attempt->update([
            'expires_at' => now()->subMinute(),
        ]);

        $graded = app(QuizGradingService::class)->grade($attempt, true);

        $this->assertEquals('expired', $graded->status);
    }

    public function test_idempotent_when_already_graded(): void
    {
        [$quiz, $attempt] = $this->setupQuizAttempt(1);
        $attempt->update(['status' => 'graded', 'score' => 50]);

        $graded = app(QuizGradingService::class)->grade($attempt);

        // Score tidak berubah
        $this->assertEquals(50, (float) $graded->score);
    }

    private function setupQuizAttempt(int $numQuestions): array
    {
        $quiz = Quiz::factory()->published()->create(['kkm' => 75]);

        for ($i = 1; $i <= $numQuestions; $i++) {
            $q = Question::factory()->create([
                'quiz_id' => $quiz->id,
                'type' => 'multiple_choice',
                'order_number' => $i,
                'weight' => 1,
            ]);
            foreach (['A', 'B', 'C', 'D'] as $j => $opt) {
                $q->options()->create([
                    'option_text' => "Opsi $opt",
                    'is_correct' => $j === 0,
                    'order_number' => $j + 1,
                ]);
            }
        }

        $attempt = QuizAttempt::factory()->create([
            'quiz_id' => $quiz->id,
            'status' => 'in_progress',
            'expires_at' => now()->addHour(),
        ]);

        $quiz->refresh()->load('questions.options');

        return [$quiz, $attempt];
    }
}