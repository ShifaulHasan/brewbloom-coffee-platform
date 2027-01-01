<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use RuntimeException;

class SslCommerzService
{
    /** 'sandbox' = asol SSLCommerz key ache, 'demo' = nijeder demo gateway, null = bondho */
    public function mode(): ?string
    {
        if ($this->hasKeys()) {
            return 'sandbox';
        }

        return config('services.sslcommerz.demo') ? 'demo' : null;
    }

    public function enabled(): bool
    {
        return $this->mode() !== null;
    }

    /** Payment page-er URL ferot dey */
    public function initiate(Order $order): string
    {
        // Prottek chesta-y notun tran_id lage, tai order number-er pore somoy
        $tranId = $order->order_number . '-' . now()->format('His');

        if (! $this->hasKeys()) {
            if (! config('services.sslcommerz.demo')) {
                throw new RuntimeException('Online payment is not configured.');
            }

            return $this->demoUrl('payment.demo.show', $order, $tranId);
        }

        $user = $order->user;

        $response = Http::asForm()->timeout(20)->post($this->base() . '/gwprocess/v4/api.php', [
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
            'total_amount' => number_format((float) $order->total, 2, '.', ''),
            'currency' => 'BDT',
            'tran_id' => $tranId,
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

    /** Taka ashole eshechhe kina nishchit hoi (amount shoho) */
    public function validatePayment(string $valId, Order $order): bool
    {
        // Demo: gopon kod (HMAC) mile gele-i boidho. Asol gateway-e SSLCommerz-ke jiggesh kora hoy.
        if (! $this->hasKeys()) {
            return config('services.sslcommerz.demo') && hash_equals($this->demoValId($order), $valId);
        }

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

    /** Demo gateway-er signed (noqol kora jay na emon) URL */
    public function demoUrl(string $route, Order $order, string $tranId): string
    {
        return URL::temporarySignedRoute($route, now()->addMinutes(30), [
            'order' => $order->id,
            'tran' => $tranId,
        ]);
    }

    /** APP_KEY diye banano gopon "payment hoyeche" kod, browser bananor upay nei */
    public function demoValId(Order $order): string
    {
        $signature = hash_hmac(
            'sha256',
            $order->order_number . '|' . number_format((float) $order->total, 2, '.', ''),
            (string) config('app.key'),
        );

        return 'DEMO' . strtoupper(substr($signature, 0, 24));
    }

    private function hasKeys(): bool
    {
        return filled(config('services.sslcommerz.store_id'))
            && filled(config('services.sslcommerz.store_password'));
    }

    private function base(): string
    {
        return config('services.sslcommerz.sandbox')
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }
}