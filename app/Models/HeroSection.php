<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'highlighted_text',
        'description',
        'primary_button_text',
        'primary_button_link',
        'secondary_button_text',
        'secondary_button_link',
        'badge_1_text',
        'badge_2_text',
        'hero_image',
        'clinic_experience',
        'doctors_count',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'doctors_count' => 'integer',
    ];

    /**
     * Get active hero section
     */
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }
}
