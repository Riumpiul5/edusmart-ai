<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('role', 'guru')->first();
        $subject = Subject::first();

        if (!$guru) return;

        Announcement::create([
            'teacher_id' => $guru->id,
            'class_id' => null,
            'subject_id' => $subject?->id,
            'title' => 'Persiapan Ujian Tengah Semester',
            'content' => "Halo siswa-siswi, jangan lupa untuk mempelajari kembali materi yang sudah diberikan. Ujian akan dilaksanakan minggu depan secara online melalui EduSmart AI.\n\nPastikan koneksi internet stabil dan kuota cukup.",
            'published_at' => now()->subDays(2),
        ]);

        Announcement::create([
            'teacher_id' => $guru->id,
            'class_id' => null,
            'subject_id' => null,
            'title' => 'Selamat Datang di EduSmart AI',
            'content' => "Selamat datang di platform pembelajaran baru kita! Gunakan fitur EduBot AI jika kalian kesulitan memahami materi.",
            'published_at' => now()->subDays(10),
        ]);
    }
}