<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodSubjectAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'grade',
        'subject_id',
        'teacher_id',
        'weekly_hours',
    ];

    protected function casts(): array
    {
        return [
            'grade' => 'integer',
            'weekly_hours' => 'integer',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function scheduleSlots(): HasMany
    {
        return $this->hasMany(ScheduleSlot::class);
    }

    /**
     * Grupos activos del periodo que corresponden al grado de esta asignación.
     *
     * @return Collection<int, Group>
     */
    public function activeGroups(): Collection
    {
        $period = $this->period;
        if ($period === null) {
            return new Collection();
        }

        return Group::query()
            ->where('period_type', $period->type)
            ->where('grade', $this->grade)
            ->orderBy('letter')
            ->get();
    }

    /**
     * Reparte las horas semanales totales entre los grupos del grado.
     * Ejemplo: 8 hrs entre 2A y 2B => [2A => 4, 2B => 4]; 7 hrs => [2A => 4, 2B => 3].
     *
     * @param  Collection<int, Group>|null  $groups
     * @return array<int, int> Mapa [group_id => horas]
     */
    public function hoursPerGroup(?Collection $groups = null): array
    {
        $targetGroups = ($groups ?? $this->activeGroups())->values();

        return self::distributeHoursAcrossGroups((int) $this->weekly_hours, $targetGroups);
    }

    /**
     * @param  Collection<int, Group>  $groups
     * @return array<int, int>
     */
    public static function distributeHoursAcrossGroups(int $totalHours, Collection $groups): array
    {
        $count = $groups->count();
        if ($count === 0 || $totalHours <= 0) {
            return [];
        }

        $base = intdiv($totalHours, $count);
        $remainder = $totalHours % $count;
        $result = [];

        foreach ($groups->values() as $idx => $group) {
            $result[$group->id] = $base + ($idx < $remainder ? 1 : 0);
        }

        return $result;
    }

    public function totalRequiredHours(): int
    {
        return (int) $this->weekly_hours;
    }
}
