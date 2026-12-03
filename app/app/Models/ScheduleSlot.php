<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleSlot extends Model
{
    use HasFactory;

    public const DAYS = [
        1 => 'LUNES',
        2 => 'MARTES',
        3 => 'MIÉRCOLES',
        4 => 'JUEVES',
        5 => 'VIERNES',
    ];

    public const TIME_BLOCKS = [
        '08:00-09:00',
        '09:00-10:00',
        '10:00-11:00',
        '11:00-12:00',
        '12:00-13:00',
        '13:00-14:00',
        '14:00-15:00',
        '15:00-16:00',
    ];

    protected $fillable = [
        'period_id',
        'group_id',
        'day_of_week',
        'time_block',
        'period_subject_assignment_id',
        'global_block_id',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
        ];
    }

    /**
     * @return array{0: string, 1: string}
     */
    public static function timeBlockToStartEnd(string $timeBlock): array
    {
        [$start, $end] = explode('-', $timeBlock);

        return ["{$start}:00", "{$end}:00"];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(PeriodSubjectAssignment::class, 'period_subject_assignment_id');
    }

    public function globalBlock(): BelongsTo
    {
        return $this->belongsTo(GlobalBlock::class);
    }
}
