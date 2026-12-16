<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'lead_text',
        'description',
        'vision',
        'mission',
        'image_path',
        'patients_count',
        'doctors_count',
        'experience_years',
        'service_24h',
        'professional_team',
        'modern_equipment',
        'clean_environment',
        'is_active',
    ];

    protected $casts = [
        'service_24h' => 'boolean',
        'professional_team' => 'boolean',
        'modern_equipment' => 'boolean',
        'clean_environment' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the active about section.
     */
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }
}
