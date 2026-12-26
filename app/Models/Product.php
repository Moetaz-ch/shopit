<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name_ar', 'name_fr', 'name_en', 'slug',
        'description_ar', 'description_fr', 'description_en',
        'short_description_ar', 'short_description_fr', 'short_description_en',
        'category_id', 'sku', 'price', 'compare_price',
        'stock', 'track_stock', 'is_active', 'is_featured',
        'sort_order', 'attributes', 'brand_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:3',
            'compare_price' => 'decimal:3',
            'track_stock' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'attributes' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $base = Str::slug($product->name_fr ?: $product->name_en ?: $product->name_ar);
                $product->slug = $base . '-' . Str::random(4);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Everything a product card needs, without N+1 queries. */
    public function scopeForCards($query)
    {
        return $query->with(['images', 'brand', 'category'])
            ->withAvg(['reviews as rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as rating_count' => fn ($q) => $q->where('is_approved', true)]);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function primaryImage(): ?ProductImage
    {
        return $this->images->firstWhere('is_primary', true) ?? $this->images->first();
    }

    public function name(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_fr;
    }

    public function shortDescription(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->{"short_description_{$locale}"} ?? $this->short_description_fr;
    }

    public function description(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_fr;
    }

    public function isInStock(): bool
    {
        if (!$this->track_stock) {
            return true;
        }
        return $this->stock > 0;
    }

    public function hasDiscount(): bool
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    public function discountPercent(): ?int
    {
        if (!$this->hasDiscount()) {
            return null;
        }
        return (int) round((($this->compare_price - $this->price) / $this->compare_price) * 100);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
