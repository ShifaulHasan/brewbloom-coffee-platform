@extends('layouts.app')

@section('title', 'Order #' . $order->order_number . ' | BrewBloom')
@section('description', 'Follow your order from the kitchen to the counter.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="px-4 pb-24 pt-32 md:px-8">
        <div class="mx-auto flex max-w-4xl flex-col gap-8"
             x-data="orderTracker(@js($payload), '{{ route('orders.status', $order) }}')">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col gap-1">
                    <a href="{{ route('orders.index') }}" class="caption-2 flex items-center gap-1 text-white/60 hover:text-white">
                        <i class="ph ph-arrow-right rotate-180" aria-hidden="true"></i> My orders
                    </a>
                    <h1 class="heading-5 md:heading-4">Order #{{ $order->order_number }}</h1>
                    <p class="body-6 text-white/60">Placed {{ $order->created_at->format('M j, h:i A') }}</p>
                </div>

                <p class="caption-3 w-fit rounded border border-brand-500 px-2 py-1 text-brand-400" aria-live="polite"
                   x-text="state.label"></p>
            </div>

            {{-- Online payment kono karone hoy ni --}}
            @if ($order->canRetryPayment())
                <div class="flex flex-col gap-3 rounded-2xl border border-brand-500/60 bg-ink-700 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-1">
                        <p class="title-2">Payment is not complete</p>
                        <p class="body-6 text-white/60">Your order reaches the kitchen as soon as the payment is confirmed.</p>
                    </div>
                    <form method="POST" action="{{ route('orders.pay', $order) }}">
                        @csrf
                        <button type="submit" class="btn-primary button-md">Pay ৳{{ number_format($order->total) }} now</button>
                    </form>
                </div>
            @endif

            {{-- Stepper --}}
            <div x-show="state.status !== 'cancelled'">
                <ol class="grid gap-3 sm:grid-cols-4">
                    <template x-for="(step, i) in steps" :key="step.key">
                        <li class="flex items-center gap-3 rounded-xl border p-3 transition-colors duration-500 ease-weighted sm:flex-col sm:items-start"
                            :class="i < index ? 'border-brand-500/60 bg-ink-700' : (i === index ? 'border-brand-500 bg-ink-600' : 'border-white/10 bg-ink-700 opacity-60')"
                            :aria-current="i === index ? 'step' : null">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-xl"
                                  :class="i <= index ? 'bg-brand-500 text-ink-900' : 'bg-ink-500 text-white/50'">
                                <i class="ph" :class="i < index ? 'ph-check' : step.icon" aria-hidden="true"></i>
                            </span>
                            <span class="flex flex-col gap-1">
                                <span class="title-4" x-text="step.label"></span>
                                <span class="caption-2 text-white/60" x-text="step.hint"></span>
                            </span>
                        </li>
                    </template>
                </ol>
            </div>

            <div x-show="state.status === 'cancelled'" x-cloak
                 class="flex flex-col gap-2 rounded-2xl border border-white/10 bg-ink-700 p-6">
                <p class="title-2">This order was cancelled</p>
                <p class="body-6 text-white/60">If you paid online, the payment is not taken. You can place a new order any time.</p>
                <div><a href="{{ route('home') }}#menu" class="btn-primary button-md">Back to the menu</a></div>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                {{-- Items --}}
                <section class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6 md:col-span-2" aria-labelledby="items-heading">
                    <h2 id="items-heading" class="title-1">Items</h2>

                    <ul class="flex flex-col gap-3">
                        @foreach ($order->items as $item)
                            <li class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 flex-col gap-1">
                                    <p class="body-5">{{ $item->quantity }} × {{ $item->product_name }}</p>
                                    @if ($item->size)
                                        <p class="caption-2 text-white/60">
                                            {{ collect([$item->size, $item->milk, $item->sugar_level ? $item->sugar_level . ' sugar' : null])->filter()->implode(', ') }}
                                        </p>
                                    @endif
                                </div>
                                <p class="body-5 shrink-0">৳{{ number_format($item->line_total) }}</p>
                            </li>
                        @endforeach
                    </ul>

                    @if ($order->notes)
                        <p class="caption-2 rounded-lg bg-ink-600 px-3 py-2 text-white/70">Your note: {{ $order->notes }}</p>
                    @endif

                    <div class="flex items-center justify-between rounded-lg bg-ink-600 px-3 py-2">
                        <span class="title-3">Total</span>
                        <span class="title-1">৳{{ number_format($order->total) }}</span>
                    </div>
                </section>

                {{-- Payment, points and receipt --}}
                <aside class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6" aria-label="Payment and receipt">
                    <div class="flex flex-col gap-1">
                        <p class="caption-3 text-white/60">Payment</p>
                        <p class="body-5">{{ $order->paymentMethodLabel() }}</p>
                        <p class="caption-3 {{ $order->payment_status->value === 'paid' ? 'text-brand-400' : 'text-white/60' }}"
                           x-text="state.payment_status === 'paid' ? 'Paid' : (state.payment_status === 'failed' ? 'Not paid' : 'Pay when you collect')"></p>
                    </div>

                    <div class="flex flex-col gap-1">
                        <p class="caption-3 text-white/60">Loyalty points</p>
                        <p class="body-5" x-show="state.points_earned > 0" x-text="'You earned ' + state.points_earned + ' points'"></p>
                        <p class="body-5" x-show="state.points_earned === 0 && state.status !== 'cancelled'">
                            You will earn about {{ $expectedPoints }} points when you collect it.
                        </p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <p class="caption-3 text-white/60">Receipt</p>

                        <a x-show="state.receipt_ready" x-cloak href="{{ route('orders.receipt', $order) }}" class="btn-secondary button-sm">
                            <i class="ph ph-receipt" aria-hidden="true"></i>
                            Download PDF
                        </a>
                        <p x-show="!state.receipt_ready" class="caption-2 text-white/60">
                            Your receipt is being prepared. It appears here in a moment.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection