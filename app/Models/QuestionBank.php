<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionBank extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'subject_id',
        'type',
        'question_text',
        'options',
        'correct_answer_text',
        'weight',
        'tags',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'weight' => 'integer',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'source_bank_id');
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

    public function scopeOwnedBy($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }
}