<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\SaveAnswerRequest;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Services\QuizGradingService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttemptController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private QuizGradingService $grader) {}

    /**
     * Mulai attempt baru atau lanjutkan yang sedang berjalan.
     */
    public function start(Quiz $quiz): RedirectResponse
    {
        $student = Auth::user();

        abort_unless($quiz->isAvailable(), 403, 'Quiz tidak tersedia.');

        // Fallback ke relation kelas yang benar di model Student.
        $classIds = collect();

        if (method_exists($student, 'activeClasses')) {
            $classIds = $student->activeClasses()->pluck('classes.id');
        } elseif (method_exists($student, 'classes')) {
            $classIds = $student->classes()->pluck('classes.id');
        }

        $enrolled = DB::table('class_subject')
            ->whereIn('class_id', $classIds)
            ->where('subject_id', $quiz->subject_id)
            ->exists();

        abort_unless($enrolled, 403, 'Anda tidak terdaftar di kelas mapel ini.');

        // Cek existing in_progress
        $existing = $quiz->attempts()
            ->where('student_id', $student->id)
            ->where('status', 'in_progress')
            ->first();

        if ($existing) {
            if ($this->grader->shouldBeExpired($existing)) {
                $this->grader->grade($existing, true);

                return redirect()
                    ->route('siswa.attempts.result', $existing)
                    ->with('info', 'Waktu pengerjaan telah habis. Jawaban Anda otomatis dikumpulkan.');
            }

            return redirect()->route('siswa.attempts.show', $existing);
        }

        // Cek maksimal attempt
        $count = $quiz->attempts()->where('student_id', $student->id)->count();
        if ($count >= $quiz->max_attempts) {
            return back()->with('error', 'Anda sudah mencapai batas maksimal percobaan.');
        }

        $startedAt = now();
        $attempt = $quiz->attempts()->create([
            'student_id' => $student->id,
            'attempt_number' => $count + 1,
            'started_at' => $startedAt,
            'expires_at' => $startedAt->copy()->addMinutes($quiz->duration_minutes),
            'ip_address' => request()->ip(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('siswa.attempts.show', $attempt);
    }

    /**
     * Halaman pengerjaan quiz.
     */
    public function show(QuizAttempt $attempt): View|RedirectResponse
    {
        $this->authorize('view', $attempt);

        if (!$attempt->isInProgress()) {
            return redirect()->route('siswa.attempts.result', $attempt);
        }

        if ($this->grader->shouldBeExpired($attempt)) {
            $this->grader->grade($attempt, true);

            return redirect()
                ->route('siswa.attempts.result', $attempt)
                ->with('info', 'Waktu pengerjaan telah habis. Jawaban Anda otomatis dikumpulkan.');
        }

        $quiz = $attempt->quiz()->with('subject:id,name')->first();

        $questionData = $this->buildAttemptData($attempt, $quiz);
        $savedAnswers = $attempt->answers()->get()->keyBy('question_id');

        return view('student.attempts.show', [
            'attempt' => $attempt,
            'quiz' => $quiz,
            'questionData' => $questionData,
            'savedAnswers' => $savedAnswers,
            'remainingSeconds' => max(0, now()->diffInSeconds($attempt->expires_at, false)),
            'serverNow' => now()->timestamp * 1000,
            'expiresAt' => $attempt->expires_at->timestamp * 1000,
        ]);
    }

    /**
     * Simpan satu jawaban via AJAX (auto-save).
     */
    public function saveAnswer(SaveAnswerRequest $request, QuizAttempt $attempt): JsonResponse
    {
        $this->authorize('saveAnswer', $attempt);

        $question = Question::findOrFail($request->integer('question_id'));

        $answer = $attempt->answers()->updateOrCreate(
            ['question_id' => $question->id],
            [
                'selected_option_id' => $question->isShortAnswer()
                    ? null
                    : $request->input('selected_option_id'),
                'answer_text' => $question->isShortAnswer()
                    ? trim((string) $request->input('answer_text'))
                    : null,
                'answered_at' => now(),
            ]
        );

        return response()->json([
            'ok' => true,
            'saved_at' => now()->toIso8601String(),
            'remaining' => max(0, now()->diffInSeconds($attempt->expires_at, false)),
        ]);
    }

    /**
     * Kumpulkan semua jawaban + nilai otomatis.
     */
    public function submit(Request $request, QuizAttempt $attempt): RedirectResponse
    {
        $this->authorize('submit', $attempt);

        if ($attempt->isFinished()) {
            return redirect()
                ->route('siswa.attempts.result', $attempt)
                ->with('info', 'Quiz sudah pernah dikumpulkan.');
        }

        $answers = $request->input('answers', []);
        $auto = $request->boolean('auto');

        // Simpan semua jawaban dari form
        DB::transaction(function () use ($attempt, $answers) {
            $questions = $attempt->quiz->questions()->with('options')->get();

            foreach ($questions as $q) {
                $input = $answers[$q->id] ?? null;

                if ($q->isShortAnswer()) {
                    $text = is_string($input) ? trim($input) : null;
                    if ($text !== null && $text !== '') {
                        $attempt->answers()->updateOrCreate(
                            ['question_id' => $q->id],
                            [
                                'answer_text' => $text,
                                'selected_option_id' => null,
                                'answered_at' => now(),
                            ]
                        );
                    }
                } else {
                    $optionId = $input !== null && $input !== '' ? (int) $input : null;

                    // Validasi opsi milik question
                    if ($optionId !== null) {
                        $valid = $q->options->firstWhere('id', $optionId) !== null;
                        if (!$valid) {
                            $optionId = null;
                        }
                    }

                    if ($optionId !== null) {
                        $attempt->answers()->updateOrCreate(
                            ['question_id' => $q->id],
                            [
                                'selected_option_id' => $optionId,
                                'answer_text' => null,
                                'answered_at' => now(),
                            ]
                        );
                    }
                }
            }
        });

        // Nilai
        $this->grader->grade($attempt, $auto);

        return redirect()
            ->route('siswa.attempts.result', $attempt)
            ->with(
                'success',
                $auto
                    ? 'Waktu habis. Jawaban Anda telah dikumpulkan dan dinilai otomatis.'
                    : 'Jawaban berhasil dikumpulkan.'
            );
    }

    /**
     * Ambil urutan soal (dari session; buat baru jika belum ada).
     */
    private function getQuestionOrder(QuizAttempt $attempt, Quiz $quiz): array
    {
        $key = "attempt_{$attempt->id}_qorder";

        if (!session()->has($key)) {
            $ids = $quiz->questions()->orderBy('order_number')->pluck('id')->toArray();
            if ($quiz->shuffle_questions) {
                shuffle($ids);
            }
            session()->put($key, $ids);
        }

        return session()->get($key);
    }

    /**
     * Ambil urutan opsi per soal.
     */
    private function getOptionOrder(QuizAttempt $attempt, Question $question): array
    {
        $key = "attempt_{$attempt->id}_optorder_{$question->id}";

        if (!session()->has($key)) {
            $ids = $question->options()->orderBy('order_number')->pluck('id')->toArray();
            // Acak hanya untuk multiple_choice. B/S tetap "Benar" lalu "Salah".
            if ($question->isMultipleChoice() && $attempt->quiz->shuffle_options) {
                shuffle($ids);
            }
            session()->put($key, $ids);
        }

        return session()->get($key);
    }

    /**
     * Bangun struktur data soal & opsi sesuai urutan.
     */
    private function buildAttemptData(QuizAttempt $attempt, Quiz $quiz): array
    {
        $questionIds = $this->getQuestionOrder($attempt, $quiz);

        $questions = Question::whereIn('id', $questionIds)
            ->with('options')
            ->get()
            ->keyBy('id');

        $result = [];
        foreach ($questionIds as $qid) {
            $question = $questions->get($qid);
            if (!$question) {
                continue;
            }

            if ($question->isShortAnswer()) {
                $result[] = ['question' => $question, 'options' => collect()];
                continue;
            }

            $optionIds = $this->getOptionOrder($attempt, $question);
            $sortedOptions = collect($optionIds)
                ->map(fn ($id) => $question->options->firstWhere('id', $id))
                ->filter();

            $result[] = ['question' => $question, 'options' => $sortedOptions];
        }

        return $result;
    }
}