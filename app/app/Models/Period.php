<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Period extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (self $period): void {
            if ($period->is_active) {
                static::query()
                    ->whereKeyNot($period->getKey())
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }
        });
    }

    /**
     * Grados permitidos según el tipo de periodo ('A' -> 1, 3, 5; 'B' -> 2, 4, 6).
     *
     * @return array<int, int>
     */
    public function allowedGrades(): array
    {
        return self::gradesForType($this->type);
    }

    /**
     * @return array<int, int>
     */
    public static function gradesForType(?string $type): array
    {
        return match ($type) {
            'A' => [1, 3, 5],
            'B' => [2, 4, 6],
            default => [],
        };
    }

    /**
     * @return Collection<int, Group>
     */
    public function activeGroups(): Collection
    {
        return $this->groups()
            ->orderBy('grade')
            ->orderBy('letter')
            ->get();
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class, 'period_type', 'type')
            ->orderBy('grade')
            ->orderBy('letter');
    }

    public function subjectAssignments(): HasMany
    {
        return $this->hasMany(PeriodSubjectAssignment::class);
    }

    public function globalBlocks(): HasMany
    {
        return $this->hasMany(GlobalBlock::class);
    }

    public function scheduleSlots(): HasMany
    {
        return $this->hasMany(ScheduleSlot::class);
    }
}
