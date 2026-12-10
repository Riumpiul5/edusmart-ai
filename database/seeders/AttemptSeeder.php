<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttemptSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'siswa')->get();
        $quizzes = Quiz::where('status', 'published')
            ->where('end_at', '>=', now())
            ->where('start_at', '<=', now())
            ->with('questions.options')
            ->get();

        if ($quizzes->isEmpty() || $students->isEmpty()) {
            $this->command?->warn('AttemptSeeder: tidak ada quiz published, dilewati.');
            return;
        }

        $totalAttempts = 0;

        foreach ($students as $student) {
            // Ambil 2-4 quiz random per siswa
            $pickedQuizzes = $quizzes->shuffle()->take(rand(2, 4));

            foreach ($pickedQuizzes as $quiz) {
                // Skip jika sudah pernah buat (idempoten)
                if (QuizAttempt::where('quiz_id', $quiz->id)
                    ->where('student_id', $student->id)->exists()) {
                    continue;
                }

                $totalQuestions = $quiz->questions->count();
                if ($totalQuestions === 0) continue;

                // Nilai realistis 55-98
                $targetScore = rand(55, 98);
                $correctTarget = (int) round(($targetScore / 100) * $totalQuestions);

                $startedAt = now()
                    ->subDays(rand(1, 20))
                    ->setTime(rand(8, 15), rand(0, 59));
                $duration = rand(400, min($quiz->duration_minutes * 60, 2000));
                $submittedAt = $startedAt->copy()->addSeconds($duration);

                $attempt = QuizAttempt::create([
                    'quiz_id' => $quiz->id,
                    'student_id' => $student->id,
                    'attempt_number' => 1,
                    'started_at' => $startedAt,
                    'expires_at' => $startedAt->copy()->addMinutes($quiz->duration_minutes),
                    'submitted_at' => $submittedAt,
                    'duration_seconds' => $duration,
                    'total_questions' => $totalQuestions,
                    'status' => 'graded',
                    'ip_address' => '127.0.0.1',
                ]);

                // Buat jawaban supaya riwayat realistis
                $correctNow = 0;
                $questions = $quiz->questions->shuffle()->values();
                foreach ($questions as $i => $question) {
                    $shouldBeCorrect = $i < $correctTarget;

                    if ($question->isShortAnswer()) {
                        $attempt->answers()->create([
                            'question_id' => $question->id,
                            'answer_text' => $shouldBeCorrect
                                ? $question->correct_answer_text
                                : 'jawaban salah',
                            'is_correct' => $shouldBeCorrect,
                            'score_earned' => $shouldBeCorrect ? $question->weight : 0,
                            'answered_at' => $startedAt->copy()->addMinutes(rand(1, 5)),
                        ]);
                    } else {
                        $correctOpt = $question->options->firstWhere('is_correct', true);
                        $wrongOpts = $question->options->where('is_correct', false);

                        $picked = $shouldBeCorrect
                            ? $correctOpt
                            : $wrongOpts->random();

                        $attempt->answers()->create([
                            'question_id' => $question->id,
                            'selected_option_id' => $picked?->id,
                            'is_correct' => $shouldBeCorrect,
                            'score_earned' => $shouldBeCorrect ? $question->weight : 0,
                            'answered_at' => $startedAt->copy()->addMinutes(rand(1, 5)),
                        ]);
                    }

                    if ($shouldBeCorrect) $correctNow++;
                }

                // Hitung skor final berdasarkan weight
                $totalWeight = $quiz->questions->sum('weight');
                $earnedWeight = $attempt->answers->where('is_correct', true)
                    ->sum(fn ($a) => $a->question->weight);
                $score = $totalWeight > 0 ? round(($earnedWeight / $totalWeight) * 100, 2) : 0;

                $attempt->update([
                    'score' => $score,
                    'correct_count' => $correctNow,
                    'wrong_count' => $totalQuestions - $correctNow,
                    'is_passed' => $score >= $quiz->kkm,
                ]);

                $totalAttempts++;
            }
        }

        $this->command?->info("AttemptSeeder selesai: {$totalAttempts} attempt.");
    }
}