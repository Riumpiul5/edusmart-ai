<?php

namespace Database\Seeders;

use App\Models\QuestionBank;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class QuestionBankSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            'MTK' => [
                ['type' => 'multiple_choice', 'q' => 'Hasil dari 3x - 5 = 16 adalah x = ?', 'opts' => ['7', '5', '3', '9'], 'correct' => 0],
                ['type' => 'true_false', 'q' => 'sin 30° = 1/2', 'correct_tf' => 1],
                ['type' => 'short_answer', 'q' => 'Hasil dari 2^5 = ?', 'answer' => '32'],
            ],
            'BIN' => [
                ['type' => 'multiple_choice', 'q' => 'Bagian awal teks eksposisi disebut...', 'opts' => ['Tesis', 'Argumentasi', 'Penegasan', 'Kesimpulan'], 'correct' => 0],
                ['type' => 'true_false', 'q' => 'Puisi termasuk karya sastra.', 'correct_tf' => 1],
                ['type' => 'short_answer', 'q' => 'Majas yang memberikan sifat manusia pada benda mati disebut majas...', 'answer' => 'personifikasi'],
            ],
            'PWEB' => [
                ['type' => 'multiple_choice', 'q' => 'Tag HTML untuk judul terbesar adalah...', 'opts' => ['<h1>', '<h6>', '<title>', '<head>'], 'correct' => 0],
                ['type' => 'true_false', 'q' => 'CSS digunakan untuk mengatur tampilan halaman web.', 'correct_tf' => 1],
                ['type' => 'short_answer', 'q' => 'Ekstensi file PHP adalah...', 'answer' => '.php'],
            ],
            'BD' => [
                ['type' => 'multiple_choice', 'q' => 'Normalisasi tingkat kedua disebut...', 'opts' => ['2NF', '1NF', '3NF', 'BCNF'], 'correct' => 0],
                ['type' => 'true_false', 'q' => 'Primary key boleh berisi nilai NULL.', 'correct_tf' => 0],
                ['type' => 'short_answer', 'q' => 'Perintah SQL untuk mengambil data adalah...', 'answer' => 'SELECT'],
            ],
            'BIG' => [
                ['type' => 'multiple_choice', 'q' => '"I ___ to school every day." Choose the correct form.', 'opts' => ['go', 'goes', 'going', 'gone'], 'correct' => 0],
                ['type' => 'true_false', 'q' => 'Simple past tense uses "will".', 'correct_tf' => 0],
                ['type' => 'short_answer', 'q' => 'Simple past of "eat" is...', 'answer' => 'ate'],
            ],
            'PD' => [
                ['type' => 'multiple_choice', 'q' => 'Tipe data untuk nilai benar/salah adalah...', 'opts' => ['Boolean', 'Integer', 'String', 'Float'], 'correct' => 0],
                ['type' => 'true_false', 'q' => 'Variabel dapat menyimpan nilai.', 'correct_tf' => 1],
                ['type' => 'short_answer', 'q' => 'Kata kunci untuk percabangan di PHP adalah...', 'answer' => 'if'],
            ],
        ];

        $subjects = Subject::all();
        $total = 0;

        foreach ($subjects as $subject) {
            $defs = $samples[$subject->code] ?? [];
            foreach ($defs as $def) {
                $options = null;
                $correctText = null;

                if ($def['type'] === 'multiple_choice') {
                    $options = [];
                    foreach ($def['opts'] as $i => $text) {
                        $options[] = ['text' => $text, 'is_correct' => ($i === $def['correct'])];
                    }
                } elseif ($def['type'] === 'true_false') {
                    $correct = !empty($def['correct_tf']);
                    $options = [
                        ['text' => 'Benar', 'is_correct' => $correct],
                        ['text' => 'Salah', 'is_correct' => ! $correct],
                    ];
                } else {
                    $correctText = $def['answer'] ?? null;
                }

                QuestionBank::updateOrCreate(
                    ['teacher_id' => $subject->teacher_id, 'question_text' => $def['q']],
                    [
                        'subject_id' => $subject->id,
                        'type' => $def['type'],
                        'options' => $options,
                        'correct_answer_text' => $correctText,
                        'weight' => 1,
                    ]
                );
                $total++;
            }
        }

        $this->command?->info("QuestionBankSeeder selesai: {$total} soal bank.");
    }
}