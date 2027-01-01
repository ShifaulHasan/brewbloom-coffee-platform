@extends('layouts.app')

@section('title', 'Checkout | BrewBloom')
@section('description', 'Review your order and choose how you want to pay.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="px-4 pb-24 pt-32 md:px-8">
        <div class="mx-auto flex max-w-6xl flex-col gap-8">
            <div class="flex flex-col gap-1">
                <h1 class="heading-5 md:heading-4">Checkout</h1>
                <p class="body-6 text-white/60">Review your order, then choose how to pay.</p>
            </div>

            @if ($errors->has('cart'))
                <p role="alert" class="body-5 flex items-center gap-2 rounded-lg border border-red-400 bg-ink-700 px-3 py-2">
                    <i class="ph ph-warning-circle text-xl text-red-300" aria-hidden="true"></i>
                    {{ $errors->first('cart') }}
                </p>
            @endif

            <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-6 lg:grid-cols-3"
                  x-data="{ method: @js(old('payment_method', 'cash')), busy: false }" @submit="busy = true">
                @csrf

                <div class="flex flex-col gap-6 lg:col-span-2">
                    {{-- Payment --}}
                    <fieldset class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6">
                        <legend class="title-1 mb-2">Payment</legend>

                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors duration-300 ease-weighted"
                               :class="method === 'cash' ? 'border-brand-500 bg-ink-600' : 'border-white/10'">
                            <input type="radio" name="payment_method" value="cash" x-model="method"
                                   class="mt-1 border-white/20 bg-ink-600 text-brand-500 focus:ring-brand-500">
                            <span class="flex flex-col gap-1">
                                <span class="title-3">Pay at the counter</span>
                                <span class="caption-2 text-white/60">Pay in cash when you collect your order. It goes to the kitchen right away.</span>
                            </span>
                        </label>

                        <label class="flex items-start gap-3 rounded-xl border p-4 transition-colors duration-300 ease-weighted {{ $onlineEnabled ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }}"
                               :class="method === 'sslcommerz' ? 'border-brand-500 bg-ink-600' : 'border-white/10'">
                            <input type="radio" name="payment_method" value="sslcommerz" x-model="method" @disabled(! $onlineEnabled)
                                   class="mt-1 border-white/20 bg-ink-600 text-brand-500 focus:ring-brand-500">
                            <span class="flex flex-col gap-1">
                                <span class="title-3">Pay online</span>
                                <span class="caption-2 text-white/60">
                                    @if ($onlineMode === 'sandbox')
                                        Card or mobile banking through the SSLCommerz sandbox. No real money moves.
                                    @elseif ($onlineMode === 'demo')
                                        Try the full payment flow on a demo gateway that simulates SSLCommerz. No real money moves.
                                    @else
                                        Online payment is not set up yet.
                                    @endif
                                </span>
                            </span>
                        </label>

                        @error('payment_method')
                            <p class="caption-2 text-red-300" role="alert">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6">
                        <h2 class="title-1">Note for the kitchen</h2>
                        <x-textarea name="notes" label="Anything we should know? (optional)" rows="2" maxlength="200"
                                    hint="For example, extra hot or no lid." />
                    </div>
                </div>

                {{-- Summary --}}
                <aside class="flex h-fit flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6" aria-labelledby="summary-heading">
                    <h2 id="summary-heading" class="title-1">Your order</h2>

                    <ul class="flex flex-col gap-3">
                        @foreach ($summary['items'] as $item)
                            <li class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 flex-col gap-1">
                                    <p class="body-5">{{ $item['quantity'] }} × {{ $item['name'] }}</p>
                                    @if ($item['size'])
                                        <p class="caption-2 text-white/60">
                                            {{ collect([$item['size'], $item['milk'], $item['sugar'] ? $item['sugar'] . ' sugar' : null])->filter()->implode(', ') }}
                                        </p>
                                    @endif
                                    @if ($item['sold_out'])
                                        <p class="caption-2 text-red-300">Sold out. Remove it from your cart.</p>
                                    @endif
                                </div>
                                <p class="body-5 shrink-0">৳{{ number_format($item['line_total']) }}</p>
                            </li>
                        @endforeach
                    </ul>

                    <div class="flex items-center justify-between rounded-lg bg-ink-600 px-3 py-2">
                        <span class="title-3">Total</span>
                        <span class="title-1">৳{{ number_format($summary['subtotal']) }}</span>
                    </div>

                    @if ($expectedPoints > 0)
                        <p class="caption-2 flex items-center gap-2 text-brand-400">
                            <i class="ph ph-medal text-xl" aria-hidden="true"></i>
                            You will earn {{ $expectedPoints }} loyalty points when you collect it.
                        </p>
                    @endif

                    <button type="submit" class="btn-primary button-lg w-full"
                            :disabled="busy || {{ $hasSoldOut ? 'true' : 'false' }}">
                        <span x-text="busy ? 'Placing your order' : (method === 'sslcommerz' ? 'Continue to payment' : 'Place order')">Place order</span>
                    </button>

                    <a href="{{ route('home') }}#menu" class="caption-2 text-center text-white/60 hover:text-white">Keep shopping</a>
                </aside>
            </form>
        </div>
    </section>
@endsection
