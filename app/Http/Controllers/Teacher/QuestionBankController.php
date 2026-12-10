<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\QuestionBankRequest;
use App\Models\QuestionBank;
use App\Models\Subject;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class QuestionBankController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $guru = Auth::user();
        $search = trim((string) $request->input('q'));
        $subjectId = $request->input('subject');
        $type = $request->input('type');

        $banks = QuestionBank::ownedBy($guru->id)
            ->with('subject:id,name')
            ->when($search !== '', fn ($q) => $q->where('question_text', 'like', "%{$search}%"))
            ->when($subjectId, fn ($q) => $q->where('subject_id', $subjectId))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $subjects = $this->teacherSubjects($guru->id);

        return view('teacher.question-banks.index', compact('banks', 'subjects', 'search', 'subjectId', 'type'));
    }

    public function create(): View
    {
        return view('teacher.question-banks.form', [
            'bank' => new QuestionBank(['type' => 'multiple_choice', 'weight' => 1]),
            'subjects' => $this->teacherSubjects(Auth::id()),
        ]);
    }

    public function store(QuestionBankRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['teacher_id'] = Auth::id();

        $data = $this->normalizeOptions($data);

        QuestionBank::create($data);

        return redirect()
            ->route('guru.question-banks.index')
            ->with('success', 'Soal berhasil ditambahkan ke bank soal.');
    }

    public function edit(QuestionBank $questionBank): View
    {
        $this->authorize('update', $questionBank);

        return view('teacher.question-banks.form', [
            'bank' => $questionBank,
            'subjects' => $this->teacherSubjects(Auth::id()),
        ]);
    }

    public function update(QuestionBankRequest $request, QuestionBank $questionBank): RedirectResponse
    {
        $this->authorize('update', $questionBank);

        $data = $request->validated();
        $data = $this->normalizeOptions($data);

        $questionBank->update($data);

        return redirect()
            ->route('guru.question-banks.index')
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(QuestionBank $questionBank): RedirectResponse
    {
        $this->authorize('delete', $questionBank);

        $questionBank->delete();

        return redirect()
            ->route('guru.question-banks.index')
            ->with('success', 'Soal berhasil dihapus dari bank soal.');
    }

    /**
     * Ambil daftar mata pelajaran yang diajar guru.
     */
    private function teacherSubjects($teacherId)
    {
        return \App\Models\User::findOrFail($teacherId)
            ->subjects()
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * Normalisasi data opsi sesuai tipe soal sebelum disimpan.
     */
    private function normalizeOptions(array $data): array
    {
        $type = $data['type'];

        if ($type === 'multiple_choice') {
            $opts = [];
            foreach ($data['options'] as $i => $opt) {
                $opts[] = [
                    'text' => trim($opt['text']),
                    'is_correct' => ((int) $data['correct_index'] === $i),
                ];
            }
            $data['options'] = $opts;
            $data['correct_answer_text'] = null;
        } elseif ($type === 'true_false') {
            $correct = (int) $data['correct_tf'] === 1;
            $data['options'] = [
                ['text' => 'Benar', 'is_correct' => $correct],
                ['text' => 'Salah', 'is_correct' => ! $correct],
            ];
            $data['correct_answer_text'] = null;
        } else { // short_answer
            $data['options'] = null;
        }

        unset($data['correct_index'], $data['correct_tf']);

        return $data;
    }
}