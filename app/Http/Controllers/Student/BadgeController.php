<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BadgeController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $badges = $user->badges()->orderByDesc('student_badges.awarded_at')->get();
        return view('student.badges.index', compact('badges'));
    }
}
