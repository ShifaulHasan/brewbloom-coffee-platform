<?php

namespace App\Services;

use App\Models\CustomizationOption;
use App\Models\Product;

class PricingService
{
    
    public function resolveChoices(Product $product, array $input): array
    {
        $choices = ['size_id' => null, 'milk_id' => null, 'sugar_id' => null];

        if (! $product->is_customizable) {
            return $choices;
        }

        $options = CustomizationOption::where('is_active', true)->get();

        foreach (['size', 'milk', 'sugar'] as $type) {
            $ofType = $options->filter(fn ($o) => $o->type->value === $type);

            $picked = $ofType->firstWhere('id', (int) ($input["{$type}_id"] ?? 0))
                ?? $ofType->firstWhere('is_default', true)
                ?? $ofType->first();

            $choices["{$type}_id"] = $picked?->id;
        }

        return $choices;
    }

    public function unitPrice(Product $product, ?CustomizationOption $size, ?CustomizationOption $milk): float
    {
        return round(
            $product->current_price
            + (float) ($size?->price_modifier ?? 0)
            + (float) ($milk?->price_modifier ?? 0),
            2
        );
    }
}