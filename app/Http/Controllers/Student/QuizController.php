<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;  
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $student = Auth::user();

        $quizzes = Quiz::availableFor($student)
            ->with('subject:id,name')
            ->withCount(['attempts as my_attempts_count' => fn ($q) =>
                $q->where('student_id', $student->id)])
            ->with(['attempts' => fn ($q) =>
                $q->where('student_id', $student->id)->latest()])
            ->orderBy('end_at')
            ->paginate(12);

        return view('student.quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz): View
    {
        $student = Auth::user();

        // Pastikan quiz available untuk siswa
        abort_unless($quiz->isAvailable(), 404);

        $classIds = collect();

        if (method_exists($student, 'classes')) {
            $classIds = $student->classes()->pluck('classes.id');
        } elseif (method_exists($student, 'classrooms')) {
            $classIds = $student->classrooms()->pluck('classes.id');
        } elseif (method_exists($student, 'classStudents')) {
            $classIds = $student->classStudents()->pluck('class_id');
        }

        $enrolled = DB::table('class_subject')
            ->whereIn('class_id', $classIds)
            ->where('subject_id', $quiz->subject_id)
            ->exists();

        abort_unless($enrolled, 403, 'Anda tidak terdaftar di kelas mapel ini.');

        $quiz->load(['subject:id,name', 'material:id,title']);

        $myAttempts = $quiz->attempts()
            ->where('student_id', $student->id)
            ->withCount('answers')
            ->latest()
            ->get();

        $inProgress = $myAttempts->firstWhere('status', 'in_progress');
        $usedAttempts = $myAttempts->count();
        $canStart = $usedAttempts < $quiz->max_attempts
            && $quiz->status === 'published'
            && now()->between($quiz->start_at, $quiz->end_at);

        return view('student.quizzes.show', compact(
            'quiz', 'myAttempts', 'inProgress', 'usedAttempts', 'canStart'
        ));
    }
}