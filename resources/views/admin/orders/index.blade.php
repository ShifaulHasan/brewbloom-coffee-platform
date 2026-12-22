@extends('layouts.admin')

@section('title', 'Live orders')

@section('content')
    @php
        $urls = [
            'feed' => route('admin.orders.feed'),
            'advance' => route('admin.orders.advance', '__ID__'),
            'cancel' => route('admin.orders.cancel', '__ID__'),
        ];
    @endphp

    <div class="flex flex-col gap-8" x-data="adminOrders(@js($board), @js($urls))">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="heading-5">Live orders</h1>
                <p class="body-6 text-white/60" aria-live="polite">
                    Updated <span x-text="board.updated_at"></span>. This board refreshes every 10 seconds.
                </p>
            </div>
            <a href="{{ route('home') }}#live" target="_blank" rel="noopener" class="btn-secondary button-sm">
                <i class="ph ph-arrow-right" aria-hidden="true"></i>
                See the customer pickup board
            </a>
        </div>

        <p x-show="error" x-text="error" x-cloak role="alert"
           class="body-5 rounded-lg border border-red-400 bg-ink-700 px-3 py-2"></p>

        {{-- Teen kolam --}}
        <div class="grid gap-4 xl:grid-cols-3">
            <template x-for="col in columns" :key="col.key">
                <section class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-4" :aria-labelledby="'col-' + col.key">
                    <div class="flex items-center justify-between">
                        <h2 :id="'col-' + col.key" class="title-2 flex items-center gap-2">
                            <i class="ph text-xl text-brand-400" :class="col.icon" aria-hidden="true"></i>
                            <span x-text="col.label"></span>
                        </h2>
                        <span class="caption-3 rounded bg-ink-500 px-2 py-1" x-text="board.counts[col.key]"></span>
                    </div>

                    <p x-show="board.columns[col.key].length === 0" class="body-6 py-8 text-center text-white/60" x-text="col.empty"></p>

                    <template x-for="o in board.columns[col.key]" :key="o.id">
                        <article class="flex flex-col gap-3 rounded-xl border border-white/10 bg-ink-600 p-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex flex-col gap-1">
                                    <p class="title-3" x-text="'#' + o.number"></p>
                                    <p class="caption-2 text-white/60" x-text="o.customer"></p>
                                </div>
                                <p class="caption-3" :class="o.minutes >= 15 && o.status !== 'ready' ? 'text-brand-400' : 'text-white/60'"
                                   x-text="o.minutes + ' min ago'"></p>
                            </div>

                            <ul class="flex flex-col gap-1">
                                <template x-for="(item, index) in o.items" :key="index">
                                    <li class="body-5">
                                        <span x-text="item.qty + ' × ' + item.name"></span>
                                        <span class="caption-2 block text-white/60" x-show="item.detail" x-text="item.detail"></span>
                                    </li>
                                </template>
                            </ul>

                            <div class="flex items-center justify-between gap-2">
                                <p class="title-4" x-text="'৳' + Math.round(o.total).toLocaleString('en-US')"></p>
                                <p class="caption-3" :class="o.paid ? 'text-brand-400' : 'text-white/60'"
                                   x-text="o.paid ? 'Paid' : 'Pay at the counter'"></p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" class="btn-primary button-sm" :disabled="busyId === o.id"
                                        @click="act(o, 'advance')"
                                        x-text="busyId === o.id ? 'Updating' : col.cta"></button>

                                <div x-show="o.status !== 'ready'" class="flex items-center gap-2">
                                    <button type="button" x-show="confirmId !== o.id" @click="confirmId = o.id"
                                            class="btn-secondary button-sm">Cancel order</button>

                                    <div x-show="confirmId === o.id" x-cloak class="flex items-center gap-2">
                                        <span class="caption-2 text-white/60">Cancel this order?</span>
                                        <button type="button" class="btn-primary button-sm" :disabled="busyId === o.id"
                                                @click="act(o, 'cancel')">Yes, cancel</button>
                                        <button type="button" class="btn-secondary button-sm" @click="confirmId = null">Keep</button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </template>
                </section>
            </template>
        </div>

        {{-- Aajker sesh hoyeche --}}
        <section class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-4" aria-labelledby="finished-heading">
            <h2 id="finished-heading" class="title-2">Finished today</h2>

            <p x-show="board.finished.length === 0" class="body-6 py-4 text-white/60">
                Completed and cancelled orders show up here.
            </p>

            <ul class="grid gap-2 sm:grid-cols-2 xl:grid-cols-4">
                <template x-for="f in board.finished" :key="f.id">
                    <li class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-ink-600 p-3">
                        <div class="flex min-w-0 flex-col gap-1">
                            <p class="title-4" x-text="'#' + f.number"></p>
                            <p class="caption-2 truncate text-white/60" x-text="f.customer + ', ' + f.cups + (f.cups === 1 ? ' cup' : ' cups')"></p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-1">
                            <p class="title-4" x-text="'৳' + Math.round(f.total).toLocaleString('en-US')"></p>
                            <p class="caption-3" :class="f.status === 'completed' ? 'text-brand-400' : 'text-white/50'" x-text="f.label"></p>
                        </div>
                    </li>
                </template>
            </ul>
        </section>
    </div>
@endsection