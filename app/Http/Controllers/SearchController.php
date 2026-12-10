<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Quiz;
use App\Models\Announcement;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q'));
        $user = Auth::user();
        
        $materials = collect();
        $quizzes = collect();
        $announcements = collect();
        $users = collect();

        if ($q !== '') {
            if ($user && $user->role === 'admin') {
                $users = User::where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->take(10)->get();
                $materials = Material::with('subject:id,name')->where('title', 'like', "%{$q}%")->take(10)->get();
                $quizzes = Quiz::with('subject:id,name')->where('title', 'like', "%{$q}%")->take(10)->get();
            } 
            elseif ($user && strtolower((string) $user->role) === 'guru') {
                $materials = Material::with('subject:id,name')->where('teacher_id', $user->id)->where('title', 'like', "%{$q}%")->take(10)->get();
                $quizzes = Quiz::with('subject:id,name')->where('teacher_id', $user->id)->where('title', 'like', "%{$q}%")->take(10)->get();
            } 
            elseif ($user && strtolower((string) $user->role) === 'siswa') {
                $classIds = collect();

                if (method_exists($user, 'activeClasses')) {
                    $classIds = $user->activeClasses()->pluck('classes.id');
                } elseif (method_exists($user, 'classes')) {
                    $classIds = $user->classes()->pluck('classes.id');
                } elseif (method_exists($user, 'classrooms')) {
                    $classIds = $user->classrooms()->pluck('classes.id');
                }

                $subjectIds = Subject::whereHas('classes', fn($q) => $q->whereIn('classes.id', $classIds))->pluck('id');
                
                $materials = Material::with('subject:id,name')->whereIn('subject_id', $subjectIds)->where('is_published', true)->where('title', 'like', "%{$q}%")->take(10)->get();
                $quizzes = Quiz::with('subject:id,name')->whereIn('subject_id', $subjectIds)->where('status', 'published')->where('title', 'like', "%{$q}%")->take(10)->get();
                $announcements = Announcement::with('teacher:id,name')->where(function($sq) use ($classIds, $subjectIds) {
                    $sq->whereNull('class_id')->whereNull('subject_id')->orWhereIn('class_id', $classIds)->orWhereIn('subject_id', $subjectIds);
                })->where('title', 'like', "%{$q}%")->take(10)->get();
            }
        }

        return view('search.index', compact('q', 'materials', 'quizzes', 'announcements', 'users'));
    }
}