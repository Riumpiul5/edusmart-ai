<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'app_name' => 'EduSmart AI',
            'school_name' => 'SMK Negeri 1 EduSmart',
            'default_kkm' => '75',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group_name' => 'general']
            );
        }

        $this->command?->info('SettingSeeder selesai.');
    }
}