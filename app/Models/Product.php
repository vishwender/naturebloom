<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'sale_price',
        'stock_quantity',
        'manage_stock',
        'featured',
        'best_seller',
        'new_arrival',
        'status',
        'plant_type',
        'sunlight',
        'watering',
        'difficulty',
        'pet_friendly',
        'plant_height',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'manage_stock' => 'boolean',
        'featured' => 'boolean',
        'best_seller' => 'boolean',
        'new_arrival' => 'boolean',
        'status' => 'boolean',
        'pet_friendly' => 'boolean',
    ];

    /**
     * Active products whose own category is also active.
     *
     * @param  Builder<Product>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('status', true)
            ->whereHas('category', fn (Builder $category): Builder => $category->where('status', true));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
            ->where('is_primary', true);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function getCurrentPriceAttribute(): string
    {
        return $this->sale_price ?: $this->price;
    }

    public function getPriceOnRequestAttribute(): bool
    {
        return config('services.quote_only') || $this->enquiry_only;
    }

    public function getEnquiryOnlyAttribute(): bool
    {
        return (float) $this->current_price === 0.0 && $this->variants->isEmpty();
    }

    public function getInStockAttribute(): bool
    {
        if ($this->relationLoaded('variants')) {
            $active = $this->variants->where('status', true);
            if ($active->isNotEmpty()) {
                return $active->where('stock_quantity', '>', 0)->isNotEmpty();
            }

            return ! $this->manage_stock || $this->stock_quantity > 0;
        }
        if ($this->variants()->where('status', true)->exists()) {

            return $this
                ->variants()
                ->where('status', true)
                ->where(
                    'stock_quantity',
                    '>',
                    0
                )
                ->exists();
        }

        if (! $this->manage_stock) {
            return true;
        }

        return $this->stock_quantity > 0;
    }

    public function getDisplayImageAttribute(): ?ProductImage
    {
        return $this->primaryImage
            ?? $this->images->first();
    }
}
