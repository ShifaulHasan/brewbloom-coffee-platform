<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Jobs\GenerateReceiptPdf;
use App\Models\LoyaltyTransaction;
use App\Models\Order;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class OrderStatusService
{
    
    private const TAKA_PER_POINT = 10;


    public function advance(Order $order, OrderStatus $expected): Order
    {
        return DB::transaction(function () use ($order, $expected) {
            $order = $this->lock($order, $expected);
            $next = $order->status->next();

            if ($next === null) {
                throw new DomainException('This order cannot move forward.');
            }

            $order->status = $next;

            if ($next === OrderStatus::Completed) {
                $this->complete($order);
            }

            $order->save();

            return $order;
        });
    }

    public function cancel(Order $order, OrderStatus $expected): Order
    {
        return DB::transaction(function () use ($order, $expected) {
            $order = $this->lock($order, $expected);

            if (! in_array($order->status, [OrderStatus::Pending, OrderStatus::Brewing], true)) {
                throw new DomainException('Only pending or brewing orders can be cancelled.');
            }

            $order->status = OrderStatus::Cancelled;

            if ($order->payment_status === PaymentStatus::Unpaid) {
                $order->payment_status = PaymentStatus::Failed;
            }

            $order->save();

            return $order;
        });
    }

  
    private function lock(Order $order, OrderStatus $expected): Order
    {
        $fresh = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

        if ($fresh->status !== $expected) {
            throw new DomainException(
                "Order #{$fresh->order_number} is already {$fresh->status->label()}. The board has been refreshed."
            );
        }

        return $fresh;
    }

  
    private function complete(Order $order): void
    {
        // Hand over holei taka paoa gelo, tai receipt-e "Paid" ashbe
        GenerateReceiptPdf::dispatch($order->id)->afterCommit();

        if ($order->payment_status !== PaymentStatus::Paid) {
            $order->payment_status = PaymentStatus::Paid;
            $order->payment_method ??= 'cash';
        }

        if ($order->points_earned > 0) {
            return;
        }

        $points = intdiv((int) $order->total, self::TAKA_PER_POINT);
        $order->points_earned = $points;

        if ($points > 0) {
            LoyaltyTransaction::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'points' => $points,
                'type' => 'earned',
                'description' => "Earned from order {$order->order_number}",
            ]);

            User::whereKey($order->user_id)->increment('loyalty_points', $points);
        }
    }
}
