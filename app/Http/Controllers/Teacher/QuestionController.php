<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\QuestionRequest;
use App\Models\Question;
use App\Models\QuestionBank;
use App\Models\Quiz;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuestionController extends Controller
{
    use AuthorizesRequests;
    public function create(Quiz $quiz): View
    {
        $this->authorize('modifyQuestions', $quiz);

        $nextOrder = ($quiz->questions()->max('order_number') ?? 0) + 1;

        return view('teacher.quizzes.questions.form', [
            'quiz' => $quiz,
            'question' => new Question(['type' => 'multiple_choice', 'weight' => 1, 'order_number' => $nextOrder]),
        ]);
    }

    public function store(QuestionRequest $request, Quiz $quiz): RedirectResponse
    {
        $this->authorize('modifyQuestions', $quiz);

        $data = $request->validated();
        $data['quiz_id'] = $quiz->id;

        DB::transaction(function () use ($data, $request, $quiz) {
            // Jika dicentang, simpan juga ke bank soal
            $bankId = null;
            if ($request->boolean('save_to_bank')) {
                $bank = QuestionBank::create([
                    'teacher_id' => Auth::id(),
                    'subject_id' => $quiz->subject_id,
                    'type' => $data['type'],
                    'question_text' => $data['question_text'],
                    'options' => $this->buildOptionsPayload($data),
                    'correct_answer_text' => $data['correct_answer_text'] ?? null,
                    'weight' => $data['weight'],
                ]);
                $bankId = $bank->id;
            }

            $question = Question::create([
                'quiz_id' => $quiz->id,
                'source_bank_id' => $bankId,
                'type' => $data['type'],
                'question_text' => $data['question_text'],
                'correct_answer_text' => $data['correct_answer_text'] ?? null,
                'weight' => $data['weight'],
                'order_number' => ($quiz->questions()->max('order_number') ?? 0) + 1,
            ]);

            $this->createOptions($question, $data);
        });

        return redirect()
            ->route('guru.quizzes.show', $quiz)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(Quiz $quiz, Question $question): View
    {
        $this->authorize('modifyQuestions', $quiz);
        abort_unless($question->quiz_id === $quiz->id, 404);

        $question->load('options');

        return view('teacher.quizzes.questions.form', compact('quiz', 'question'));
    }

    public function update(QuestionRequest $request, Quiz $quiz, Question $question): RedirectResponse
    {
        $this->authorize('modifyQuestions', $quiz);
        abort_unless($question->quiz_id === $quiz->id, 404);

        $data = $request->validated();

        DB::transaction(function () use ($data, $question) {
            $question->update([
                'type' => $data['type'],
                'question_text' => $data['question_text'],
                'correct_answer_text' => $data['correct_answer_text'] ?? null,
                'weight' => $data['weight'],
            ]);

            // Hapus semua opsi lama, buat ulang
            $question->options()->delete();
            $this->createOptions($question, $data);
        });

        return redirect()
            ->route('guru.quizzes.show', $quiz)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz, Question $question): RedirectResponse
    {
        $this->authorize('modifyQuestions', $quiz);
        abort_unless($question->quiz_id === $quiz->id, 404);

        $question->delete();

        return redirect()
            ->route('guru.quizzes.show', $quiz)
            ->with('success', 'Soal berhasil dihapus.');
    }

    /**
     * Bangun payload `options` JSON untuk bank soal.
     */
    private function buildOptionsPayload(array $data): ?array
    {
        if ($data['type'] === 'multiple_choice') {
            $opts = [];
            foreach ($data['options'] as $i => $opt) {
                $opts[] = [
                    'text' => trim($opt['text']),
                    'is_correct' => ((int) $data['correct_index'] === $i),
                ];
            }
            return $opts;
        }

        if ($data['type'] === 'true_false') {
            $correct = (int) $data['correct_tf'] === 1;
            return [
                ['text' => 'Benar', 'is_correct' => $correct],
                ['text' => 'Salah', 'is_correct' => ! $correct],
            ];
        }

        return null;
    }

    /**
     * Buat opsi-opsi untuk question yang baru dibuat/diupdate.
     */
    private function createOptions(Question $question, array $data): void
    {
        if ($data['type'] === 'multiple_choice') {
            foreach ($data['options'] as $i => $opt) {
                $question->options()->create([
                    'option_text' => trim($opt['text']),
                    'is_correct' => ((int) $data['correct_index'] === $i),
                    'order_number' => $i + 1,
                ]);
            }
        } elseif ($data['type'] === 'true_false') {
            $correct = (int) $data['correct_tf'] === 1;
            $question->options()->createMany([
                ['option_text' => 'Benar', 'is_correct' => $correct, 'order_number' => 1],
                ['option_text' => 'Salah', 'is_correct' => ! $correct, 'order_number' => 2],
            ]);
        }
        // short_answer: tidak ada option
    }
}