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

