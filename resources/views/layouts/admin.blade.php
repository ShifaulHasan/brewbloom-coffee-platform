<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Admin') | {{ config('app.name') }}</title>
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E☕%3C/text%3E%3C/svg%3E">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ side: false }" @keydown.escape.window="side = false">
    @php
        $adminLinks = [
            ['Dashboard', 'admin.dashboard', 'ph-house', 'admin.dashboard'],
            ['Live orders', 'admin.orders.index', 'ph-receipt', 'admin.orders.*'],
            ['Menu items', 'admin.products.index', 'ph-coffee', 'admin.products.*'],
            ['Categories', 'admin.categories.index', 'ph-storefront', 'admin.categories.*'],
            ['Banners', 'admin.banners.index', 'ph-sliders-horizontal', 'admin.banners.*'],
            ['Tables', 'admin.tables.index', 'ph-armchair', 'admin.tables.*'],
            ['Reservations', 'admin.reservations.index', 'ph-clock', 'admin.reservations.*'],
        ];
    @endphp

    <div class="min-h-screen md:flex">
        {{-- Mobile top bar --}}
        <header class="flex items-center justify-between gap-4 bg-ink-700 p-3 md:hidden">
            <p class="title-3 flex items-center gap-2">
                <i class="ph ph-coffee text-xl text-brand-400" aria-hidden="true"></i>
                {{ config('app.name') }} admin
            </p>
            <button type="button" class="icon-btn" @click="side = !side" :aria-expanded="side" aria-label="Toggle admin menu">
                <i class="ph ph-list" aria-hidden="true"></i>
            </button>
        </header>

        {{-- Mobile backdrop --}}
        <div class="fixed inset-0 z-30 bg-black/70 transition-[opacity,visibility] duration-500 ease-weighted md:hidden"
             :class="side ? 'visible opacity-100' : 'invisible opacity-0'" @click="side = false" aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-40 flex w-full max-w-xs flex-col gap-6 bg-ink-700 p-4 transition-transform duration-500 ease-weighted md:sticky md:top-0 md:h-screen md:w-1/4 md:shrink-0 md:translate-x-0"
               :class="side ? 'translate-x-0' : '-translate-x-full'">
            <p class="title-2 hidden items-center gap-2 px-2 md:flex">
                <i class="ph ph-coffee text-xl text-brand-400" aria-hidden="true"></i>
                {{ config('app.name') }} admin
            </p>

            <nav aria-label="Admin" class="flex flex-1 flex-col gap-1">
                @foreach ($adminLinks as [$label, $route, $icon, $pattern])
                    <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
                       class="body-5 flex items-center gap-3 rounded-lg px-3 py-2 transition-colors duration-300 ease-weighted {{ request()->routeIs($pattern) ? 'bg-brand-500 text-ink-900' : 'text-white/70 hover:bg-ink-500 hover:text-white' }}">
                        <i class="ph {{ $icon }} text-xl" aria-hidden="true"></i>
                        {{ $label }}
                    </a>
                @endforeach

                <a href="{{ route('home') }}" class="body-5 mt-4 flex items-center gap-3 rounded-lg px-3 py-2 text-white/70 transition-colors duration-300 ease-weighted hover:bg-ink-500 hover:text-white">
                    <i class="ph ph-arrow-right text-xl" aria-hidden="true"></i>
                    View the shop
                </a>
            </nav>

            <div class="flex flex-col gap-2 rounded-xl border border-white/10 bg-ink-600 p-3">
                <p class="title-4">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary button-sm w-full">
                        <i class="ph ph-sign-out" aria-hidden="true"></i>
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <main class="min-w-0 flex-1 p-4 md:p-8">
            @if (session('status'))
                <p role="status" class="body-5 mb-6 flex items-center gap-2 rounded-lg border border-brand-500/60 bg-ink-700 px-3 py-2">
                    <i class="ph ph-check-circle text-xl text-brand-400" aria-hidden="true"></i>
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->any())
                <p role="alert" class="body-5 mb-6 flex items-center gap-2 rounded-lg border border-red-400 bg-ink-700 px-3 py-2">
                    <i class="ph ph-warning-circle text-xl text-red-300" aria-hidden="true"></i>
                    {{ $errors->first('category') ?: 'Please fix the highlighted fields and try again.' }}
                </p>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
