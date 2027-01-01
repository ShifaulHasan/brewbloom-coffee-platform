<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\SslCommerzService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly OrderService $orders,
        private readonly SslCommerzService $ssl,
    ) {
    }

    public function show(): View|RedirectResponse
    {
        abort_if(auth()->user()->isAdmin(), 403);

        $summary = $this->cart->summary();

        if ($summary['items'] === []) {
            return redirect()->route('home')->with('error', 'Your cart is empty. Pick a coffee first.');
        }

        return view('checkout.show', [
            'summary' => $summary,
            'onlineEnabled' => $this->ssl->enabled(),
            'onlineMode' => $this->ssl->mode(),
            'hasSoldOut' => collect($summary['items'])->contains('sold_out', true),
            'expectedPoints' => intdiv((int) $summary['subtotal'], 10),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        // Cart khali/sold out hole ValidationException ashe, ar Laravel nijei checkout-e fire pathay
        $order = $this->orders->place(
            $request->user(),
            $request->input('payment_method'),
            $request->input('notes'),
        );

        if ($order->payment_method === 'sslcommerz') {
            try {
                return redirect()->away($this->ssl->initiate($order));
            } catch (RuntimeException $e) {
                report($e);

                return redirect()->route('orders.show', $order)
                    ->with('error', 'We could not open the payment page. You can try again from here.');
            }
        }

        return redirect()->route('orders.show', $order)
            ->with('status', 'Your order is placed. The kitchen will start brewing soon.');
    }
}
