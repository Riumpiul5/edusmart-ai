<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'source_bank_id',
        'type',
        'question_text',
        'correct_answer_text',
        'weight',
        'order_number',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'integer',
            'order_number' => 'integer',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function sourceBank(): BelongsTo
    {
        return $this->belongsTo(QuestionBank::class, 'source_bank_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class)->orderBy('order_number');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function addOptions(array $options, ?int $correctIndex = null): void
    {
        foreach ($options as $i => $text) {
            $this->options()->create([
                'option_text' => $text,
                'is_correct' => $i === $correctIndex,
                'order_number' => $i + 1,
            ]);
        }
    }

    public function isMultipleChoice(): bool
    {
        return $this->type === 'multiple_choice';
    }

    public function isTrueFalse(): bool
    {
        return $this->type === 'true_false';
    }

    public function isShortAnswer(): bool
    {
        return $this->type === 'short_answer';
    }

    public function correctOption(): ?Option
    {
        return $this->options->firstWhere('is_correct', true);
    }

    public function correctAnswerLabel(): string
    {
        if ($this->isShortAnswer()) {
            return (string) ($this->correct_answer_text ?? '—');
        }

        return $this->correctOption()?->option_text ?? '—';
    }
}