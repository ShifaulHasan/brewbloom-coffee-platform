<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;

class LiveOrderService
{
    private const LIVE = [OrderStatus::Pending, OrderStatus::Brewing, OrderStatus::Ready];

    public function snapshot(): array
    {
        $liveValues = array_map(fn (OrderStatus $s) => $s->value, self::LIVE);

        $orders = Order::query()
            ->kitchenVisible()
            ->whereIn('status', $liveValues)
            ->whereDate('created_at', today())
            ->withSum('items', 'quantity')
            ->latest()
            ->limit(9)
            ->get()
            ->map(fn (Order $o) => [
                'number' => $o->order_number,
                'status' => $o->status->value,
                'label' => $o->status->label(),
                'cups' => (int) $o->items_sum_quantity,
                'minutes' => (int) abs($o->created_at->diffInMinutes(now())),
            ])
            ->values();

        $counts = Order::query()
            ->kitchenVisible()
            ->whereIn('status', $liveValues)
            ->whereDate('created_at', today())
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'updated_at' => now()->format('h:i A'),
            'counts' => [
                'pending' => (int) ($counts[OrderStatus::Pending->value] ?? 0),
                'brewing' => (int) ($counts[OrderStatus::Brewing->value] ?? 0),
                'ready' => (int) ($counts[OrderStatus::Ready->value] ?? 0),
            ],
            'orders' => $orders->all(),
        ];
    }
}
