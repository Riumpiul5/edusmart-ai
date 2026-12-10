<?php

namespace App\Http\Controllers\Teacher;

use App\Exports\LeaderboardExport;
use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Subject;
use App\Services\LeaderboardService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class LeaderboardController extends Controller
{
    public function __construct(private LeaderboardService $leaderboard) {}

    public function index(Request $request): View
    {
        $guru = Auth::user();
        $subjectId = $request->input('subject');
        $quizId = $request->input('quiz');
        $search = trim((string) $request->input('q'));

        $subjects = Subject::where('teacher_id', $guru->id)->orderBy('name')->get();
        $quizzes = Quiz::where('teacher_id', $guru->id)
            ->when($subjectId, fn ($q) => $q->where('subject_id', $subjectId))
            ->orderBy('title')->get();

        $data = collect();
        $title = 'Leaderboard';
        $stats = ['avg' => 0, 'highest' => 0, 'lowest' => 0, 'total' => 0];

        if ($quizId) {
            $quiz = Quiz::where('teacher_id', $guru->id)->findOrFail($quizId);
            $data = $this->leaderboard->forQuiz($quiz, $search);
            $title = "Leaderboard Quiz: {$quiz->title}";
        } elseif ($subjectId) {
            $subject = Subject::where('teacher_id', $guru->id)->findOrFail($subjectId);
            $data = $this->leaderboard->forSubject($subject, $search);
            $title = "Leaderboard Mapel: {$subject->name}";
        }

        if ($quizId || $subjectId) {
            $stats = $this->leaderboard->getStats($data);
        }

        return view('teacher.leaderboard.index', compact(
            'subjects', 'quizzes', 'subjectId', 'quizId', 'search',
            'data', 'title', 'stats'
        ));
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getFilteredData($request);
        $title = 'Leaderboard ' . now()->format('d M Y');

        return Excel::download(new LeaderboardExport($data, $title), 'leaderboard.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getFilteredData($request);
        $title = 'Leaderboard ' . now()->format('d M Y');

        $pdf = Pdf::loadView('exports.leaderboard_pdf', [
            'items' => $data,
            'title' => $title,
            'type' => 'leaderboard',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('leaderboard.pdf');
    }

    private function getFilteredData(Request $request): array
    {
        $guru = Auth::user();
        $subjectId = $request->input('subject');
        $quizId = $request->input('quiz');

        if ($quizId) {
            $quiz = Quiz::where('teacher_id', $guru->id)->findOrFail($quizId);
            return $this->leaderboard->forQuiz($quiz)->all();
        }

        if ($subjectId) {
            $subject = Subject::where('teacher_id', $guru->id)->findOrFail($subjectId);
            return $this->leaderboard->forSubject($subject)->all();
        }

        return [];
    }
}