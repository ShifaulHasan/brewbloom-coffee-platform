<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Jobs\GenerateReceiptPdf;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function place(User $user, string $method, ?string $notes): Order
    {
        // Daam ar item shob server-er cart theke, browser-er pathano kichu bishshash kora hoy na
        $summary = $this->cart->summary();

        if ($summary['items'] === []) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }

        if (collect($summary['items'])->contains('sold_out', true)) {
            throw ValidationException::withMessages(['cart' => 'Remove the sold out items from your cart to continue.']);
        }

        // Transaction: order ar item dutoi toiri hobe, noyto kichui na
        $order = DB::transaction(function () use ($user, $method, $notes, $summary) {
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $this->newNumber(),
                'status' => OrderStatus::Pending,
                'payment_status' => PaymentStatus::Unpaid,
                'payment_method' => $method,
                'subtotal' => $summary['subtotal'],
                'discount' => 0,
                'total' => $summary['subtotal'],
                'notes' => $notes ?: null,
            ]);

            $order->items()->createMany(collect($summary['items'])->map(fn (array $i) => [
                'product_id' => $i['product_id'],
                'product_name' => $i['name'],
                'size' => $i['size'],
                'milk' => $i['milk'],
                'sugar_level' => $i['sugar'],
                'unit_price' => $i['unit_price'],
                'quantity' => $i['quantity'],
                'line_total' => $i['line_total'],
            ])->all());

            return $order;
        });

        $this->cart->clear();

        // Cash order-er receipt songe songe, online order-er payment-er por
        if ($method === 'cash') {
            GenerateReceiptPdf::dispatch($order->id);
        }

        return $order;
    }

    public function markPaid(Order $order, string $method, ?string $reference): Order
    {
        return DB::transaction(function () use ($order, $method, $reference) {
            $fresh = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            // Callback dubar ashle (success + IPN) ekbar-i kaj hobe
            if ($fresh->payment_status === PaymentStatus::Paid) {
                return $fresh;
            }

            $fresh->update([
                'payment_status' => PaymentStatus::Paid,
                'payment_method' => $method,
                'transaction_id' => $reference,
            ]);

            GenerateReceiptPdf::dispatch($fresh->id)->afterCommit();

            return $fresh;
        });
    }

    public function markPaymentFailed(Order $order): void
    {
        if ($order->payment_status !== PaymentStatus::Paid) {
            $order->update(['payment_status' => PaymentStatus::Failed]);
        }
    }

    private function newNumber(): string
    {
        do {
            $number = 'BB' . now()->format('ymd') . strtoupper(Str::random(4));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}