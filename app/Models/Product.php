<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    public const SORT_FEATURED = 'featured';

    public const SORTS = ['featured', 'new', 'price-asc', 'price-desc', 'rating'];

    protected $fillable = [
        'category_id',
        'slug',
        'name',
        'description',
        'features',
        'emoji',
        'image_url',
        'hue',
        'price_cents',
        'compare_at_cents',
        'rating',
        'reviews_count',
        'stock',
        'is_featured',
        'released_at'
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'rating' => 'float',
            'is_featured' => 'boolean',
            'released_at' => 'datetime'
        ];
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function discountPercent(): Attribute
    {
        return Attribute::get(fn(): int => $this->compare_at_cents ? (int) round((1 - $this->price_cents / $this->compare_at_cents) * 100) : 0);
    }

    protected function inStock(): Attribute
    {
        return Attribute::get(fn(): bool => $this->stock > 0);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeInCategory(Builder $query, ?string $slug): Builder
    {
        return $slug ? $query->whereHas('category', fn(Builder $c) => $c->where('slug', $slug)) : $query;
    }

    /** Case-insensitive search over name, description and category (PostgreSQL ILIKE). */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%' . addcslashes($term, '\\%_') . '%';

        return $query->where(fn(Builder $q) => $q->where('name', 'ILIKE', $like)->orWhere('description', 'ILIKE', $like)->orWhereHas('category', fn(Builder $c) => $c->where('name', 'ILIKE', $like)));
    }

    public function scopeMaxPrice(Builder $query, ?int $cents): Builder
    {
        return $cents ? $query->where('price_cents', '<=', $cents) : $query;
    }

    public function scopeMinRating(Builder $query, ?float $rating): Builder
    {
        return $rating ? $query->where('rating', '>=', $rating) : $query;
    }

    public function scopeSortedBy(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'price-asc' => $query->orderBy('price_cents')->orderBy('id'),
            'price-desc' => $query->orderByDesc('price_cents')->orderBy('id'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('reviews_count')->orderBy('id'),
            'new' => $query->orderByDesc('released_at')->orderBy('id'),
            default => $query->orderByDesc('is_featured')->orderBy('id')
        };
    }

    /**
     * Image candidates for the storefront, best first: the remote `image_url`,
     * then a file named after the slug in public/images/products. The Vue side
     * tries them in order and falls back to the emoji.
     *
     * @return list<string>
     */
    protected function images(): Attribute
    {
        return Attribute::get(fn(): array => array_values(array_filter([
            $this->image_url,
            $this->localImage(),
        ])));
    }

    /** Public path of public/images/products/{slug}.{ext}, when such a file exists. */
    public function localImage(): ?string
    {
        foreach (['webp', 'avif', 'jpg', 'jpeg', 'png'] as $extension) {
            if (is_file(public_path("images/products/{$this->slug}.{$extension}"))) {
                return "/images/products/{$this->slug}.{$extension}";
            }
        }

        return null;
    }
}
