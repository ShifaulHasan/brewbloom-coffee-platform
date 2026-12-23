<?php

namespace App\Services;

use App\Models\CustomizationOption;
use App\Models\Product;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'cart.lines';
    private const MAX_QUANTITY = 10;

    public function __construct(private readonly PricingService $pricing)
    {
    }

    public function add(int $productId, array $choices, int $quantity): void
    {
        $product = Product::find($productId);

        if (! $product || ! $product->is_available) {
            throw ValidationException::withMessages([
                'product_id' => 'This item is not available right now.',
            ]);
        }

        if ($product->is_sold_out) {
            throw ValidationException::withMessages([
                'product_id' => $product->stock_note
                    ? "{$product->name} is sold out. {$product->stock_note}"
                    : "{$product->name} is sold out right now.",
            ]);
        }

        $resolved = $this->pricing->resolveChoices($product, $choices);

        $key = md5($product->id . '|' . implode('|', $resolved));

        $lines = $this->lines();
        $current = $lines[$key]['quantity'] ?? 0;

        $lines[$key] = [
            'product_id' => $product->id,
            ...$resolved,
            'quantity' => min(self::MAX_QUANTITY, $current + $quantity),
        ];

        session([self::SESSION_KEY => $lines]);
    }

    public function update(string $key, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($key);

            return;
        }

        $lines = $this->lines();

        if (isset($lines[$key])) {
            $lines[$key]['quantity'] = min(self::MAX_QUANTITY, $quantity);
            session([self::SESSION_KEY => $lines]);
        }
    }

    public function remove(string $key): void
    {
        $lines = $this->lines();
        unset($lines[$key]);
        session([self::SESSION_KEY => $lines]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function summary(): array
    {
        $lines = $this->lines();

        if ($lines === []) {
            return ['items' => [], 'subtotal' => 0, 'count' => 0];
        }

     
        $products = Product::whereIn('id', array_unique(array_column($lines, 'product_id')))
            ->get()->keyBy('id');

        $optionIds = [];
        foreach ($lines as $line) {
            foreach (['size_id', 'milk_id', 'sugar_id'] as $field) {
                if ($line[$field]) {
                    $optionIds[] = $line[$field];
                }
            }
        }

        $options = CustomizationOption::whereIn('id', array_unique($optionIds))->get()->keyBy('id');
        $find = fn (?int $id) => $id ? $options->get($id) : null;

        $items = [];
        $subtotal = 0.0;
        $count = 0;

        foreach ($lines as $key => $line) {
            $product = $products->get($line['product_id']);

            // Menu theke lukiye dile (hidden) line-ta bad
            if (! $product || ! $product->is_available) {
                continue;
            }

            $size = $find($line['size_id']);
            $milk = $find($line['milk_id']);
            $sugar = $find($line['sugar_id']);

            $unit = $this->pricing->unitPrice($product, $size, $milk);
            $lineTotal = round($unit * $line['quantity'], 2);

            $items[] = [
                'key' => $key,
                'product_id' => $product->id,
                'name' => $product->name,
                'image' => $product->image_url,
                'size' => $size?->name,
                'milk' => $milk?->name,
                'sugar' => $sugar?->name,
                'unit_price' => $unit,
                'quantity' => $line['quantity'],
                'line_total' => $lineTotal,
                'sold_out' => $product->is_sold_out,
            ];

            if (! $product->is_sold_out) {
                $subtotal += $lineTotal;
                $count += $line['quantity'];
            }
        }

        return ['items' => $items, 'subtotal' => round($subtotal, 2), 'count' => $count];
    }

    private function lines(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }
}
