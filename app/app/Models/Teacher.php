<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'max_weekly_hours',
        'is_active',
    ];

    protected $appends = [
        'full_name',
    ];

    protected function casts(): array
    {
        return [
            'max_weekly_hours' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(
            fn (): string => trim("{$this->first_name} {$this->last_name}")
        );
    }

    public function subjectAssignments(): HasMany
    {
        return $this->hasMany(PeriodSubjectAssignment::class);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'period_subject_assignments')
            ->withPivot(['period_id', 'grade', 'weekly_hours'])
            ->withTimestamps();
    }

    public function assignedHoursForPeriod(?int $periodId = null): int
    {
        $periodId ??= Period::query()->where('is_active', true)->value('id');

        if (! $periodId) {
            return 0;
        }

        return (int) $this->subjectAssignments()
            ->where('period_id', $periodId)
            ->sum('weekly_hours');
    }
}
