@extends('layouts.app')

@section('title', 'My orders | BrewBloom')
@section('description', 'Your recent orders and their status.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="px-4 pb-24 pt-32 md:px-8">
        <div class="mx-auto flex max-w-4xl flex-col gap-8">
            <div class="flex flex-col gap-1">
                <h1 class="heading-5 md:heading-4">My orders</h1>
                <p class="body-6 text-white/60">Your 30 most recent orders.</p>
            </div>

            @if ($orders->isEmpty())
                <div class="flex flex-col items-center gap-3 rounded-2xl border border-white/10 bg-ink-700 px-4 py-16 text-center">
                    <i class="ph ph-receipt text-6xl text-white/30" aria-hidden="true"></i>
                    <p class="title-2">No orders yet</p>
                    <p class="body-6 max-w-hero text-white/60">Your first order shows up here, with a live tracker.</p>
                    <a href="{{ route('home') }}#menu" class="btn-primary button-md">See the menu</a>
                </div>
            @else
                <ul class="flex flex-col gap-2">
                    @foreach ($orders as $order)
                        <li>
                            <a href="{{ route('orders.show', $order) }}"
                               class="group flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-ink-700 p-4 transition-[transform,border-color] duration-500 ease-weighted hover:-translate-y-1 hover:border-brand-500/60">
                                <div class="flex min-w-0 flex-col gap-1">
                                    <p class="title-3">#{{ $order->order_number }}</p>
                                    <p class="caption-2 text-white/60">
                                        {{ $order->created_at->format('M j, h:i A') }}, {{ (int) $order->items_sum_quantity }} {{ \Illuminate\Support\Str::plural('cup', (int) $order->items_sum_quantity) }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 items-center gap-4">
                                    <div class="flex flex-col items-end gap-1">
                                        <p class="title-3">৳{{ number_format($order->total) }}</p>
                                        <p class="caption-3 {{ in_array($order->status->value, ['ready', 'completed'], true) ? 'text-brand-400' : 'text-white/60' }}">
                                            {{ $order->status->label() }}
                                        </p>
                                    </div>
                                    <i class="ph ph-arrow-right text-xl text-brand-400 transition-transform duration-500 ease-weighted group-hover:translate-x-1" aria-hidden="true"></i>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection