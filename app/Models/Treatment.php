<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'spa_mom' => 'Spa untuk Bunda',
        'spa_baby' => 'Spa untuk si Kecil',
        'yoga' => 'Kelas yoga ibu hamil',
        'usg' => 'USG',
    ];

    protected $fillable = [
        'category',
        'name',
        'audience',
        'duration_minutes',
        'price',
        'schedule',
        'description',
        'image',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'price' => 'integer',
        'display_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order')->orderBy('id');
    }

    public function getPriceLabelAttribute(): ?string
    {
        return $this->price === null ? null : 'Rp' . number_format($this->price, 0, ',', '.');
    }
}
