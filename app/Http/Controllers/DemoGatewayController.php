<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SslCommerzService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * SSLCommerz sandbox-er onukoron. Shudhu key na thakle ar demo chalu thakle kaj kore.
 */
class DemoGatewayController extends Controller
{
    public function __construct(private readonly SslCommerzService $ssl)
    {
    }

    public function show(Request $request, Order $order): View
    {
        $tran = (string) $request->query('tran');
        $this->guard($order, $tran);

        return view('payment.demo-gateway', [
            'order' => $order,
            'tran' => $tran,
            'action' => $this->ssl->demoUrl('payment.demo.submit', $order, $tran),
        ]);
    }

    public function submit(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'outcome' => ['required', 'in:success,fail,cancel'],
            'tran' => ['required', 'string', 'max:60'],
            'method' => ['nullable', 'string', 'max:20'],
        ]);

        $this->guard($order, $data['tran']);

        // Asol gateway-er moto amader callback-e pathai
        $query = ['tran_id' => $data['tran']];

        if ($data['outcome'] === 'success') {
            $query += [
                'val_id' => $this->ssl->demoValId($order),
                'bank_tran_id' => 'DEMO' . strtoupper(Str::random(10)),
            ];
        }

        return redirect()->route("payment.sslcommerz.{$data['outcome']}", $query);
    }

    private function guard(Order $order, string $tran): void
    {
        abort_unless($this->ssl->mode() === 'demo', 404);
        abort_unless($order->canRetryPayment(), 404);
        abort_unless(Str::startsWith($tran, $order->order_number . '-'), 404);
    }
}