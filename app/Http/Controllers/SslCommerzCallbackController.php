<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use App\Services\SslCommerzService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SslCommerzCallbackController extends Controller
{
    public function __construct(
        private readonly SslCommerzService $ssl,
        private readonly OrderService $orders,
    ) {
    }

    public function success(Request $request): RedirectResponse
    {
        $order = $this->findOrder($request);

        if (! $order) {
            return redirect()->route('home');
        }

        if ($this->confirm($request, $order)) {
            return redirect()->route('orders.show', $order)
                ->with('status', 'Payment received. Your order is now with the kitchen.');
        }

        $this->orders->markPaymentFailed($order);

        return redirect()->route('orders.show', $order)
            ->with('error', 'We could not confirm your payment. You can try again below.');
    }

    public function fail(Request $request): RedirectResponse
    {
        return $this->unpaid($request, 'The payment did not go through. You can try again below.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        return $this->unpaid($request, 'Payment was cancelled. You can pay again whenever you are ready.');
    }

    // Server theke server-e ashe (local-e pouchhay na, deploy hole kaj korbe)
    public function ipn(Request $request): Response
    {
        $order = $this->findOrder($request);

        if ($order) {
            $this->confirm($request, $order);
        }

        return response('OK');
    }

    private function unpaid(Request $request, string $message): RedirectResponse
    {
        $order = $this->findOrder($request);

        if (! $order) {
            return redirect()->route('home');
        }

        $this->orders->markPaymentFailed($order);

        return redirect()->route('orders.show', $order)->with('error', $message);
    }

    private function confirm(Request $request, Order $order): bool
    {
        $valId = (string) $request->input('val_id');

        if ($valId === '' || ! $this->ssl->validatePayment($valId, $order)) {
            return false;
        }

        $this->orders->markPaid($order, 'sslcommerz', $request->input('bank_tran_id') ?: $valId);

        return true;
    }

    // tran_id = "BB261222AB12-143010", dash-er age order number
    private function findOrder(Request $request): ?Order
    {
        $number = Str::before((string) $request->input('tran_id'), '-');

        return $number === '' ? null : Order::where('order_number', $number)->first();
    }
}