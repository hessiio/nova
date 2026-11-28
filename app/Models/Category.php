<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    protected $fillable = ['slug', 'name', 'emoji', 'icon_url', 'hue', 'position'];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Icon candidates for the storefront, best first: the remote `icon_url`,
     * then a file named after the slug in public/images/categories. The Vue
     * side tries them in order and falls back to the emoji.
     *
     * @return list<string>
     */
    protected function icons(): Attribute
    {
        return Attribute::get(fn(): array => array_values(array_filter([
            $this->icon_url,
            $this->localIcon(),
        ])));
    }

    /**
     * Public path of public/images/categories/{slug}.{ext}, when such a file 
     * exists.
     */
    public function localIcon(): ?string
    {
        foreach (['svg', 'webp', 'avif', 'png', 'jpg', 'jpeg'] as $extension) {
            if (is_file(public_path("images/categories/{$this->slug}.{$extension}"))) {
                return "/images/categories/{$this->slug}.{$extension}";
            }
        }
        return null;
    }
}
