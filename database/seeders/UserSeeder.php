<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // =============================
        // 1 Admin
        // =============================
        User::updateOrCreate(
            ['email' => 'admin@edusmart.test'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // =============================
        // 3 Guru
        // =============================
        $gurus = [
            ['email' => 'guru1@edusmart.test', 'name' => 'Budi Santoso, S.Kom',   'nip' => '198501012010011001'],
            ['email' => 'guru2@edusmart.test', 'name' => 'Siti Aminah, S.Pd',     'nip' => '198702152012022002'],
            ['email' => 'guru3@edusmart.test', 'name' => 'Ahmad Hidayat, M.Pd',   'nip' => '199003202015031003'],
        ];

        foreach ($gurus as $g) {
            User::updateOrCreate(
                ['email' => $g['email']],
                [
                    'name' => $g['name'],
                    'password' => 'password',
                    'role' => 'guru',
                    'nip' => $g['nip'],
                    'is_active' => true,
                ]
            );
        }

        // =============================
        // 20 Siswa
        // =============================
        $names = [
            'Andi Pratama', 'Budi Wijaya', 'Citra Lestari', 'Dimas Saputra', 'Eka Putri',
            'Fajar Ramadhan', 'Gita Sari', 'Hendra Kurniawan', 'Indah Permata', 'Joko Susilo',
            'Kartika Dewi', 'Lukman Hakim', 'Maya Anggraini', 'Nanda Pratama', 'Oki Setiawan',
            'Putri Wulandari', 'Rizky Maulana', 'Sinta Rahayu', 'Taufik Hidayat', 'Umi Kalsum',
        ];

        foreach ($names as $i => $name) {
            $no = $i + 1;

            User::updateOrCreate(
                ['email' => "siswa{$no}@edusmart.test"],
                [
                    'name' => $name,
                    'password' => 'password',
                    'role' => 'siswa',
                    'nis' => sprintf('2024%04d', $no),
                    'is_active' => true,
                ]
            );
        }

        $this->command?->info('UserSeeder selesai: 1 admin, 3 guru, 20 siswa.');
    }
}