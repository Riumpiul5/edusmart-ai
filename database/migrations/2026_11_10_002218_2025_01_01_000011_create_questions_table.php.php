<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')
                ->constrained('quizzes')
                ->cascadeOnDelete();
            $table->foreignId('source_bank_id')
                ->nullable()
                ->constrained('question_banks')
                ->nullOnDelete();
            $table->enum('type', ['multiple_choice', 'true_false', 'short_answer']);
            $table->text('question_text');
            $table->string('correct_answer_text', 255)->nullable();
            $table->unsignedTinyInteger('weight')->default(1);
            $table->unsignedSmallInteger('order_number')->default(0);
            $table->timestamps();

            $table->index(['quiz_id', 'order_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};