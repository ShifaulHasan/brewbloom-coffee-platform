<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;

class AdminStatsService
{
    public function overview(): array
    {
  
        $counts = Product::selectRaw('count(*) as total, sum(is_available) as visible, sum(is_sold_out) as sold_out')->first();

        $today = Order::whereDate('created_at', today());

        return [
            'products' => [
                'total' => (int) $counts->total,
                'visible' => (int) $counts->visible,
                'sold_out' => (int) $counts->sold_out,
            ],
            'orders_today' => (clone $today)->count(),
            'sales_today' => (float) (clone $today)->where('status', '!=', OrderStatus::Cancelled->value)->sum('total'),
            'sold_out_items' => Product::where('is_sold_out', true)->with('category:id,name')->orderBy('name')->get(),
            'recent_orders' => Order::with('user:id,name')->withSum('items', 'quantity')->latest()->limit(6)->get(),
        ];
    }
}