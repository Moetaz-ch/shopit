<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    protected $fillable = [
        'governorate_id', 'name_ar', 'name_fr', 'name_en',
        'delivery_fee', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:3',
            'is_active' => 'boolean',
        ];
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function name(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_fr;
    }
}
