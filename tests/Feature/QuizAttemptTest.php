<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizAttemptTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_attempts(): void
    {
        $attempt = QuizAttempt::factory()->create();
        $this->get(route('siswa.attempts.show', $attempt))->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_other_students_attempt(): void
    {
        $student1 = User::factory()->siswa()->create();
        $student2 = User::factory()->siswa()->create();
        $attempt = QuizAttempt::factory()->create(['student_id' => $student1->id]);

        $this->actingAs($student2)
            ->get(route('siswa.attempts.show', $attempt))
            ->assertForbidden();
    }

    public function test_cannot_submit_twice(): void
    {
        $student = User::factory()->siswa()->create();
        $quiz = Quiz::factory()->published()->create();
        $attempt = QuizAttempt::factory()->completed(80, true)->create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
        ]);

        $response = $this->actingAs($student)
            ->post(route('siswa.attempts.submit', $attempt), []);

        // Redirect ke result tanpa penilaian ulang
        $response->assertRedirect(route('siswa.attempts.result', $attempt));
        $this->assertEquals('graded', $attempt->fresh()->status);
    }

    public function test_auto_submit_when_expired_on_show(): void
    {
        $student = User::factory()->siswa()->create();
        $quiz = Quiz::factory()->published()->create();
        $attempt = QuizAttempt::factory()->create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'status' => 'in_progress',
            'expires_at' => now()->subMinute(),
            'started_at' => now()->subHour(),
        ]);

        $this->actingAs($student)
            ->get(route('siswa.attempts.show', $attempt))
            ->assertRedirect(route('siswa.attempts.result', $attempt));

        $this->assertEquals('expired', $attempt->fresh()->status);
    }
}