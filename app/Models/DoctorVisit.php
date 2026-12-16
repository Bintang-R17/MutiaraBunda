<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_name',
        'doctor_title',
        'photo',
        'visit_date',
        'start_time',
        'end_time',
        'services',
        'note',
        'is_active',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeBetweenDates(Builder $query, CarbonInterface $from, CarbonInterface $to): Builder
    {
        return $query->whereBetween('visit_date', [$from->toDateString(), $to->toDateString()]);
    }

    /**
     * Jam kunjungan dalam format "09.00 – 13.00".
     */
    public function getHoursLabelAttribute(): ?string
    {
        $start = $this->start_time ? substr($this->start_time, 0, 5) : null;
        $end = $this->end_time ? substr($this->end_time, 0, 5) : null;

        if (! $start) {
            return null;
        }

        $label = str_replace(':', '.', $start);

        return $end ? $label . ' – ' . str_replace(':', '.', $end) : $label;
    }
}
