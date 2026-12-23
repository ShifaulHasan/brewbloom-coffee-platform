<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class SslCommerzService
{
    public function enabled(): bool
    {
        return filled(config('services.sslcommerz.store_id'))
            && filled(config('services.sslcommerz.store_password'));
    }

    /** Payment page-er URL ferot dey */
    public function initiate(Order $order): string
    {
        $user = $order->user;

        $response = Http::asForm()->timeout(20)->post($this->base() . '/gwprocess/v4/api.php', [
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
            'total_amount' => number_format((float) $order->total, 2, '.', ''),
            'currency' => 'BDT',
            // Prottek chesta-y notun tran_id lage, tai order number-er pore somoy
            'tran_id' => $order->order_number . '-' . now()->format('His'),
            'success_url' => route('payment.sslcommerz.success'),
            'fail_url' => route('payment.sslcommerz.fail'),
            'cancel_url' => route('payment.sslcommerz.cancel'),
            'ipn_url' => route('payment.sslcommerz.ipn'),
            'cus_name' => $user->name,
            'cus_email' => $user->email,
            'cus_add1' => 'Dhaka',
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',
            // Sandbox-e phone lage, user dey ni hole ekta namuna number
            'cus_phone' => $user->phone ?: '01700000000',
            'shipping_method' => 'NO',
            'product_name' => "Order {$order->order_number}",
            'product_category' => 'Coffee',
            'product_profile' => 'general',
        ]);

        $data = $response->json();

        if (! $response->successful() || ($data['status'] ?? '') !== 'SUCCESS' || empty($data['GatewayPageURL'])) {
            throw new RuntimeException('SSLCommerz session failed: ' . ($data['failedreason'] ?? $response->status()));
        }

        return $data['GatewayPageURL'];
    }

    /** SSLCommerz-ke jiggesh kore nishchit hoi taka ashole eshechhe kina (amount shoho) */
    public function validatePayment(string $valId, Order $order): bool
    {
        $response = Http::timeout(20)->get($this->base() . '/validator/api/validationserverAPI.php', [
            'val_id' => $valId,
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
            'format' => 'json',
        ]);

        if (! $response->successful()) {
            return false;
        }

        $data = $response->json();

        return in_array($data['status'] ?? '', ['VALID', 'VALIDATED'], true)
            && Str::before((string) ($data['tran_id'] ?? ''), '-') === $order->order_number
            && ($data['currency_type'] ?? 'BDT') === 'BDT'
            && abs((float) ($data['amount'] ?? 0) - (float) $order->total) < 0.01;
    }

    private function base(): string
    {
        return config('services.sslcommerz.sandbox')
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }
}