@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-1">
            <h1 class="heading-5">Dashboard</h1>
            <p class="body-6 text-white/60">A quick look at the shop today.</p>
        </div>

        <ul class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                ['Items on the menu', $stats['products']['visible'] . ' of ' . $stats['products']['total'], 'ph-coffee'],
                ['Sold out now', $stats['products']['sold_out'], 'ph-warning-circle'],
                ['Orders today', $stats['orders_today'], 'ph-receipt'],
                ['Order value today', '৳' . number_format($stats['sales_today']), 'ph-medal'],
            ] as [$label, $value, $icon])
                <li class="flex flex-col gap-2 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <i class="ph {{ $icon }} text-3xl text-brand-400" aria-hidden="true"></i>
                    <p class="heading-5">{{ $value }}</p>
                    <p class="body-6 text-white/60">{{ $label }}</p>
                </li>
            @endforeach
        </ul>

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