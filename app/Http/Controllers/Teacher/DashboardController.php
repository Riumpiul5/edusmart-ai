<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $guru = auth()->user();

        $totalStudents = User::where('role', 'siswa')
            ->whereHas('classes.subjects', fn ($q) => $q->where('teacher_id', $guru->id))
            ->count();

        $avgScore = QuizAttempt::whereHas('quiz', fn ($q) => $q->where('teacher_id', $guru->id))
            ->whereNotNull('score')
            ->avg('score');

        $stats = [
            'mapel'  => $guru->subjects()->count(),
            'materi' => $guru->materialsCreated()->count(),
            'quiz'   => $guru->quizzesCreated()->count(),
            'siswa'  => $totalStudents,
        ];

        $activeQuizzes = Quiz::where('teacher_id', $guru->id)
            ->where('status', 'published')
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->with('subject')
            ->latest('start_at')
            ->take(5)
            ->get();

        $recentAttempts = QuizAttempt::with(['quiz:id,title', 'student:id,name'])
            ->whereHas('quiz', fn ($q) => $q->where('teacher_id', $guru->id))
            ->latest('started_at')
            ->take(5)
            ->get();

        return view('guru.dashboard', compact(
            'stats', 'avgScore', 'activeQuizzes', 'recentAttempts'
        ));
    }
}