<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description')">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:image" content="{{ asset('images/og-cover.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E☕%3C/text%3E%3C/svg%3E">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <div id="scroll-progress" class="fixed inset-x-0 top-0 z-50 h-1 bg-brand-500" aria-hidden="true"></div>

    <a href="#main" class="sr-only body-5 rounded-lg bg-brand-500 px-3 py-2 text-ink-900 focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50">
        Skip to content
    </a>

    @include('partials.nav')
    @include('partials.flash')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.cart-drawer')
    @include('partials.toast')
    @if (auth()->user()?->isAdmin())
        <div class="fixed bottom-4 left-4 z-40 flex max-w-xs items-center gap-2 rounded-xl border border-white/10 bg-ink-700 px-3 py-2">
            <i class="ph ph-shield-check text-xl text-brand-400" aria-hidden="true"></i>
            <p class="caption-2 text-white/70">Admin view. Ordering is turned off for admin accounts.</p>
            <a href="{{ route('admin.dashboard') }}" class="button-sm shrink-0 text-brand-400 hover:underline">Open dashboard</a>
        </div>
    @endif
    @stack('modals')
</body>
</html>
