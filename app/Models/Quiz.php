<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'material_id',
        'teacher_id',
        'title',
        'description',
        'instructions',
        'duration_minutes',
        'start_at',
        'end_at',
        'kkm',
        'max_attempts',
        'shuffle_questions',
        'shuffle_options',
        'show_result_immediately',
        'show_answers_after',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'show_answers_after' => 'datetime',
            'duration_minutes' => 'integer',
            'kkm' => 'integer',
            'max_attempts' => 'integer',
            'shuffle_questions' => 'boolean',
            'shuffle_options' => 'boolean',
            'show_result_immediately' => 'boolean',
        ];
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order_number');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'published'
            && now()->between($this->start_at, $this->end_at);
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function getTotalWeightAttribute(): int
    {
        return (int) $this->questions()->sum('weight');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    public function hasAttempts(): bool
    {
        return $this->attempts()->exists();
    }

    public function canModifyQuestions(): bool
    {
        return ! $this->hasAttempts();
    }

    public function canBePublished(): bool
    {
        return $this->questions()->exists() && $this->end_at->isFuture();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'published')
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now());
    }

    public function scopeOwnedBy($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }
        public function scopeAvailableFor($query, User $student)
    {
        $classIds = $student->activeClasses()->pluck('classes.id');
        $subjectIds = \App\Models\Subject::whereHas('classes', fn ($q) => $q->whereIn('classes.id', $classIds))
            ->pluck('id');

        return $query->whereIn('subject_id', $subjectIds)
            ->where('status', 'published')
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now());
    }
}