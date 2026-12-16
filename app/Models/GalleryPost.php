<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryPost extends Model
{
    use HasFactory;

    public const CATEGORIES = ['Kegiatan', 'Spa', 'Yoga', 'Fasilitas'];

    protected $fillable = [
        'title',
        'category',
        'image',
        'taken_on',
        'is_active',
    ];

    protected $casts = [
        'taken_on' => 'date',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('taken_on')->orderByDesc('id');
    }
}
