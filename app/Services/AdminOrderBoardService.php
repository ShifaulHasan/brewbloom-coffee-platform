<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;

class AdminOrderBoardService
{
    public function snapshot(): array
    {
        $liveValues = [OrderStatus::Pending->value, OrderStatus::Brewing->value, OrderStatus::Ready->value];

    
        $live = Order::with(['user:id,name', 'items'])
            ->kitchenVisible()
            ->whereIn('status', $liveValues)
            ->orderBy('created_at') 
            ->get();

        $columns = ['pending' => [], 'brewing' => [], 'ready' => []];
        foreach ($live as $order) {
            $columns[$order->status->value][] = $this->row($order);
        }

        $finished = Order::with('user:id,name')
            ->withSum('items', 'quantity')
            ->whereIn('status', [OrderStatus::Completed->value, OrderStatus::Cancelled->value])
            ->whereDate('updated_at', today())
            ->latest('updated_at')
            ->limit(8)
            ->get()
            ->map(fn (Order $o) => [
                'id' => $o->id,
                'number' => $o->order_number,
                'status' => $o->status->value,
                'label' => $o->status->label(),
                'customer' => $o->user->name,
                'cups' => (int) $o->items_sum_quantity,
                'total' => (float) $o->total,
            ])
            ->all();

        return [
            'updated_at' => now()->format('h:i A'),
            'counts' => array_map('count', $columns),
            'columns' => $columns,
            'finished' => $finished,
        ];
    }

    private function row(Order $order): array
    {
        return [
            'id' => $order->id,
            'number' => $order->order_number,
            'status' => $order->status->value,
            'customer' => $order->user->name,
            'minutes' => (int) abs($order->created_at->diffInMinutes(now())),
            'total' => (float) $order->total,
            'paid' => $order->payment_status === PaymentStatus::Paid,
            'items' => $order->items->map(fn ($item) => [
                'name' => $item->product_name,
                'qty' => $item->quantity,
                'detail' => collect([
                    $item->size,
                    $item->milk,
                    $item->sugar_level ? $item->sugar_level . ' sugar' : null,
                ])->filter()->implode(', '),
            ])->all(),
        ];
    }
}
