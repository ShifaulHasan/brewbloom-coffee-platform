<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Demo payment gateway | {{ config('app.name') }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E☕%3C/text%3E%3C/svg%3E">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $methods = [
            'card' => ['Visa or Mastercard', 'ph-receipt'],
            'bkash' => ['bKash', 'ph-medal'],
            'nagad' => ['Nagad', 'ph-medal'],
            'rocket' => ['Rocket', 'ph-medal'],
        ];
    @endphp

    <main class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="flex w-full max-w-md flex-col gap-4"
             x-data="{
                 step: 1,
                 method: 'card',
                 outcome: 'success',
                 processing: false,
                 names: @js(collect($methods)->map(fn ($m) => $m[0])),
                 pay(outcome) {
                     this.outcome = outcome;
                     this.processing = true;
                     $nextTick(() => setTimeout(() => $refs.form.submit(), outcome === 'success' ? 1400 : 300));
                 }
             }">

            {{-- Eita je asol gateway na, ta boro kore lekha --}}
            <div class="flex items-start gap-3 rounded-xl border border-brand-500/60 bg-ink-700 p-3" role="note">
                <i class="ph ph-warning-circle shrink-0 text-xl text-brand-400" aria-hidden="true"></i>
                <p class="caption-2 text-white/80">
                    <strong>Demo payment gateway.</strong>
                    This page simulates the SSLCommerz sandbox so you can try the whole payment flow.
                    No real money moves and no card details are collected.
                </p>
            </div>

            <div class="flex flex-col gap-6 rounded-2xl border border-white/10 bg-ink-700 p-6">
                <div class="flex flex-col gap-1">
                    <p class="caption-3 text-white/60">Paying {{ config('app.name') }}</p>
                    <p class="heading-4">৳{{ number_format($order->total) }}</p>
                    <p class="caption-2 text-white/60">Order #{{ $order->order_number }}</p>
                </div>

                <form x-ref="form" method="POST" action="{{ $action }}" class="flex flex-col gap-6">
                    @csrf
                    <input type="hidden" name="tran" value="{{ $tran }}">
                    <input type="hidden" name="method" :value="method">
                    <input type="hidden" name="outcome" :value="outcome">

                    {{-- Dhap 1: upay bachai --}}
                    <fieldset x-show="step === 1" class="flex flex-col gap-3">
                        <legend class="title-2 mb-2">Choose how to pay</legend>

                        @foreach ($methods as $key => [$label, $icon])
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border p-3 transition-colors duration-300 ease-weighted"
                                   :class="method === '{{ $key }}' ? 'border-brand-500 bg-ink-600' : 'border-white/10'">
                                <input type="radio" value="{{ $key }}" x-model="method"
                                       class="border-white/20 bg-ink-600 text-brand-500 focus:ring-brand-500">
                                <i class="ph {{ $icon }} text-xl text-brand-400" aria-hidden="true"></i>
                                <span class="title-4">{{ $label }}</span>
                            </label>
                        @endforeach

                        <button type="button" class="btn-primary button-md w-full" @click="step = 2">Continue</button>
                    </fieldset>

                    {{-- Dhap 2: nishchit kora --}}
                    <div x-show="step === 2" x-cloak class="flex flex-col gap-4">
                        <div class="flex flex-col gap-2 rounded-xl bg-ink-600 p-3">
                            <div class="flex items-center justify-between">
                                <span class="body-5 text-white/70">Method</span>
                                <span class="body-5" x-text="names[method]"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="body-5 text-white/70">Amount</span>
                                <span class="title-4">৳{{ number_format($order->total) }}</span>
                            </div>
                        </div>

                        <p class="caption-2 text-white/60" aria-live="polite" x-show="processing">
                            Processing your payment. Please do not close this page.
                        </p>

                        <button type="button" class="btn-primary button-lg w-full" :disabled="processing" @click="pay('success')">
                            <span x-text="processing && outcome === 'success' ? 'Processing payment' : 'Pay ৳{{ number_format($order->total) }}'">Pay</span>
                        </button>

                        <button type="button" class="btn-secondary button-md w-full" :disabled="processing" @click="pay('fail')">
                            Simulate a failed payment
                        </button>

                        <div class="flex items-center justify-between">
                            <button type="button" class="caption-2 text-white/60 hover:text-white" :disabled="processing" @click="step = 1">
                                Change method
                            </button>
                            <button type="button" class="caption-2 text-white/60 hover:text-white" :disabled="processing" @click="pay('cancel')">
                                Cancel payment
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <p class="caption-2 text-center text-white/40">Demo gateway for the {{ config('app.name') }} portfolio project</p>
        </div>
    </main>
</body>
</html>