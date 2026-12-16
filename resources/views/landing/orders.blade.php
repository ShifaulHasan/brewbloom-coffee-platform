@php
    $columns = [
        ['pending', 'Pending', 'ph-clock'],
        ['brewing', 'Brewing', 'ph-coffee'],
        ['ready', 'Ready for pickup', 'ph-check-circle'],
    ];
@endphp

<section id="live" class="px-4 py-24 md:px-8" data-reveal aria-labelledby="live-heading"
         x-data="orderBoard(@js($orders), '{{ route('orders.live') }}')">
    <div class="mx-auto flex max-w-6xl flex-col gap-8">
        <div class="flex flex-col gap-2">
            <p class="caption-3 text-brand-400">Pickup board</p>
            <h2 id="live-heading" class="heading-5 md:heading-4">Orders in progress right now</h2>
            <p class="caption-2 text-white/60" aria-live="polite">
                Updated <span x-text="data.updated_at"></span>. Only order numbers are shown. This board refreshes every 15 seconds.
            </p>
        </div>

        <p x-show="error" x-text="error" x-cloak role="alert"
           class="body-6 rounded-lg border border-white/10 bg-ink-500 px-3 py-2"></p>

        {{-- Teen status-er gonona --}}
        <ul class="grid gap-4 md:grid-cols-3">
            @foreach ($columns as [$key, $label, $icon])
                <li class="flex items-center gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <i class="ph {{ $icon }} text-3xl {{ $key === 'ready' ? 'text-brand-400' : 'text-white/50' }}" aria-hidden="true"></i>
                    <div>
                        <p class="heading-5" x-text="data.counts.{{ $key }}"></p>
                        <p class="body-6 text-white/60">{{ $label }}</p>
                    </div>
                </li>
            @endforeach
        </ul>

        {{-- Empty state --}}
        <div x-show="data.orders.length === 0" x-cloak
             class="flex flex-col items-center gap-2 rounded-2xl border border-white/10 bg-ink-700 px-4 py-12 text-center">
            <i class="ph ph-receipt text-6xl text-white/30" aria-hidden="true"></i>
            <p class="title-2">No active orders right now</p>
            <p class="body-6 max-w-hero text-white/60">Place an order and it shows up here as soon as the kitchen starts it.</p>
        </div>

        <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="o in data.orders" :key="o.number">
                <li class="flex items-center justify-between gap-3 rounded-xl border p-3"
                    :class="o.status === 'ready' ? 'border-brand-500/60 bg-ink-700' : 'border-white/10 bg-ink-600'">
                    <div>
                        <p class="title-4" x-text="'#' + o.number"></p>
                        <p class="caption-2 text-white/60" x-text="o.cups + (o.cups === 1 ? ' cup' : ' cups') + ', ' + o.minutes + ' min ago'"></p>
                    </div>
                    <p class="caption-3 flex items-center gap-1"
                       :class="o.status === 'ready' ? 'text-brand-400' : 'text-white/60'">
                        <i class="ph" :class="icon(o.status)" aria-hidden="true"></i>
                        <span x-text="o.label"></span>
                    </p>
                </li>
            </template>
        </ul>
    </div>
</section>