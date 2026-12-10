<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Subject;
use App\Services\LeaderboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function __construct(private LeaderboardService $leaderboard) {}

    public function index(Request $request): View
    {
        $student = Auth::user();
        
        // Fallback untuk model yang belum punya relasi activeClasses() atau
        // menggunakan struktur pivot yang berbeda dari asumsi awal.
        if (method_exists($student, 'activeClasses')) {
            $classIds = $student->activeClasses()->pluck('classes.id');
        } elseif (method_exists($student, 'classes')) {
            $classIds = $student->classes()->wherePivot('is_active', true)->pluck('classes.id');
        } else {
            $classIds = DB::table('class_student')
                ->where('student_id', $student->id)
                ->where('is_active', true)
                ->pluck('class_id');
        }

        $subjectIds = Subject::whereHas('classes', fn ($q) => $q->whereIn('classes.id', $classIds))
            ->pluck('id');
            
        $subjects = Subject::whereIn('id', $subjectIds)->orderBy('name')->get();
        
        $quizzes = Quiz::whereIn('subject_id', $subjectIds)
            ->where('status', 'published')
            ->orderBy('title')->get();

        $subjectId = $request->input('subject');
        $quizId = $request->input('quiz');

        $top10 = collect();
        $myRanking = null;
        $title = 'Leaderboard';
        $stats = ['avg' => 0, 'highest' => 0, 'lowest' => 0, 'total' => 0];

        if ($quizId) {
            $quiz = Quiz::whereIn('subject_id', $subjectIds)->findOrFail($quizId);
            $fullData = $this->leaderboard->forQuiz($quiz);
            $title = "Peringkat Quiz: {$quiz->title}";
            $stats = $this->leaderboard->getStats($fullData);
            $top10 = $fullData->take(10);
            $myRanking = $fullData->firstWhere('student_id', $student->id);
        } elseif ($subjectId) {
            $subject = Subject::whereIn('id', $subjectIds)->findOrFail($subjectId);
            $fullData = $this->leaderboard->forSubject($subject);
            $title = "Peringkat Mapel: {$subject->name}";
            $stats = $this->leaderboard->getStats($fullData);
            $top10 = $fullData->take(10);
            $myRanking = $fullData->firstWhere('student_id', $student->id);
        }

        // Sensor nama untuk top 10 (privasi)
        $top10 = $top10->map(function ($item) use ($student) {
            // Jangan sensor nama diri sendiri
            if ($item->student_id !== $student->id) {
                $item->display_name = $this->leaderboard->maskName($item->student->name);
            } else {
                $item->display_name = $item->student->name . ' (Anda)';
            }
            return $item;
        });

        return view('student.leaderboard.index', compact(
            'subjects', 'quizzes', 'subjectId', 'quizId',
            'top10', 'myRanking', 'title', 'stats'
        ));
    }
}