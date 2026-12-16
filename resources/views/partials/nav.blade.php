@php
    $navLinks = [
        ['Menu', '#menu'],
        ['Pickup board', '#live'],
        ['Tables', '#reservations'],
        ['How it works', '#how'],
        ['FAQ', '#faq'],
    ];
@endphp

<header class="fixed inset-x-0 top-4 z-40 flex justify-center px-4"
        x-data="{ open: false }" @keydown.escape.window="open = false">
    <nav aria-label="Main"
         class="relative z-10 flex w-full items-center justify-between gap-4 rounded-2xl border border-white/10 bg-ink-700/80 p-2 backdrop-blur-md md:w-fit md:gap-8">
        <a href="#hero" class="title-3 flex items-center gap-2 rounded-lg px-2 py-2">
            <i class="ph ph-coffee text-xl text-brand-400" aria-hidden="true"></i>
            {{ config('app.name') }}
        </a>

        <ul class="hidden items-center gap-1 md:flex">
            @foreach ($navLinks as [$label, $href])
                <li>
                    <a href="{{ $href }}" data-nav-link
                       class="body-5 block rounded-lg px-3 py-2 text-white/60 transition-colors duration-300 ease-weighted hover:text-white data-[active]:text-white">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="flex items-center gap-2">
            <button type="button" class="icon-btn" :class="$store.cart.bumped && 'badge-bump'"
                    @click="$store.cart.show()" aria-label="Open your cart">
                <i class="ph ph-shopping-bag" aria-hidden="true"></i>
                <span x-show="$store.cart.count > 0" x-text="$store.cart.count" x-cloak
                      class="caption-3 absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-brand-500 px-1 text-ink-900"></span>
            </button>

            <button type="button" class="icon-btn md:hidden" @click="open = !open"
                    :aria-expanded="open" aria-controls="mobile-menu" aria-label="Toggle menu">
                <span class="relative flex h-6 w-6 items-center justify-center">
                    <i class="ph ph-list absolute transition duration-500 ease-weighted"
                       :class="open ? 'rotate-90 opacity-0' : 'rotate-0 opacity-100'" aria-hidden="true"></i>
                    <i class="ph ph-x absolute transition duration-500 ease-weighted"
                       :class="open ? 'rotate-0 opacity-100' : '-rotate-90 opacity-0'" aria-hidden="true"></i>
                </span>
            </button>
        </div>
    </nav>

    <div id="mobile-menu"
         class="fixed inset-0 z-0 bg-ink-800/95 backdrop-blur-xl transition-[opacity,visibility] duration-500 ease-weighted md:hidden"
         :class="open ? 'visible opacity-100' : 'invisible opacity-0'">
        <ul class="flex h-full flex-col justify-center gap-6 px-8">
            @foreach ($navLinks as $i => [$label, $href])
                <li class="transition duration-500 ease-weighted"
                    :class="open ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
                    :style="open ? 'transition-delay: {{ min($i * 60, 400) }}ms' : ''">
                    <a href="{{ $href }}" data-nav-link @click="open = false"
                       class="heading-4 block text-white/60 data-[active]:text-white">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</header>
