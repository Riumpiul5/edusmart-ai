<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::where('teacher_id', Auth::id())
            ->with(['schoolClass:id,name', 'subject:id,name'])
            ->latest()
            ->paginate(15);

        return view('teacher.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        $classes = SchoolClass::orderBy('name')->get(['id', 'name']);
        $subjects = Subject::where('teacher_id', Auth::id())->orderBy('name')->get(['id', 'name']);
        return view('teacher.announcements.form', ['announcement' => new Announcement(), 'classes' => $classes, 'subjects' => $subjects]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
        ]);

        $data['teacher_id'] = Auth::id();
        $data['published_at'] = now();

        $announcement = Announcement::create($data);

        \App\Services\NotificationService::notifyAnnouncementCreated($announcement);

        return redirect()->route('guru.announcements.index')->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function destroy(Announcement $announcement)
    {
        abort_unless($announcement->teacher_id === Auth::id(), 403);
        $announcement->delete();
        return back()->with('success', 'Pengumuman dihapus.');
    }
}