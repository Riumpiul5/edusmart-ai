<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Quiz;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    /**
     * Kirim notifikasi ke semua siswa di kelas yang berhak mengikuti quiz.
     */
    public static function notifyQuizPublished(Quiz $quiz): void
    {
        $subject = $quiz->subject;
        $classes = $subject->classes; // Relasi class_subject

        $studentIds = DB::table('class_student')
            ->whereIn('class_id', $classes->pluck('id'))
            ->where('is_active', true)
            ->pluck('student_id')
            ->unique();

        foreach ($studentIds as $studentId) {
            Notification::create([
                'user_id' => $studentId,
                'type' => 'quiz_published',
                'title' => 'Quiz Baru Tersedia',
                'message' => "Guru telah merilis quiz baru: {$quiz->title}. Yuk kerjakan sekarang!",
                'data' => ['url' => route('siswa.quizzes.show', $quiz->id)],
            ]);
        }
    }

    public static function notifyAnnouncementCreated(\App\Models\Announcement $announcement): void
    {
        $studentIds = collect();

        if ($announcement->class_id) {
            // Jika pengumuman ditujukan untuk kelas tertentu
            $studentIds = DB::table('class_student')
                ->where('class_id', $announcement->class_id)
                ->where('is_active', true)
                ->pluck('student_id');
        } 
        elseif ($announcement->subject_id) {
            // Jika pengumuman ditujukan untuk mata pelajaran tertentu
            $subject = $announcement->subject;
            $classIds = $subject->classes->pluck('id');
            
            $studentIds = DB::table('class_student')
                ->whereIn('class_id', $classIds)
                ->where('is_active', true)
                ->pluck('student_id');
        } 
        else {
            // Jika pengumuman global (untuk semua siswa)
            $studentIds = \App\Models\User::where('role', 'siswa')->pluck('id');
        }

        // Hilangkan duplikat dan buat notifikasi
        $studentIds = $studentIds->unique();

        foreach ($studentIds as $studentId) {
            \App\Models\Notification::create([
                'user_id' => $studentId,
                'type' => 'announcement',
                'title' => 'Pengumuman Baru',
                'message' => \Illuminate\Support\Str::limit($announcement->title, 50),
                'data' => ['url' => route('siswa.announcements.index')],
            ]);
        }

    }
}