<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SslCommerzService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerOrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', [
            'orders' => auth()->user()->orders()
                ->withSum('items', 'quantity')
                ->latest()
                ->limit(30)
                ->get(),
        ]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load('items');

        return view('orders.show', [
            'order' => $order,
            'payload' => $this->payload($order),
            'expectedPoints' => intdiv((int) $order->total, 10),
        ]);
    }

    // Tracking page ei JSON dhore nijer-i refresh hoy
    public function status(Order $order): JsonResponse
    {
        Gate::authorize('view', $order);

        return response()->json($this->payload($order));
    }

    public function receipt(Order $order): StreamedResponse|RedirectResponse
    {
        Gate::authorize('view', $order);

        $disk = Storage::disk('local');

        if (! $order->receipt_path || ! $disk->exists($order->receipt_path)) {
            return back()->with('error', 'Your receipt is still being prepared. Try again in a moment.');
        }

        return $disk->download($order->receipt_path, "BrewBloom-receipt-{$order->order_number}.pdf");
    }

    // Online payment fail/cancel hole abar chesta
    public function pay(Order $order, SslCommerzService $ssl): RedirectResponse
    {
        Gate::authorize('view', $order);
        abort_unless($order->canRetryPayment(), 404);

        try {
            return redirect()->away($ssl->initiate($order));
        } catch (RuntimeException $e) {
            report($e);

            return back()->with('error', 'The payment page could not be opened. Please try again.');
        }
    }

    private function payload(Order $order): array
    {
        return [
            'status' => $order->status->value,
            'label' => $order->status->label(),
            'payment_status' => $order->payment_status->value,
            'receipt_ready' => $order->receipt_path !== null,
            'points_earned' => $order->points_earned,
        ];
    }
}