@php
    $statItems = [
        [$stats['menu_items'], 0, 'Items on the menu', 'ph-coffee'],
        [$stats['orders_served'], 0, 'Orders served', 'ph-receipt'],
        [$stats['points_earned'], 0, 'Loyalty points earned', 'ph-medal'],
        [$stats['rating'], 1, 'Average guest rating', 'ph-star'],
    ];
@endphp

<section class="px-4 py-24 md:px-8" data-reveal aria-label="Numbers at a glance">
    <ul class="mx-auto grid max-w-6xl grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($statItems as [$value, $decimals, $label, $icon])
            @if ($value !== null)
                <li class="flex flex-col gap-2 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <i class="ph {{ $icon }} text-3xl text-brand-400" aria-hidden="true"></i>
                    <p class="heading-4 md:heading-3" data-count="{{ $value }}" data-decimals="{{ $decimals }}">
                        {{ number_format($value, $decimals) }}
                    </p>
                    <p class="body-6 text-white/60">{{ $label }}</p>
                </li>
            @endif
        @endforeach
    </ul>
</section>