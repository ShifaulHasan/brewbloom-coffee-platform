@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-1">
            <h1 class="heading-5">Dashboard</h1>
            <p class="body-6 text-white/60">A quick look at the shop.</p>
        </div>

        {{-- Sonkhya --}}
        <ul class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                ['Orders today', $stats['orders_today'], 'ph-receipt'],
                ['Order value today', '৳' . number_format($stats['sales_today']), 'ph-medal'],
                ['Items on the menu', $stats['products']['visible'] . ' of ' . $stats['products']['total'], 'ph-coffee'],
                ['Sold out now', $stats['products']['sold_out'], 'ph-warning-circle'],
            ] as [$label, $value, $icon])
                <li class="flex flex-col gap-2 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <i class="ph {{ $icon }} text-3xl text-brand-400" aria-hidden="true"></i>
                    <p class="heading-5">{{ $value }}</p>
                    <p class="body-6 text-white/60">{{ $label }}</p>
                </li>
            @endforeach
        </ul>

        {{-- Opekkhoman order --}}
        <a href="{{ route('admin.orders.index') }}"
           class="group flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6 transition-[transform,border-color] duration-500 ease-weighted hover:-translate-y-1 hover:border-brand-500/60 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-1">
                <p class="title-1">Orders waiting for you</p>
                <p class="body-6 text-white/60">Open the live board to move orders from pending to ready.</p>
            </div>
            <div class="flex items-center gap-6">
                @foreach (['pending' => 'Pending', 'brewing' => 'Brewing', 'ready' => 'Ready'] as $key => $label)
                    <div class="flex flex-col items-center gap-1">
                        <p class="heading-5 {{ $key === 'pending' && $stats['waiting']['pending'] > 0 ? 'text-brand-400' : '' }}">{{ $stats['waiting'][$key] }}</p>
                        <p class="caption-2 text-white/60">{{ $label }}</p>
                    </div>
                @endforeach
                <i class="ph ph-arrow-right text-2xl text-brand-400 transition-transform duration-500 ease-weighted group-hover:translate-x-1" aria-hidden="true"></i>
            </div>
        </a>

        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Bikrir chart --}}
            <section class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6 lg:col-span-2" aria-labelledby="chart-heading"
                     x-data="{ ready: false }" x-init="setTimeout(() => ready = true, 150)">
                <div class="flex flex-col gap-1">
                    <h2 id="chart-heading" class="title-1">Order value, last 7 days</h2>
                    <p class="caption-2 text-white/60">Cancelled orders are not counted.</p>
                </div>

                <ul class="grid grid-cols-7 gap-2">
                    @foreach ($stats['sales_chart'] as $day)
                        <li class="flex flex-col items-center gap-2" title="{{ $day['date'] }}: ৳{{ number_format($day['total']) }}, {{ $day['orders'] }} orders">
                            <div class="flex aspect-[1/2] w-full items-end rounded bg-ink-600">
                                <div class="h-full w-full origin-bottom rounded bg-brand-500 transition-transform duration-700 ease-weighted"
                                     :style="ready ? 'transform: scaleY({{ number_format($day['ratio'], 3, '.', '') }})' : 'transform: scaleY(0)'"></div>
                            </div>
                            <p class="caption-3">{{ $day['label'] }}</p>
                            <p class="caption-4 text-white/60">৳{{ number_format($day['total']) }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Sera bikri --}}
            <section class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6" aria-labelledby="top-heading">
                <h2 id="top-heading" class="title-1">Best sellers</h2>

                @forelse ($stats['top_items'] as $item)
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center justify-between gap-2">
                            <p class="body-5 truncate">{{ $item['name'] }}</p>
                            <p class="caption-3 text-white/60">{{ $item['qty'] }} sold</p>
                        </div>
                        <div class="h-2 w-full rounded-full bg-ink-600">
                            <div class="h-full w-full origin-left rounded-full bg-brand-500" style="transform: scaleX({{ number_format($item['ratio'], 3, '.', '') }})"></div>
                        </div>
                    </div>
                @empty
                    <p class="body-6 py-8 text-center text-white/60">Sales appear here after the first orders.</p>
                @endforelse
            </section>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Sold out list --}}
            <section class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6" aria-labelledby="soldout-heading">
                <h2 id="soldout-heading" class="title-1">Sold out items</h2>

                @forelse ($stats['sold_out_items'] as $item)
                    <div class="flex items-start justify-between gap-3 rounded-xl border border-white/10 bg-ink-600 p-3">
                        <div class="flex min-w-0 flex-col gap-1">
                            <p class="title-4">{{ $item->name }}</p>
                            <p class="caption-2 text-white/60">{{ $item->stock_note ?: 'No note for customers.' }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.products.stock', $item) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_sold_out" value="0">
                            <button type="submit" class="btn-secondary button-xsm shrink-0">Back in stock</button>
                        </form>
                    </div>
                @empty
                    <div class="flex flex-col items-center gap-2 py-8 text-center">
                        <i class="ph ph-check-circle text-6xl text-white/30" aria-hidden="true"></i>
                        <p class="title-3">Everything is in stock</p>
                        <p class="body-6 text-white/60">Mark an item as sold out from the menu items page.</p>
                    </div>
                @endforelse
            </section>

            {{-- Recent orders --}}
            <section class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6" aria-labelledby="orders-heading">
                <h2 id="orders-heading" class="title-1">Recent orders</h2>

                @forelse ($stats['recent_orders'] as $order)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-ink-600 p-3">
                        <div class="flex min-w-0 flex-col gap-1">
                            <p class="title-4">#{{ $order->order_number }}</p>
                            <p class="caption-2 truncate text-white/60">
                                {{ $order->user->name }}, {{ (int) $order->items_sum_quantity }} cups, {{ $order->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-1">
                            <p class="title-4">৳{{ number_format($order->total) }}</p>
                            <p class="caption-3 {{ $order->status->value === 'ready' ? 'text-brand-400' : 'text-white/60' }}">{{ $order->status->label() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center gap-2 py-8 text-center">
                        <i class="ph ph-receipt text-6xl text-white/30" aria-hidden="true"></i>
                        <p class="title-3">No orders yet</p>
                    </div>
                @endforelse
            </section>
        </div>
    </div>
@endsection