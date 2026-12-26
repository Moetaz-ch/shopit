<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id', 'path', 'alt_ar', 'alt_fr', 'alt_en',
        'sort_order', 'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function url(): string
    {
        return asset('storage/' . $this->path);
    }

    public function alt(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->{"alt_{$locale}"} ?? $this->alt_fr ?? '';
    }
}
