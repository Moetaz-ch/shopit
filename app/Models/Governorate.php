<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Governorate extends Model
{
    protected $fillable = [
        'name_ar', 'name_fr', 'name_en', 'code',
        'delivery_fee', 'estimated_days', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:3',
            'is_active' => 'boolean',
        ];
    }

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function name(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_fr;
    }
}
