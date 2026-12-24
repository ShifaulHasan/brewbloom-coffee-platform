<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    public const DESTINATIONS = [
        '#menu' => 'The menu',
        '#live' => 'Pickup board',
        '#reservations' => 'Live tables',
        '#how' => 'How it works',
        '#faq' => 'FAQ',
        '/register' => 'Create an account page',
        '/reservations/create' => 'Reserve a table page',
    ];

    protected $fillable = [
        'title', 'subtitle', 'image_path', 'button_text', 'button_url', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
