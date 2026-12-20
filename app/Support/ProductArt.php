<?php

namespace App\Support;

class ProductArt
{
    /**
     * Product-er slug ar category dekhe kon illustration hobe ta thik kore.
     */
    public static function for(string $slug, string $category): array
    {
        return match (true) {
            str_contains($slug, 'espresso') => ['kind' => 'cup', 'tone' => '#2F1B0E', 'topping' => 'plain'],
            str_contains($slug, 'caramel') => ['kind' => 'cup', 'tone' => '#7A4A25', 'topping' => 'drizzle'],
            str_contains($slug, 'mocha') => ['kind' => 'cup', 'tone' => '#4A2A1B', 'topping' => 'cocoa'],
            $category === 'hot-coffee' => ['kind' => 'cup', 'tone' => '#8B5A2B', 'topping' => 'foam'],

            str_contains($slug, 'tonic') => ['kind' => 'glass', 'tone' => '#3B2412', 'layer' => '#DDE7E4', 'slice' => true],
            str_contains($slug, 'vanilla'), str_contains($slug, 'spanish') => ['kind' => 'glass', 'tone' => '#3B2412', 'layer' => '#E8D5B7'],
            $category === 'cold-brew' => ['kind' => 'glass', 'tone' => '#3B2412', 'layer' => null],

            str_contains($slug, 'croissant') => ['kind' => 'croissant'],
            str_contains($slug, 'muffin') => ['kind' => 'muffin', 'tone' => '#4A2A1B'],
            str_contains($slug, 'danish') => ['kind' => 'roll', 'topping' => 'almond'],
            default => ['kind' => 'roll', 'topping' => 'icing'],
        };
    }
}