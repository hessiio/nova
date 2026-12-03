<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** 
 * @mixin Product
 */
class ProductResource extends JsonResource
{
  /**
   * The shape of a product as seen by the Vue pages
   * 
   * @return array<string, mixed>
   */
  public function toArray(Request $request)
  {
    return [
      'id' => $this->id,
      'slug' => $this->slug,
      'name' => $this->name,
      'description' => $this->description,
      'features' => $this->features,
      'emoji' => $this->emoji,
      'images' => $this->images,
      'hue' => $this->hue,
      'price_cents' => $this->price_cents,
      'compare_at_cents' => $this->compare_at_cents,
      'rating' => $this->rating,
      'reviews_count' => $this->reviews_count,
      'stock' => $this->stock,
      'in_stock' => $this->in_stock,
      'discount_percent' => $this->discount_percent,
      'category' => $this->whenLoaded('category', fn(): array => [
        'slug' => $this->category->slug,
        'name' => $this->category->name
      ])
    ];
  }
}
