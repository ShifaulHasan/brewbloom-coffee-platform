<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'base_price',
        'special_price', 'image_path', 'is_available', 'is_special', 'is_customizable',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'special_price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_special' => 'boolean',
            'is_customizable' => 'boolean',
        ];
    }

    // Special হলে special_price, নইলে base_price
    protected function currentPrice(): Attribute
    {
        return Attribute::get(fn () => (float) (
            $this->is_special && $this->special_price !== null
                ? $this->special_price
                : $this->base_price
        ));
    }

    // ছবির ফাইল থাকলে URL, না থাকলে null (তখন আইকন দেখানো হবে)
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image_path
            && file_exists(public_path('storage/' . $this->image_path))
                ? asset('storage/' . $this->image_path)
                : null);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
