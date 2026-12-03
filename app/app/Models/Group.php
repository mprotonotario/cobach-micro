<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade',
        'letter',
        'name',
        'period_type',
    ];

    protected function casts(): array
    {
        return [
            'grade' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $group): void {
            $group->letter = strtoupper(trim((string) $group->letter));
            $group->period_type = in_array((int) $group->grade, [1, 3, 5], true) ? 'A' : 'B';

            if (blank($group->name) || $group->isDirty(['grade', 'letter'])) {
                $group->name = $group->grade . $group->letter;
            }
        });
    }

    public function subjectAssignments(): HasMany
    {
        return $this->hasMany(PeriodSubjectAssignment::class, 'grade', 'grade');
    }

    public function scheduleSlots(): HasMany
    {
        return $this->hasMany(ScheduleSlot::class);
    }
}
