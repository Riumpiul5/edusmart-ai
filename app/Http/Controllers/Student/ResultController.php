<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function result(QuizAttempt $attempt, Request $request): View
    {
        Gate::authorize('view', $attempt);

        abort_unless($attempt->isFinished(), 404, 'Quiz belum selesai.');

        $attempt->load([
            'quiz.subject:id,name',
            'quiz:id,title,kkm,show_result_immediately,show_answers_after,teacher_id',
            'answers.question.options',
        ]);

        $quiz = $attempt->quiz;
        $showResult = $quiz->show_result_immediately || $attempt->student_id !== $request->user()?->id;
        $showAnswers = $quiz->show_answers_after !== null
            && now()->greaterThanOrEqualTo($quiz->show_answers_after);

        return view('student.attempts.result', compact(
            'attempt', 'quiz', 'showResult', 'showAnswers'
        ));
    }

    public function history(Request $request): View
    {
        $student = $request->user();

        $attempts = QuizAttempt::where('student_id', $student->id)
            ->with('quiz:id,title,subject_id,kkm')
            ->whereIn('status', ['submitted', 'graded', 'expired'])
            ->latest('submitted_at')
            ->paginate(15);

        $stats = [
            'total' => QuizAttempt::where('student_id', $student->id)
                ->whereIn('status', ['submitted', 'graded', 'expired'])->count(),
            'avg' => QuizAttempt::where('student_id', $student->id)
                ->whereNotNull('score')->avg('score'),
            'best' => QuizAttempt::where('student_id', $student->id)
                ->whereNotNull('score')->max('score'),
            'passed' => QuizAttempt::where('student_id', $student->id)
                ->where('is_passed', true)->count(),
        ];

        return view('student.history.index', compact('attempts', 'stats'));
    }
}