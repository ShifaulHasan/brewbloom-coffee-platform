@php
    $base = request()->routeIs('home') ? '' : route('home');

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
        <a href="{{ request()->routeIs('home') ? '#hero' : route('home') }}" class="title-3 flex items-center gap-2 rounded-lg px-2 py-2">
            <i class="ph ph-coffee text-xl text-brand-400" aria-hidden="true"></i>
            {{ config('app.name') }}
        </a>

        <ul class="hidden items-center gap-1 md:flex">
            @foreach ($navLinks as [$label, $href])
                <li>
                    <a href="{{ $base . $href }}" data-nav-link
                       class="body-5 block rounded-lg px-3 py-2 text-white/60 transition-colors duration-300 ease-weighted hover:text-white data-[active]:text-white">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="flex items-center gap-2">
            @unless (auth()->user()?->isAdmin())
                <button type="button" class="icon-btn" :class="$store.cart.bumped && 'badge-bump'"
                        @click="$store.cart.show()" aria-label="Open your cart">
                    <i class="ph ph-shopping-bag" aria-hidden="true"></i>
                    <span x-show="$store.cart.count > 0" x-text="$store.cart.count" x-cloak
                          class="caption-3 absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-brand-500 px-1 text-ink-900"></span>
                </button>
            @endunless

            @guest
                <a href="{{ route('login') }}" class="btn-secondary button-sm hidden md:inline-flex">Sign in</a>
            @endguest

            @auth
                <div class="relative hidden md:block" x-data="{ menu: false }"
                     @keydown.escape.window="menu = false" @click.outside="menu = false">
                    <button type="button" class="icon-btn" @click="menu = !menu"
                            :aria-expanded="menu" aria-haspopup="true" aria-label="Account menu">
                        <i class="ph ph-user" aria-hidden="true"></i>
                    </button>

                    <div x-show="menu" x-cloak
                         x-transition:enter="transition duration-500 ease-weighted"
                         x-transition:enter-start="translate-y-2 opacity-0"
                         x-transition:enter-end="translate-y-0 opacity-100"
                         class="absolute right-0 top-full mt-2 flex w-max max-w-xs flex-col gap-1 rounded-xl border border-white/10 bg-ink-700 p-2">
                        <div class="flex flex-col gap-1 px-3 py-2">
                            <p class="title-4">{{ auth()->user()->name }}</p>
                            <p class="caption-2 truncate text-white/60">{{ auth()->user()->email }}</p>
                            <p class="caption-3 text-brand-400">
                                {{ number_format(auth()->user()->loyalty_points) }} loyalty points
                            </p>
                        </div>

                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="body-5 flex items-center gap-2 rounded px-3 py-2 transition-colors duration-300 ease-weighted hover:bg-ink-500">
                                <i class="ph ph-shield-check" aria-hidden="true"></i>
                                Admin dashboard
                            </a>
                        @endif

                        <a href="{{ route('account.show') }}"
                           class="body-5 flex items-center gap-2 rounded px-3 py-2 transition-colors duration-300 ease-weighted hover:bg-ink-500">
                            <i class="ph ph-user" aria-hidden="true"></i>
                            My account
                        </a>

                        @unless (auth()->user()->isAdmin())
                            <a href="{{ route('orders.index') }}"
                               class="body-5 flex items-center gap-2 rounded px-3 py-2 transition-colors duration-300 ease-weighted hover:bg-ink-500">
                                <i class="ph ph-receipt" aria-hidden="true"></i>
                                My orders
                            </a>
                        @endunless

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="body-5 flex w-full items-center gap-2 rounded px-3 py-2 text-left transition-colors duration-300 ease-weighted hover:bg-ink-500">
                                <i class="ph ph-sign-out" aria-hidden="true"></i>
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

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
                    <a href="{{ $base . $href }}" data-nav-link @click="open = false"
                       class="heading-4 block text-white/60 data-[active]:text-white">
                        {{ $label }}
                    </a>
                </li>
            @endforeach

            <li class="transition duration-500 ease-weighted"
                :class="open ? 'translate-y-0 opacity-100' : 'translate-y-6 opacity-0'"
                :style="open ? 'transition-delay: {{ min(count($navLinks) * 60, 400) }}ms' : ''">
                @guest
                    <a href="{{ route('login') }}" class="btn-primary button-md">Sign in</a>
                @endguest
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="flex flex-col gap-2">
                        @csrf
                        <p class="body-5 text-white/60">{{ auth()->user()->name }}</p>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn-primary button-md self-start">Admin dashboard</a>
                        @endif
                        <a href="{{ route('account.show') }}" class="btn-secondary button-md self-start">My account</a>
                        @unless (auth()->user()->isAdmin())
                            <a href="{{ route('orders.index') }}" class="btn-secondary button-md self-start">My orders</a>
                        @endunless
                        <button type="submit" class="btn-secondary button-md self-start">
                            <i class="ph ph-sign-out" aria-hidden="true"></i>
                            Sign out
                        </button>
                    </form>
                @endauth
            </li>
        </ul>
    </div>
</header>
