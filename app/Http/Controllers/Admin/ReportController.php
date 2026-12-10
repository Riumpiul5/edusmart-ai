<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_attempts' => QuizAttempt::whereIn('status', ['graded', 'expired'])->count(),
            'avg_score' => round(QuizAttempt::whereNotNull('score')->avg('score') ?? 0, 2),
            'pass_rate' => 0,
        ];

        if ($stats['total_attempts'] > 0) {
            $passed = QuizAttempt::where('is_passed', true)->count();
            $stats['pass_rate'] = round(($passed / $stats['total_attempts']) * 100, 1);
        }

        $classStats = SchoolClass::withCount([
    'students' => function ($query) {
        $query->where('class_student.is_active', true);
    }
        ])
        ->with(['major:id,name'])
        ->get();

        return view('admin.reports.index', compact('stats', 'classStats'));
    }
}