<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'color_hex',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $subject): void {
            $subject->code = strtoupper(trim((string) $subject->code));
            if (blank($subject->color_hex)) {
                $subject->color_hex = '#FDE9D9';
            }
        });
    }

    public function periodAssignments(): HasMany
    {
        return $this->hasMany(PeriodSubjectAssignment::class);
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'period_subject_assignments')
            ->withPivot(['period_id', 'grade', 'weekly_hours'])
            ->withTimestamps();
    }
}
