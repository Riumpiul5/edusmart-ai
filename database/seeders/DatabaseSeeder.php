<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            BadgeSeeder::class, 
            UserSeeder::class,
            MasterDataSeeder::class,
            MaterialSeeder::class,
            QuestionBankSeeder::class,
            QuizSeeder::class,
            AttemptSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}