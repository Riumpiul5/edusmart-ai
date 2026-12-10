<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $student = request()->user();
        $classIds = $student->activeClasses()->pluck('classes.id');
        
        $subjectsIds = \App\Models\Subject::whereHas('classes', fn($q) => $q->whereIn('classes.id', $classIds))->pluck('id');

        // Tampilkan pengumuman untuk kelasnya, mapelnya, atau pengumuman global (class_id & subject_id null)
        $announcements = Announcement::with(['teacher:id,name', 'subject:id,name'])
            ->whereNotNull('published_at')
            ->where(function ($q) use ($classIds, $subjectsIds) {
                $q->whereNull('class_id')->whereNull('subject_id')
                  ->orWhereIn('class_id', $classIds)
                  ->orWhereIn('subject_id', $subjectsIds);
            })
            ->latest('published_at')
            ->paginate(10);

        return view('student.announcements.index', compact('announcements'));
    }
}