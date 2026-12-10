<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            ['name' => 'Nilai Sempurna', 'description' => 'Mendapatkan nilai 100 pada sebuah quiz.', 'icon' => 'bi-star-fill'],
            ['name' => 'Rajin Belajar', 'description' => 'Menyelesaikan minimal 5 materi.', 'icon' => 'bi-book-half'],
            ['name' => 'Juara 1', 'description' => 'Menduduki peringkat 1 di leaderboard.', 'icon' => 'bi-trophy-fill'],
        ];

        foreach ($badges as $b) {
            Badge::updateOrCreate(['name' => $b['name']], $b);
        }
    }
}