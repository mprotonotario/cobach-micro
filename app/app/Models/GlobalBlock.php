<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GlobalBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'name',
        'day_of_week',
        'start_time',
        'end_time',
        'color_hex',
    ];

    protected $appends = [
        'time_block',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
        ];
    }

    protected function timeBlock(): Attribute
    {
        return Attribute::get(function (): string {
            $start = Carbon::parse($this->start_time)->format('H:i');
            $end = Carbon::parse($this->end_time)->format('H:i');

            return "{$start}-{$end}";
        });
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function scheduleSlots(): HasMany
    {
        return $this->hasMany(ScheduleSlot::class);
    }
}
