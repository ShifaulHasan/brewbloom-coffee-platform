<?php

namespace App\Models;

use App\Enums\OptionType;
use Illuminate\Database\Eloquent\Model;

class CustomizationOption extends Model
{
    protected $fillable = ['type', 'name', 'price_modifier', 'is_default', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'type' => OptionType::class,
            'price_modifier' => 'decimal:2',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}