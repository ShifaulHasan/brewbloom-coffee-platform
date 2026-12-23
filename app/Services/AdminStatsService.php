<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class AdminStatsService
{
    public function overview(): array
    {
        $counts = Product::selectRaw('count(*) as total, sum(is_available) as visible, sum(is_sold_out) as sold_out')->first();

        $today = Order::whereDate('created_at', today());

        // ek query-te tin status-er gonona
        $waiting = Order::kitchenVisible()->whereIn('status', [OrderStatus::Pending->value, OrderStatus::Brewing->value, OrderStatus::Ready->value])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'products' => [
                'total' => (int) $counts->total,
                'visible' => (int) $counts->visible,
                'sold_out' => (int) $counts->sold_out,
            ],
            'orders_today' => (clone $today)->count(),
            'sales_today' => (float) (clone $today)->where('status', '!=', OrderStatus::Cancelled->value)->sum('total'),
            'waiting' => [
                'pending' => (int) ($waiting['pending'] ?? 0),
                'brewing' => (int) ($waiting['brewing'] ?? 0),
                'ready' => (int) ($waiting['ready'] ?? 0),
            ],
            'sales_chart' => $this->salesChart(),
            'top_items' => $this->topItems(),
            'sold_out_items' => Product::where('is_sold_out', true)->with('category:id,name')->orderBy('name')->get(),
            'recent_orders' => Order::with('user:id,name')->withSum('items', 'quantity')->latest()->limit(6)->get(),
        ];
    }

    // Gato 7 diner bikri (database-i jogfol kore)
    private function salesChart(): array
    {
        $start = today()->subDays(6);

        $rows = Order::where('status', '!=', OrderStatus::Cancelled->value)
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, SUM(total) as total, COUNT(*) as orders')
            ->groupBy('day')
            ->get()
            ->keyBy('day');

        $max = max(1.0, (float) $rows->max('total'));

        return collect(range(0, 6))->map(function (int $i) use ($start, $rows, $max) {
            $date = $start->copy()->addDays($i);
            $row = $rows->get($date->toDateString());
            $total = (float) ($row->total ?? 0);

            return [
                'label' => $date->format('D'),
                'date' => $date->format('M j'),
                'total' => $total,
                'orders' => (int) ($row->orders ?? 0),
                'ratio' => $total > 0 ? max(0.04, $total / $max) : 0,
            ];
        })->all();
    }

    private function topItems(): array
    {
        $rows = OrderItem::selectRaw('product_name, SUM(quantity) as qty')
            ->groupBy('product_name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        $max = max(1, (int) $rows->max('qty'));

        return $rows->map(fn ($r) => [
            'name' => $r->product_name,
            'qty' => (int) $r->qty,
            'ratio' => (int) $r->qty / $max,
        ])->all();
    }
}
