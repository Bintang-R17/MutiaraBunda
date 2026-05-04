<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'photo',
        'speciality',
        'experience',
        'description',
        'schedule',
        'education',
        'is_active',
        'display_order'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function getScheduleEntriesAttribute(): array
    {
        $rawSchedule = $this->getRawOriginal('schedule');

        if (empty($rawSchedule)) {
            return [];
        }

        $decodedSchedule = json_decode($rawSchedule, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedSchedule)) {
            return array_values(array_filter($decodedSchedule, function ($entry) {
                return is_array($entry) && (!empty($entry['day']) || !empty($entry['start']) || !empty($entry['end']));
            }));
        }

        return [[
            'day' => $rawSchedule,
            'start' => null,
            'end' => null,
            'label' => $rawSchedule,
        ]];
    }

    public function getScheduleSummaryAttribute(): string
    {
        $entries = $this->schedule_entries;

        if (empty($entries)) {
            return '-';
        }

        $labels = [];

        foreach ($entries as $entry) {
            $day = trim((string) ($entry['day'] ?? ''));
            $start = trim((string) ($entry['start'] ?? ''));
            $end = trim((string) ($entry['end'] ?? ''));

            if ($day === '' && $start === '' && $end === '') {
                continue;
            }

            if ($start !== '' && $end !== '') {
                $labels[] = $day . ' ' . $start . ' - ' . $end;
            } else {
                $labels[] = $day !== '' ? $day : ($entry['label'] ?? '-');
            }
        }

        return $labels ? implode(', ', $labels) : '-';
    }

    /**
     * Scope to get active team members
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get active and ordered team members
     */
    public static function getActive()
    {
        return self::active()->orderBy('display_order')->orderBy('name')->get();
    }
}

