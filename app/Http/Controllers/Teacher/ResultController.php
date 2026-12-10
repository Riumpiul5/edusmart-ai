<?php

namespace App\Http\Controllers\Teacher;

use App\Exports\ResultsExport;
use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ResultController extends Controller
{
    public function index(Request $request): View
    {
        $guru = Auth::user();
        $quizId = $request->input('quiz');
        $search = trim((string) $request->input('q'));

        $quizzes = Quiz::where('teacher_id', $guru->id)->orderBy('title')->get();

        $attempts = QuizAttempt::with(['quiz:id,title,subject_id', 'student:id,name,nis'])
            ->whereHas('quiz', fn ($q) => $q->where('teacher_id', $guru->id))
            ->when($quizId, fn ($q) => $q->where('quiz_id', $quizId))
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('student', fn ($sq) => $sq
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%"));
            })
            ->whereIn('status', ['graded', 'expired'])
            ->latest('submitted_at')
            ->paginate(20)
            ->withQueryString();

        return view('teacher.results.index', compact('attempts', 'quizzes', 'quizId', 'search'));
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getExportData($request);
        $title = 'Hasil Quiz - ' . now()->format('d M Y');
        
        return Excel::download(new ResultsExport($data, $title), 'hasil-quiz.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getExportData($request);
        $title = 'Hasil Quiz - ' . now()->format('d M Y');

        $pdf = Pdf::loadView('exports.leaderboard_pdf', [
            'items' => $data,
            'title' => $title,
            'type' => 'results',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('hasil-quiz.pdf');
    }

    private function getExportData(Request $request): array
    {
        $guru = Auth::user();
        $quizId = $request->input('quiz');

        $attempts = QuizAttempt::with(['quiz:id,title', 'student:id,name,nis'])
            ->whereHas('quiz', fn ($q) => $q->where('teacher_id', $guru->id))
            ->when($quizId, fn ($q) => $q->where('quiz_id', $quizId))
            ->whereIn('status', ['graded', 'expired'])
            ->latest('submitted_at')
            ->get();

        // Tambahkan peringkat untuk ekspor
        $leaderboard = app(\App\Services\LeaderboardService::class);

        $method = new \ReflectionMethod($leaderboard, 'assignRanking');
        $method->setAccessible(true);

        return $method->invoke($leaderboard, $attempts)->all();
    }
}