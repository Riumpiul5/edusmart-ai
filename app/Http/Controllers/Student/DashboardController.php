<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $siswa = auth()->user();

        // Mapel yang dapat diakses berdasarkan kelas aktif
        $classIds = $siswa->activeClasses()->pluck('classes.id');
        $subjectIds = Subject::whereHas('classes', fn ($q) => $q->whereIn('classes.id', $classIds))
            ->pluck('id');

        $stats = [
            'materi' => Material::whereIn('subject_id', $subjectIds)
                ->where('is_published', true)
                ->count(),
            'quiz' => Quiz::whereIn('subject_id', $subjectIds)
                ->where('status', 'published')
                ->where('end_at', '>=', now())
                ->count(),
            'dikerjakan' => $siswa->quizAttempts()
                ->whereIn('status', ['submitted', 'graded', 'expired'])
                ->count(),
            'rata_nilai' => $siswa->quizAttempts()
                ->whereNotNull('score')
                ->avg('score'),
        ];

        $availableQuizzes = Quiz::whereIn('subject_id', $subjectIds)
            ->where('status', 'published')
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->with('subject:id,name')
            ->latest('start_at')
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact('stats', 'availableQuizzes'));
    }
}