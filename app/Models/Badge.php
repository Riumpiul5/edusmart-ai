<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'rule',
    ];

    protected function casts(): array
    {
        return [
            'rule' => 'array',
        ];
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'student_badges', 'badge_id', 'student_id')
            ->withPivot('awarded_at')
            ->withTimestamps();
    }
}