<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->cascadeOnDelete();
            $table->foreignId('teacher_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->longText('content');
            $table->string('file_path')->nullable();
            $table->string('file_original_name')->nullable();
            $table->string('file_type', 20)->nullable();
            $table->unsignedInteger('file_size')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['subject_id', 'is_published']);

            if (DB::getDriverName() === 'mysql') {
                $table->fullText(['title', 'description'], 'materials_search_fulltext');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};