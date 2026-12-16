<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_subtitle',
        'logo_path',
        'favicon_path',
        'building_photo',
        'phone',
        'phone_alt',
        'email',
        'email_alt',
        'whatsapp',
        'address',
        'google_maps_url',
        'google_maps_embed',
        'social_media',
        'footer_text',
        'meta_description',
        'meta_keywords',
        'is_active',
    ];

    protected $casts = [
        'social_media' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get active site settings
     */
    public static function getActive()
    {
        return cache()->remember('site_settings', 3600, function () {
            return self::where('is_active', true)->first();
        });
    }

    /**
     * Clear cache when updating
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function () {
            cache()->forget('site_settings');
        });

        static::deleted(function () {
            cache()->forget('site_settings');
        });
    }
}
