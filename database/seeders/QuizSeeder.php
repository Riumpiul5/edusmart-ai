<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        // Template soal per subject
        $quizTemplates = [
            'MTK' => [
                'quiz' => [
                    ['title' => 'Ulangan Harian: Aljabar Linear',  'material_title' => 'Pengenalan Aljabar Linear'],
                    ['title' => 'Latihan Trigonometri Dasar',      'material_title' => 'Trigonometri Dasar'],
                ],
                'questions' => [
                    ['type' => 'multiple_choice', 'q' => 'Nilai x dari 2x + 3 = 11 adalah...', 'opts' => ['4', '5', '3', '7'], 'correct' => 0],
                    ['type' => 'multiple_choice', 'q' => 'Hasil dari 5 × 6 - 10 = ?', 'opts' => ['20', '25', '15', '30'], 'correct' => 0],
                    ['type' => 'true_false', 'q' => 'sin 45° = √2/2', 'correct_tf' => 1],
                    ['type' => 'true_false', 'q' => 'Nilai tan 90° = 1', 'correct_tf' => 0],
                    ['type' => 'short_answer', 'q' => 'Hasil dari √16 = ?', 'answer' => '4'],
                ],
            ],
            'BIN' => [
                'quiz' => [
                    ['title' => 'Ulangan: Teks Eksposisi', 'material_title' => 'Teks Eksposisi'],
                    ['title' => 'Latihan Puisi', 'material_title' => 'Puisi dan Unsur Pembangunnya'],
                ],
                'questions' => [
                    ['type' => 'multiple_choice', 'q' => 'Struktur pertama teks eksposisi adalah...', 'opts' => ['Tesis', 'Argumentasi', 'Kesimpulan', 'Orientasi'], 'correct' => 0],
                    ['type' => 'multiple_choice', 'q' => 'Majas personifikasi adalah...', 'opts' => ['Memberi sifat manusia pada benda', 'Perbandingan langsung', 'Pengulangan kata', 'Pertentangan'], 'correct' => 0],
                    ['type' => 'true_false', 'q' => 'Puisi memiliki rima.', 'correct_tf' => 1],
                    ['type' => 'true_false', 'q' => 'Diksi berarti pilihan kata.', 'correct_tf' => 1],
                    ['type' => 'short_answer', 'q' => 'Persamaan bunyi akhir pada puisi disebut...', 'answer' => 'rima'],
                ],
            ],
            'PWEB' => [
                'quiz' => [
                    ['title' => 'Ulangan: HTML & CSS Dasar', 'material_title' => 'Pengenalan HTML dan CSS'],
                    ['title' => 'Latihan PHP & Formulir', 'material_title' => 'Dasar PHP dan Formulir'],
                ],
                'questions' => [
                    ['type' => 'multiple_choice', 'q' => 'Tag HTML untuk membuat paragraf adalah...', 'opts' => ['<p>', '<div>', '<br>', '<span>'], 'correct' => 0],
                    ['type' => 'multiple_choice', 'q' => 'Properti CSS untuk mengubah warna teks adalah...', 'opts' => ['color', 'background', 'font', 'text-style'], 'correct' => 0],
                    ['type' => 'true_false', 'q' => 'PHP berjalan di sisi server.', 'correct_tf' => 1],
                    ['type' => 'true_false', 'q' => 'HTML adalah bahasa pemrograman.', 'correct_tf' => 0],
                    ['type' => 'short_answer', 'q' => 'Fungsi PHP untuk mencegah XSS saat menampilkan data adalah...', 'answer' => 'htmlspecialchars'],
                ],
            ],
            'BD' => [
                'quiz' => [
                    ['title' => 'Ulangan: Normalisasi Database', 'material_title' => 'Normalisasi Basis Data'],
                    ['title' => 'Latihan Query SQL', 'material_title' => 'Query SQL Dasar'],
                ],
                'questions' => [
                    ['type' => 'multiple_choice', 'q' => 'Normalisasi yang menghilangkan ketergantungan parsial adalah...', 'opts' => ['2NF', '1NF', '3NF', 'BCNF'], 'correct' => 0],
                    ['type' => 'multiple_choice', 'q' => 'Perintah untuk mengubah data adalah...', 'opts' => ['UPDATE', 'INSERT', 'DELETE', 'SELECT'], 'correct' => 0],
                    ['type' => 'true_false', 'q' => 'Foreign key menghubungkan dua tabel.', 'correct_tf' => 1],
                    ['type' => 'true_false', 'q' => 'DELETE tanpa WHERE menghapus satu baris saja.', 'correct_tf' => 0],
                    ['type' => 'short_answer', 'q' => 'Perintah SQL untuk mengambil data adalah...', 'answer' => 'SELECT'],
                ],
            ],
            'BIG' => [
                'quiz' => [
                    ['title' => 'Quiz: English Tenses', 'material_title' => 'Tenses in English'],
                    ['title' => 'Quiz: Formal Letter', 'material_title' => 'Writing a Formal Letter'],
                ],
                'questions' => [
                    ['type' => 'multiple_choice', 'q' => '"She ___ a book yesterday." Choose the correct form.', 'opts' => ['read', 'reads', 'reading', 'readed'], 'correct' => 0],
                    ['type' => 'multiple_choice', 'q' => 'A formal letter ends with...', 'opts' => ['Yours sincerely', 'Bye', 'See you', 'Thanks'], 'correct' => 0],
                    ['type' => 'true_false', 'q' => 'Simple present tense describes habits.', 'correct_tf' => 1],
                    ['type' => 'true_false', 'q' => 'Formal letters use slang.', 'correct_tf' => 0],
                    ['type' => 'short_answer', 'q' => 'Past form of "go" is...', 'answer' => 'went'],
                ],
            ],
            'PD' => [
                'quiz' => [
                    ['title' => 'Quiz: Variabel & Tipe Data', 'material_title' => 'Variabel dan Tipe Data'],
                    ['title' => 'Quiz: Percabangan If-Else', 'material_title' => 'Percabangan If-Else'],
                ],
                'questions' => [
                    ['type' => 'multiple_choice', 'q' => 'Contoh tipe data string adalah...', 'opts' => ['"Halo"', '42', '3.14', 'true'], 'correct' => 0],
                    ['type' => 'multiple_choice', 'q' => 'Percabangan digunakan untuk...', 'opts' => ['Pengambilan keputusan', 'Perulangan', 'Fungsi', 'Komentar'], 'correct' => 0],
                    ['type' => 'true_false', 'q' => 'Variabel menyimpan nilai.', 'correct_tf' => 1],
                    ['type' => 'true_false', 'q' => 'Integer adalah tipe data desimal.', 'correct_tf' => 0],
                    ['type' => 'short_answer', 'q' => 'Kata kunci percabangan di PHP adalah...', 'answer' => 'if'],
                ],
            ],
        ];

        $totalQuizzes = 0;
        $totalQuestions = 0;

        foreach (Subject::with('materials')->get() as $subject) {
            $tpl = $quizTemplates[$subject->code] ?? null;
            if (!$tpl) continue;

            foreach ($tpl['quiz'] as $idx => $quizDef) {
                $material = $subject->materials->firstWhere('title', $quizDef['material_title']);

                $quiz = Quiz::updateOrCreate(
                    ['teacher_id' => $subject->teacher_id, 'title' => $quizDef['title']],
                    [
                        'subject_id' => $subject->id,
                        'material_id' => $material?->id,
                        'description' => 'Quiz untuk mata pelajaran ' . $subject->name,
                        'instructions' => 'Baca setiap soal dengan teliti. Waktu pengerjaan terbatas.',
                        'duration_minutes' => 30,
                        'start_at' => now()->subDays(2),
                        'end_at' => now()->addDays(14),
                        'kkm' => 75,
                        'max_attempts' => 1,
                        'shuffle_questions' => true,
                        'shuffle_options' => true,
                        'show_result_immediately' => true,
                        'status' => 'published',
                    ]
                );
                $totalQuizzes++;

                // Hapus soal lama (idempoten)
                $quiz->questions()->delete();

                // Tambahkan 5 soal
                $order = 1;
                foreach ($tpl['questions'] as $qDef) {
                    $question = Question::create([
                        'quiz_id' => $quiz->id,
                        'type' => $qDef['type'],
                        'question_text' => $qDef['q'],
                        'correct_answer_text' => $qDef['type'] === 'short_answer' ? ($qDef['answer'] ?? null) : null,
                        'weight' => 1,
                        'order_number' => $order++,
                    ]);

                    if ($qDef['type'] === 'multiple_choice') {
                        foreach ($qDef['opts'] as $i => $text) {
                            $question->options()->create([
                                'option_text' => $text,
                                'is_correct' => ($i === $qDef['correct']),
                                'order_number' => $i + 1,
                            ]);
                        }
                    } elseif ($qDef['type'] === 'true_false') {
                        $correct = !empty($qDef['correct_tf']);
                        $question->options()->createMany([
                            ['option_text' => 'Benar', 'is_correct' => $correct, 'order_number' => 1],
                            ['option_text' => 'Salah', 'is_correct' => ! $correct, 'order_number' => 2],
                        ]);
                    }

                    $totalQuestions++;
                }
            }
        }

        $this->command?->info("QuizSeeder selesai: {$totalQuizzes} quiz, {$totalQuestions} soal.");
    }
}