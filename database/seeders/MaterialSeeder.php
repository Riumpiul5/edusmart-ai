<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $subjectMaterials = [
            'MTK' => [
                [
                    'title' => 'Pengenalan Aljabar Linear',
                    'description' => 'Dasar-dasar persamaan linear dan operasinya.',
                    'content' => "Aljabar linear adalah cabang matematika yang mempelajari sistem persamaan linear, matriks, dan ruang vektor.\n\nContoh persamaan linear sederhana:\n2x + 3 = 11\nUntuk menyelesaikannya, kurangi kedua ruas dengan 3:\n2x = 8\nBagi kedua ruas dengan 2:\nx = 4\n\nLatihan: Selesaikan 3x - 5 = 16. Jawaban: x = 7.",
                ],
                [
                    'title' => 'Trigonometri Dasar',
                    'description' => 'Sinus, kosinus, dan tangen.',
                    'content' => "Trigonometri mempelajari hubungan antara sudut dan sisi pada segitiga.\n\nRumus dasar:\nsin θ = sisi depan / sisi miring\ncos θ = sisi samping / sisi miring\ntan θ = sisi depan / sisi samping\n\nSudut istimewa:\nsin 30° = 1/2\ncos 60° = 1/2\ntan 45° = 1",
                ],
            ],
            'BIN' => [
                [
                    'title' => 'Teks Eksposisi',
                    'description' => 'Struktur dan kaidah teks eksposisi.',
                    'content' => "Teks eksposisi adalah teks yang memaparkan informasi untuk menambah pengetahuan pembaca.\n\nStruktur teks eksposisi:\n1. Tesis (pernyataan pendapat)\n2. Argumentasi (alasan pendukung)\n3. Penegasan ulang (kesimpulan)\n\nContoh kalimat tesis: \"Pendidikan karakter harus dimulai sejak dini.\"",
                ],
                [
                    'title' => 'Puisi dan Unsur Pembangunnya',
                    'description' => 'Unsur intrinsik dan ekstrinsik puisi.',
                    'content' => "Puisi adalah karya sastra yang padat makna.\n\nUnsur intrinsik puisi:\n1. Tema\n2. Rima (persamaan bunyi)\n3. Irama\n4. Diksi (pilihan kata)\n5. Majas (gaya bahasa)\n\nContoh majas personifikasi: \"Angin berbisik lembut di telingaku.\"",
                ],
            ],
            'PWEB' => [
                [
                    'title' => 'Pengenalan HTML dan CSS',
                    'description' => 'Struktur dasar halaman web.',
                    'content' => "HTML (HyperText Markup Language) adalah bahasa markup untuk membuat struktur halaman web.\n\nContoh struktur HTML:\n<!DOCTYPE html>\n<html>\n  <head><title>Halo</title></head>\n  <body><h1>Selamat datang!</h1></body>\n</html>\n\nCSS (Cascading Style Sheets) digunakan untuk mengatur tampilan. Contoh: h1 { color: blue; }",
                ],
                [
                    'title' => 'Dasar PHP dan Formulir',
                    'description' => 'Menangani input user dengan PHP.',
                    'content' => "PHP adalah bahasa server-side yang populer untuk pengembangan web.\n\nContoh menangani formulir:\n<?php\nif (\$_SERVER['REQUEST_METHOD'] === 'POST') {\n    \$nama = trim(\$_POST['nama'] ?? '');\n    echo 'Halo, ' . htmlspecialchars(\$nama);\n}\n?>\n\nSelalu gunakan htmlspecialchars untuk mencegah XSS.",
                ],
            ],
            'BD' => [
                [
                    'title' => 'Normalisasi Basis Data',
                    'description' => '1NF, 2NF, dan 3NF.',
                    'content' => "Normalisasi adalah proses mengorganisasi data untuk mengurangi redundansi.\n\n1NF (First Normal Form): setiap kolom berisi nilai atomik.\n2NF: sudah 1NF dan tidak ada ketergantungan parsial.\n3NF: sudah 2NF dan tidak ada ketergantungan transitif.\n\nContoh tabel tidak 3NF dipecah menjadi beberapa tabel yang saling berelasi.",
                ],
                [
                    'title' => 'Query SQL Dasar',
                    'description' => 'SELECT, INSERT, UPDATE, DELETE.',
                    'content' => "SQL (Structured Query Language) digunakan untuk mengelola data di database relasional.\n\nContoh query:\nSELECT nama, email FROM users WHERE role = 'siswa';\nINSERT INTO users (nama, email) VALUES ('Andi', 'andi@mail.com');\nUPDATE users SET nama = 'Budi' WHERE id = 1;\nDELETE FROM users WHERE id = 1;\n\nSelalu gunakan WHERE pada UPDATE dan DELETE untuk menghindari dampak ke semua baris.",
                ],
            ],
            'BIG' => [
                [
                    'title' => 'Tenses in English',
                    'description' => 'Simple present, past, future.',
                    'content' => "English has several verb tenses to express time.\n\nSimple Present: I eat rice every day.\nSimple Past: I ate rice yesterday.\nSimple Future: I will eat rice tomorrow.\n\nUse the correct tense to match the time context.",
                ],
                [
                    'title' => 'Writing a Formal Letter',
                    'description' => 'Struktur surat formal bahasa Inggris.',
                    'content' => "A formal letter has a clear structure:\n\n1. Sender's address\n2. Date\n3. Recipient's address\n4. Salutation (Dear Mr./Ms. X)\n5. Body paragraphs\n6. Closing (Yours sincerely)\n7. Signature\n\nKeep the language professional and concise.",
                ],
            ],
            'PD' => [
                [
                    'title' => 'Variabel dan Tipe Data',
                    'description' => 'Dasar-dasar pemrograman.',
                    'content' => "Variabel adalah wadah untuk menyimpan nilai.\n\nTipe data umum:\n- Integer (bilangan bulat): 42\n- Float (desimal): 3.14\n- String (teks): \"Halo\"\n- Boolean: true / false\n\nContoh dalam pseudocode:\n angka = 10\n nama = \"Andi\"\n aktif = true",
                ],
                [
                    'title' => 'Percabangan If-Else',
                    'description' => 'Logika pengambilan keputusan.',
                    'content' => "Percabangan mengarahkan alur program berdasarkan kondisi.\n\nContoh pseudocode:\njika nilai >= 75 maka\n    cetak \"Lulus\"\nselain itu\n    cetak \"Belum Lulus\"\n\nBisa dikombinasikan dengan else-if untuk banyak kondisi.",
                ],
            ],
        ];

        $subjects = Subject::all();
        $created = 0;

        foreach ($subjects as $subject) {
            $defs = $subjectMaterials[$subject->code] ?? [];
            foreach ($defs as $i => $def) {
                Material::updateOrCreate(
                    ['subject_id' => $subject->id, 'title' => $def['title']],
                    [
                        'teacher_id' => $subject->teacher_id,
                        'description' => $def['description'],
                        'content' => $def['content'],
                        'is_published' => true,
                        'published_at' => now()->subDays(rand(1, 30)),
                    ]
                );
                $created++;
            }
        }

        $this->command?->info("MaterialSeeder selesai: {$created} materi.");
    }
}