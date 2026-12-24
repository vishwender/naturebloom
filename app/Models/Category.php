<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'featured',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'status' => 'boolean',
    ];

    /** @return list<Category> */
    public function ancestors(): array
    {
        return array_values(array_filter([$this->parent?->parent, $this->parent]));
    }

    public function pathLabel(): string
    {
        return implode(' › ', [...array_column($this->ancestors(), 'name'), $this->name]);
    }

    /**
     * @param  Collection<int, Category>  $categories
     * @return Collection<int, string>
     */
    public static function adminOptions(Collection $categories): Collection
    {
        $labels = $categories->mapWithKeys(fn (Category $category): array => [$category->id => $category->pathLabel()]);
        $counts = $labels->countBy();

        return $categories->sortBy(fn (Category $category): string => str_replace(' › ', "\0", $labels[$category->id]))
            ->mapWithKeys(function (Category $category) use ($labels, $counts): array {
                $label = $labels[$category->id];

                return [$category->id => $counts[$label] > 1 ? "{$label} ({$category->slug})" : $label];
            });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
