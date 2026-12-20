<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Banner;
use App\Models\Category;
use App\Models\CustomizationOption;
use App\Models\Order;
use App\Models\Product;
use App\Models\Testimonial;
use App\Support\ProductArt;

class LandingPageService
{
    public function __construct(
        private readonly TableAvailabilityService $tables,
        private readonly LiveOrderService $orders,
    ) {
    }

    public function data(): array
    {
        $categories = Category::active()->get();

        $products = Product::available()
            ->whereIn('category_id', $categories->pluck('id'))
            ->with('category:id,name,slug')
            ->orderBy('name')
            ->get();

        $categories = $categories
            ->filter(fn ($c) => $products->contains('category_id', $c->id))
            ->values();

        $catalog = $products->map(fn (Product $p) => [
            'id' => $p->id,
            'name' => $p->name,
            'description' => $p->description,
            'price' => $p->current_price,
            'base_price' => (float) $p->base_price,
            'is_special' => $p->is_special && $p->special_price !== null,
            'customizable' => $p->is_customizable,
            'category' => $p->category->slug,
            'image' => $p->image_url,
            'art' => ProductArt::for($p->slug, $p->category->slug),
            'sold_out' => $p->is_sold_out,
            'stock_note' => $p->stock_note,
        ])->values()->all();

        $options = CustomizationOption::where('is_active', true)
            ->orderBy('sort_order')->get()
            ->groupBy(fn ($o) => $o->type->value)
            ->map(fn ($group) => $group->map(fn ($o) => [
                'id' => $o->id,
                'name' => $o->name,
                'price_modifier' => (float) $o->price_modifier,
                'is_default' => $o->is_default,
            ])->values()->all())
            ->all();

        $testimonials = Testimonial::active()->get();

        $rating = $testimonials->isEmpty() ? null : [
            'average' => round($testimonials->avg('rating'), 1),
            'count' => $testimonials->count(),
        ];

        $stats = [
            'menu_items' => count($catalog),
            'orders_served' => Order::where('status', OrderStatus::Completed->value)->count(),
            'points_earned' => (int) Order::sum('points_earned'),
            'rating' => $rating['average'] ?? null,
        ];

        return [
            'banners' => Banner::active()->get(),
            'categories' => $categories,
            'catalog' => $catalog,
            'special' => collect($catalog)->where('is_special', true)->values()->all(),
            'options' => $options,
            'testimonials' => $testimonials,
            'rating' => $rating,
            'stats' => $stats,
            'tables' => $this->tables->snapshot(),
            'orders' => $this->orders->snapshot(),
        ];
    }
}
