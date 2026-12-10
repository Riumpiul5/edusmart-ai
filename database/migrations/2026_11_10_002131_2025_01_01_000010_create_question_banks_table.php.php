<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('subject_id')
                ->nullable()
                ->constrained('subjects')
                ->nullOnDelete();
            $table->enum('type', ['multiple_choice', 'true_false', 'short_answer']);
            $table->text('question_text');
            $table->json('options')->nullable();
            $table->string('correct_answer_text', 255)->nullable();
            $table->unsignedTinyInteger('weight')->default(1);
            $table->string('tags', 255)->nullable();
            $table->timestamps();

            $table->index(['teacher_id', 'subject_id']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_banks');
    }
};