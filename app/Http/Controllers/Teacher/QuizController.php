<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\QuizRequest;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class QuizController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request): View
    {
        $guru = Auth::user();
        $search = trim((string) $request->input('q'));
        $subjectId = $request->input('subject');
        $status = $request->input('status');

        $quizzes = Quiz::ownedBy($guru->id)
            ->with('subject:id,name')
            ->withCount('questions')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($subjectId, fn ($q) => $q->where('subject_id', $subjectId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $subjects = Subject::where('teacher_id', $guru->id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('teacher.quizzes.index', compact('quizzes', 'subjects', 'search', 'subjectId', 'status'));
    }

    public function create(): View
    {
        return view('teacher.quizzes.form', [
            'quiz' => new Quiz([
                'duration_minutes' => 30,
                'kkm' => 75,
                'max_attempts' => 1,
                'shuffle_questions' => true,
                'shuffle_options' => true,
                'show_result_immediately' => true,
            ]),
            'subjects' => Subject::where('teacher_id', Auth::id())
                ->orderBy('name')
                ->get(['id', 'name']),
            'materials' => Material::where('teacher_id', Auth::id())
                ->orderBy('title')->get(['id', 'title', 'subject_id']),
        ]);
    }

    public function store(QuizRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['teacher_id'] = Auth::id();
        $data['status'] = 'draft';
        $data['shuffle_questions'] = $request->boolean('shuffle_questions');
        $data['shuffle_options'] = $request->boolean('shuffle_options');
        $data['show_result_immediately'] = $request->boolean('show_result_immediately');

        $quiz = Quiz::create($data);

        ActivityLogger::log('quiz.created', 'Membuat quiz: ' . $quiz->title, $quiz);

        return redirect()
            ->route('guru.quizzes.show', $quiz)
            ->with('success', 'Quiz berhasil dibuat (status draft). Silakan tambahkan soal.');
    }

    public function show(Quiz $quiz): View
    {
        $this->authorize('view', $quiz);

        $quiz->load(['subject:id,name', 'material:id,title', 'questions.options']);

        return view('teacher.quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz): View
    {
        $this->authorize('update', $quiz);

        return view('teacher.quizzes.form', [
            'quiz' => $quiz,
            'subjects' => Subject::where('teacher_id', Auth::id())
                ->orderBy('name')
                ->get(['id', 'name']),
            'materials' => Material::where('teacher_id', Auth::id())
                ->orderBy('title')->get(['id', 'title', 'subject_id']),
        ]);
    }

    public function update(QuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);

        $data = $request->validated();
        $data['shuffle_questions'] = $request->boolean('shuffle_questions');
        $data['shuffle_options'] = $request->boolean('shuffle_options');
        $data['show_result_immediately'] = $request->boolean('show_result_immediately');

        $quiz->update($data);

        return redirect()
            ->route('guru.quizzes.show', $quiz)
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $this->authorize('delete', $quiz);

        $quiz->delete();

        return redirect()
            ->route('guru.quizzes.index')
            ->with('success', 'Quiz berhasil dihapus.');
    }

    public function publish(Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);

        if (! $quiz->questions()->exists()) {
            return back()->with('error', 'Quiz harus memiliki minimal satu soal sebelum dipublikasikan.');
        }

        if ($quiz->end_at->isPast()) {
            return back()->with('error', 'Batas waktu quiz sudah terlewat. Perbarui dahulu.');
        }

        $quiz->update(['status' => 'published']);\App\Services\NotificationService::notifyQuizPublished($quiz);

        return back()->with('success', 'Quiz berhasil dipublikasikan. Siswa dapat mulai mengerjakan.');
    }

    public function unpublish(Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);

        if ($quiz->hasAttempts()) {
            return back()->with(
                'error',
                'Quiz tidak dapat dikembalikan ke draft karena sudah memiliki attempt siswa. Gunakan tombol Tutup untuk menonaktifkan quiz.'
            );
        }

        $quiz->update(['status' => 'draft']);

        return back()->with('success', 'Quiz ditarik ke draft.');
    }

    public function close(Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);

        $quiz->update(['status' => 'closed']);

        return back()->with('success', 'Quiz telah ditutup. Siswa tidak dapat lagi mengerjakan quiz ini.');
    }

    public function reopen(Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);

        if ($quiz->end_at->isPast()) {
            return back()->with('error', 'Batas waktu quiz sudah terlewat. Perbarui batas waktu terlebih dahulu.');
        }

        $quiz->update(['status' => 'published']);

        return back()->with('success', 'Quiz dibuka kembali.');
    }
}