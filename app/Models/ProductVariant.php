<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'name_ar', 'name_fr', 'name_en',
        'sku', 'price', 'stock', 'options', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:3',
            'options' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function name(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_fr;
    }

    public function effectivePrice(): float
    {
        return (float) ($this->price ?? $this->product->price);
    }
}
