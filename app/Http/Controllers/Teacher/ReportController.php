<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $guru = $request->user();
        $classId = $request->input('class');
        $subjectId = $request->input('subject');

        // Filter mapel dan kelas milik guru
        $subjects = Subject::where('teacher_id', $guru->id)->orderBy('name')->get();
        
        $classIds = $guru->subjects()->with('classes')->get()->pluck('classes.*.id')->flatten()->unique();
        $classes = SchoolClass::whereIn('id', $classIds)->orderBy('name')->get();

        $attempts = collect();
        $stats = ['avg' => 0, 'highest' => 0, 'lowest' => 0, 'total' => 0];

        if ($subjectId) {
            $query = QuizAttempt::with(['student:id,name,nis', 'quiz:id,title,subject_id'])
                ->whereHas('quiz', fn ($q) => $q->where('teacher_id', $guru->id))
                ->whereHas('quiz', fn ($q) => $q->where('subject_id', $subjectId))
                ->whereIn('status', ['graded', 'expired'])
                ->whereNotNull('score');

            // Filter by class (jika dipilih)
            if ($classId) {
                $query->whereHas('student.activeClasses', fn ($q) => $q->where('classes.id', $classId));
            }

            $attempts = $query->latest('submitted_at')->get();

            if ($attempts->isNotEmpty()) {
                $stats = [
                    'avg' => round($attempts->avg('score'), 2),
                    'highest' => $attempts->max('score'),
                    'lowest' => $attempts->min('score'),
                    'total' => $attempts->count(),
                ];
            }
        }

        return view('teacher.reports.index', compact(
            'subjects', 'classes', 'subjectId', 'classId', 'attempts', 'stats'
        ));
    }
}