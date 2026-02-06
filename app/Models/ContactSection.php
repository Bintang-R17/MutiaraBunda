<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'address',
        'phone',
        'phone_alt',
        'email',
        'email_alt',
        'whatsapp',
        'operating_hours',
        'social_media',
        'is_active',
    ];

    protected $casts = [
        'social_media' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the active contact section.
     */
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }
}
