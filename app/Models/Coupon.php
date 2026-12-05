<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Coupon extends Model
{
    /** @use HasFactory<\Database\Factories\CouponFactory> */
    use HasFactory;

    public const TYPE_PERCENT = 'percent';

    public const TYPE_SHIPPING = 'shipping';

    protected $fillable = ['code', 'type', 'value', 'min_subtotal_cents', 'label', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Find an active coupon by code, ignoring case and surrounding whitespace. */
    public static function findActiveByCode(string $code): ?self
    {
        return static::query()->active()->where('code', strtoupper(trim($code)))->first();
    }

    public function meetMinimum(int $subtotalCents): bool
    {
        return $this->min_subtotal_cents === null || $subtotalCents >= $this->min_subtotal_cents;
    }
}
