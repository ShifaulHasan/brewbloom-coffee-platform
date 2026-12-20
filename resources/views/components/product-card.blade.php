@props(['product'])

@php
    $isAdmin = auth()->user()?->isAdmin();
    $soldOut = $product['sold_out'] ?? false;
@endphp

<article class="group flex h-full flex-col gap-2 rounded-2xl border border-white/10 bg-ink-700 p-2 transition-[transform,border-color] duration-500 ease-weighted hover:-translate-y-1 hover:border-brand-500/60">
    <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-lg bg-ink-500">
        <div class="h-full w-full {{ $soldOut ? 'opacity-40 grayscale' : '' }}">
            @if ($product['image'])
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy"
                     class="h-full w-full object-cover transition-transform duration-500 ease-weighted group-hover:scale-105">
            @else
                <div class="h-full w-full p-2 transition-transform duration-500 ease-weighted group-hover:scale-105">
                    <x-product-art :art="$product['art']" />
                </div>
            @endif
        </div>

        @if ($soldOut)
            <span class="caption-3 absolute left-2 top-2 bg-ink-900 px-2 py-1 text-white">Sold out</span>
        @elseif ($product['is_special'])
            <span class="caption-3 absolute left-2 top-2 bg-brand-500 px-2 py-1 text-ink-900">Today’s special</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-2 p-2">
        <h3 class="title-2">{{ $product['name'] }}</h3>
        <p class="body-6 line-clamp-2 text-white/60">{{ $product['description'] }}</p>

        {{-- Admin-er lekha note --}}
        @if ($soldOut)
            <p class="body-6 flex items-start gap-2 rounded-lg border border-white/10 bg-ink-600 px-3 py-2">
                <i class="ph ph-warning-circle shrink-0 text-xl text-brand-400" aria-hidden="true"></i>
                <span>{{ $product['stock_note'] ?: 'Sold out right now. Please check back later.' }}</span>
            </p>
        @endif

        <div class="mt-auto flex items-end justify-between gap-3 pt-2">
            <p class="flex items-baseline gap-2 {{ $soldOut ? 'opacity-60' : '' }}">
                <span class="title-1">৳{{ number_format($product['price']) }}</span>
                @if ($product['is_special'])
                    <span class="caption-2 text-white/40 line-through">৳{{ number_format($product['base_price']) }}</span>
                @endif
            </p>

            @if ($isAdmin)
                <button type="button" class="btn-secondary button-sm" disabled>Customers only</button>
            @elseif ($soldOut)
                <button type="button" class="btn-secondary button-sm" disabled>Sold out</button>
            @elseif ($product['customizable'])
                <button type="button" class="btn-primary button-sm"
                        @click="$dispatch('open-customizer', { id: {{ $product['id'] }} })">
                    Customize
                </button>
            @else
                <button type="button" class="btn-primary button-sm"
                        @click="$store.cart.quickAdd({{ $product['id'] }}, @js($product['name']))">
                    Add to cart
                </button>
            @endif
        </div>
    </div>
</article>