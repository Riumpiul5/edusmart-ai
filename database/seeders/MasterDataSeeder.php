<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // ==============================
        // 1. Tahun ajaran aktif
        // ==============================
        $year = AcademicYear::updateOrCreate(
            ['name' => '2024/2025', 'semester' => 'Ganjil'],
            [
                'start_date' => '2024-07-15',
                'end_date' => '2024-12-31',
                'is_active' => true,
            ]
        );

        // ==============================
        // 2. Jurusan
        // ==============================
        $majors = [
            ['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak',
             'description' => 'Fokus pada pengembangan perangkat lunak dan aplikasi web.'],
            ['code' => 'TKJ', 'name' => 'Teknik Komputer dan Jaringan',
             'description' => 'Fokus pada infrastruktur jaringan komputer dan server.'],
            ['code' => 'MM',  'name' => 'Multimedia',
             'description' => 'Fokus pada desain grafis, animasi, dan media digital.'],
        ];

        foreach ($majors as $data) {
            Major::updateOrCreate(['code' => $data['code']], $data);
        }

        $rpl = Major::where('code', 'RPL')->first();
        $tkj = Major::where('code', 'TKJ')->first();
        $mm  = Major::where('code', 'MM')->first();

        // ==============================
        // 3. Kelas (3 kelas)
        // ==============================
        $gurus = User::where('role', 'guru')->orderBy('id')->get();
        if ($gurus->isEmpty()) {
            $this->command?->warn('MasterDataSeeder dilewati: belum ada guru. Jalankan UserSeeder terlebih dahulu.');
            return;
        }

        $classData = [
            ['name' => 'X RPL 1', 'level' => 'X', 'major' => $rpl, 'teacher' => $gurus[0]],
            ['name' => 'XI TKJ 1', 'level' => 'XI', 'major' => $tkj, 'teacher' => $gurus[1] ?? $gurus[0]],
            ['name' => 'XII MM 1', 'level' => 'XII', 'major' => $mm, 'teacher' => $gurus[2] ?? $gurus[0]],
        ];

        $classes = collect();
        foreach ($classData as $cd) {
            $classes->push(SchoolClass::updateOrCreate(
                ['name' => $cd['name'], 'academic_year_id' => $year->id],
                [
                    'level' => $cd['level'],
                    'major_id' => $cd['major']->id,
                    'homeroom_teacher_id' => $cd['teacher']->id,
                ]
            ));
        }

        // ==============================
        // 4. Distribusi 20 siswa ke 3 kelas
        // ==============================
        $siswa = User::where('role', 'siswa')->orderBy('id')->get();
        foreach ($siswa as $i => $s) {
            $class = $classes[$i % $classes->count()];
            $s->classes()->syncWithoutDetaching([
                $class->id => ['is_active' => true, 'joined_at' => $year->start_date],
            ]);
        }

        // ==============================
        // 5. Mata pelajaran (6 mapel, 3 guru)
        // ==============================
        $subjects = [
            ['code' => 'MTK',  'name' => 'Matematika',        'teacher' => $gurus[0],                'desc' => 'Matematika dasar dan lanjutan.'],
            ['code' => 'BIN',  'name' => 'Bahasa Indonesia',  'teacher' => $gurus[1] ?? $gurus[0],   'desc' => 'Keterampilan berbahasa Indonesia.'],
            ['code' => 'PWEB', 'name' => 'Pemrograman Web',   'teacher' => $gurus[0],                'desc' => 'Dasar-dasar pemrograman web dengan PHP & MySQL.'],
            ['code' => 'BD',   'name' => 'Basis Data',        'teacher' => $gurus[2] ?? $gurus[0],   'desc' => 'Perancangan dan pengelolaan basis data relasional.'],
            ['code' => 'BIG',  'name' => 'Bahasa Inggris',    'teacher' => $gurus[1] ?? $gurus[0],   'desc' => 'English for academic and professional purposes.'],
            ['code' => 'PD',   'name' => 'Pemrograman Dasar', 'teacher' => $gurus[0],                'desc' => 'Algoritma dan logika pemrograman.'],
        ];

        foreach ($subjects as $s) {
            $subject = Subject::updateOrCreate(
                ['code' => $s['code'], 'academic_year_id' => $year->id],
                [
                    'name' => $s['name'],
                    'description' => $s['desc'],
                    'teacher_id' => $s['teacher']->id,
                ]
            );

            // Attach semua kelas ke mapel ini
            $subject->classes()->syncWithoutDetaching($classes->pluck('id')->all());
        }

        $this->command?->info(sprintf(
            'MasterDataSeeder selesai: 1 tahun ajaran, %d jurusan, %d kelas, %d mapel.',
            count($majors), $classes->count(), count($subjects)
        ));
    }
}