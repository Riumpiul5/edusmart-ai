<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji: Admin berhasil login dan masuk ke dashboard admin.
     */
    public function test_admin_can_login_and_see_dashboard()
    {
        $admin = User::factory()->admin()->create();
        
        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Uji: Siswa TIDAK BISA mengakses halaman Admin (Lintas Role).
     */
    public function test_student_cannot_access_admin_dashboard()
    {
        $student = User::factory()->siswa()->create();
        
        $response = $this->actingAs($student)->get('/admin/dashboard');
        
        // Harus mengembalikan error 403 (Forbidden)
        $response->assertStatus(403);
    }

    /**
     * Uji: Guru bisa membuat Quiz baru.
     */
    public function test_teacher_can_create_quiz()
    {
        $teacher = User::factory()->guru()->create();
        $subject = \App\Models\Subject::factory()->create(['teacher_id' => $teacher->id]);
        $year = \App\Models\AcademicYear::factory()->create();

        $response = $this->actingAs($teacher)->post('/guru/quizzes', [
            'subject_id' => $subject->id,
            'title' => 'Quiz Ujian Testing',
            'duration_minutes' => 30,
            'start_at' => now()->format('Y-m-d\TH:i'),
            'end_at' => now()->addDays(1)->format('Y-m-d\TH:i'),
            'kkm' => 75,
            'max_attempts' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('quizzes', [
            'title' => 'Quiz Ujian Testing',
            'teacher_id' => $teacher->id,
            'status' => 'draft',
        ]);
    }

    /**
     * Uji: Sistem menghitung nilai dengan benar saat siswa submit quiz.
     */
    public function test_quiz_grading_system_calculates_score_correctly()
    {
        $teacher = User::factory()->guru()->create();
        $student = User::factory()->siswa()->create();
        $quiz = Quiz::factory()->published()->create(['teacher_id' => $teacher->id, 'kkm' => 75]);
        
        // Buat 1 soal PG dengan bobot 100
        $question = \App\Models\Question::factory()->create([
            'quiz_id' => $quiz->id,
            'type' => 'multiple_choice',
            'weight' => 100,
        ]);
        
        $optionCorrect = \App\Models\Option::factory()->create([
            'question_id' => $question->id,
            'is_correct' => true,
        ]);
        
        $optionWrong = \App\Models\Option::factory()->create([
            'question_id' => $question->id,
            'is_correct' => false,
        ]);

        // Buat Attempt
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'attempt_number' => 1,
            'started_at' => now(),
            'expires_at' => now()->addMinutes(30),
            'status' => 'in_progress',
            'total_questions' => 1,
        ]);

        // Simulasi siswa memilih jawaban yang BENAR
        $attempt->answers()->create([
            'question_id' => $question->id,
            'selected_option_id' => $optionCorrect->id,
        ]);

        // Jalankan Grading
        $gradingService = new \App\Services\QuizGradingService();
        $gradedAttempt = $gradingService->grade($attempt);

        // Harusnya nilai 100 dan Lulus
        $this->assertEquals(100, $gradedAttempt->score);
        $this->assertEquals(true, $gradedAttempt->is_passed);
        $this->assertEquals('graded', $gradedAttempt->status);
    }
}