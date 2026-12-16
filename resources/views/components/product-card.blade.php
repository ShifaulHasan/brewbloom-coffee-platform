@props(['product'])

<article class="group flex h-full flex-col gap-2 rounded-2xl border border-white/10 bg-ink-700 p-2 transition-[transform,border-color] duration-500 ease-weighted hover:-translate-y-1 hover:border-brand-500/60">
    <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-lg bg-ink-500">
        @if ($product['image'])
            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy"
                 class="h-full w-full object-cover transition-transform duration-500 ease-weighted group-hover:scale-105">
        @else
            <i class="ph {{ $product['category'] === 'pastries' ? 'ph-cookie' : 'ph-coffee' }} text-6xl text-brand-500 transition-transform duration-500 ease-weighted group-hover:rotate-6 group-hover:scale-110" aria-hidden="true"></i>
        @endif

        @if ($product['is_special'])
            <span class="caption-3 absolute left-2 top-2 bg-brand-500 px-2 py-1 text-ink-900">Today’s special</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-2 p-2">
        <h3 class="title-2">{{ $product['name'] }}</h3>
        <p class="body-6 line-clamp-2 text-white/60">{{ $product['description'] }}</p>

        <div class="mt-auto flex items-end justify-between gap-3 pt-2">
            <p class="flex items-baseline gap-2">
                <span class="title-1">৳{{ number_format($product['price']) }}</span>
                @if ($product['is_special'])
                    <span class="caption-2 text-white/40 line-through">৳{{ number_format($product['base_price']) }}</span>
                @endif
            </p>

            @if ($product['customizable'])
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