<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\StudentBadge;
use Illuminate\Support\Facades\DB;

class QuizGradingService
{
    /**
     * Nilai attempt. Idempoten — dapat dipanggil berkali-kali.
     *
     * @param  bool  $autoSubmitted true jika dipicu timer/expiry, bukan klik user.
     */
    public function grade(QuizAttempt $attempt, bool $autoSubmitted = false): QuizAttempt
    {
        return DB::transaction(function () use ($attempt, $autoSubmitted) {
            $attempt = QuizAttempt::lockForUpdate()->find($attempt->id);

            if ($attempt->isFinished()) {
                return $attempt;
            }

            $attempt->load(['quiz.questions.options', 'answers']);
            $quiz = $attempt->quiz;

            $totalWeight = 0;
            $earnedWeight = 0;
            $correctCount = 0;
            $wrongCount = 0;

            foreach ($quiz->questions as $question) {
                $totalWeight += $question->weight;

                $answer = $attempt->answers->firstWhere('question_id', $question->id);
                $isCorrect = false;
                $scoreEarned = 0;

                if ($answer === null) {
                    $answer = $attempt->answers()->create([
                        'question_id' => $question->id,
                        'is_correct' => false,
                        'score_earned' => 0,
                    ]);
                }

                if ($question->isShortAnswer()) {
                    $isCorrect = $this->checkShortAnswer(
                        $answer->answer_text,
                        $question->correct_answer_text
                    );
                } else {
                    $correctOption = $question->options->firstWhere('is_correct', true);
                    $isCorrect = $correctOption !== null
                        && $answer->selected_option_id === $correctOption->id;
                }

                if ($isCorrect) {
                    $correctCount++;
                    $scoreEarned = $question->weight;
                    $earnedWeight += $question->weight;
                } else {
                    $wrongCount++;
                }

                $answer->update([
                    'is_correct' => $isCorrect,
                    'score_earned' => $scoreEarned,
                    'answered_at' => $answer->answered_at ?? now(),
                ]);
            }

            $score = $totalWeight > 0
                ? round(($earnedWeight / $totalWeight) * 100, 2)
                : 0;

            $duration = $attempt->started_at->diffInSeconds(now());
            $wasExpired = $autoSubmitted || now()->greaterThan($attempt->expires_at);

            $attempt->update([
                'score' => $score,
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'total_questions' => $quiz->questions->count(),
                'is_passed' => $score >= $quiz->kkm,
                'submitted_at' => $attempt->submitted_at ?? now(),
                'duration_seconds' => $duration,
                'status' => $wasExpired ? 'expired' : 'graded',
            ]);

            // ==========================================
            // LOGIKA TAMBAHAN TAHAP 13: BADGE / LENCANA
            // ==========================================
            if ($score == 100) {
                $badge = Badge::firstOrCreate(
                    ['name' => 'Nilai Sempurna'],
                    [
                        'description' => 'Mendapatkan nilai 100 pada sebuah quiz.',
                        'icon' => 'bi-star-fill'
                    ]
                );

                StudentBadge::firstOrCreate(
                    [
                        'student_id' => $attempt->student_id,
                        'badge_id' => $badge->id,
                    ],
                    [
                        'awarded_at' => now(),
                    ]
                );
            }

            return $attempt->fresh();
        });
    }

    /**
     * Bandingkan jawaban isian singkat dengan normalisasi.
     */
    public function checkShortAnswer(?string $given, ?string $expected): bool
    {
        if ($given === null || $expected === null) {
            return false;
        }

        $a = $this->normalize($given);
        $b = $this->normalize($expected);

        if ($a === '') {
            return false;
        }

        return $a === $b;
    }

    /**
     * Normalisasi: lowercase, trim, collapse whitespace.
     */
    protected function normalize(string $text): string
    {
        $text = mb_strtolower(trim($text));
        $text = preg_replace('/\s+/', ' ', $text);

        return $text;
    }

    /**
     * Klasifikasi status attempt berdasarkan waktu.
     */
    public function shouldBeExpired(QuizAttempt $attempt): bool
    {
        return now()->greaterThan($attempt->expires_at);
    }
}