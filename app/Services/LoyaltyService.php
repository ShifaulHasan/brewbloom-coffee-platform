<?php

namespace App\Services;

use App\Models\LoyaltyTransaction;
use App\Models\Order;
use App\Models\User;

class LoyaltyService
{
    public function blockPoints(): int
    {
        return (int) config('brewbloom.loyalty.block_points');
    }

    public function blockValue(): int
    {
        return (int) config('brewbloom.loyalty.block_value');
    }

    /** Ei order-e sorbochcho koyta block (100 point-er ekta) kharoch kora jabe */
    public function maxBlocks(int $points, float $subtotal): int
    {
        $byPoints = intdiv($points, $this->blockPoints());
        $byOrder = (int) floor(($subtotal * (float) config('brewbloom.loyalty.max_share')) / $this->blockValue());

        return max(0, min($byPoints, $byOrder));
    }

    /** Transaction-er bhetor theke dakte hobe */
    public function redeem(User $user, int $blocks, Order $order): void
    {
        $points = $blocks * $this->blockPoints();

        User::whereKey($user->id)->decrement('loyalty_points', $points);

        LoyaltyTransaction::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'points' => -$points,
            'type' => 'redeemed',
            'description' => "Redeemed on order {$order->order_number}",
        ]);
    }

    /** Order batil hole point phire ashe, dubar chalale-o ekbar-i */
    public function refund(Order $order): void
    {
        if ($order->points_redeemed <= 0) {
            return;
        }

        $already = LoyaltyTransaction::where('order_id', $order->id)->where('type', 'refunded')->exists();

        if ($already) {
            return;
        }

        User::whereKey($order->user_id)->increment('loyalty_points', $order->points_redeemed);

        LoyaltyTransaction::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'points' => $order->points_redeemed,
            'type' => 'refunded',
            'description' => "Refunded from cancelled order {$order->order_number}",
        ]);
    }
}