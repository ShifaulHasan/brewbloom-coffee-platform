@php $home = route('home'); @endphp

<footer class="bg-ink-700 px-4 py-16 md:px-8">
    <div class="mx-auto grid max-w-6xl gap-12 md:grid-cols-4">
        <div class="flex flex-col gap-3 md:col-span-2">
            <p class="title-2 flex items-center gap-2">
                <i class="ph ph-coffee text-xl text-brand-400" aria-hidden="true"></i>
                {{ config('app.name') }}
            </p>
            <p class="body-6 max-w-hero text-white/60">
                Coffee brewed to order, tables you can check before you leave home, and points on every cup.
            </p>
            <div class="flex flex-col gap-1 pt-2">
                <p class="body-5">@{{address}}</p>
                <p class="body-5">@{{opening_hours}}</p>
            </div>
        </div>

        <nav aria-label="Footer" class="flex flex-col gap-2">
            <p class="title-4 text-white/60">Explore</p>
            <a href="{{ $home }}#menu" class="body-5 hover:text-brand-400">Menu</a>
            <a href="{{ $home }}#live" class="body-5 hover:text-brand-400">Pickup board</a>
            <a href="{{ $home }}#reservations" class="body-5 hover:text-brand-400">Live tables</a>
            <a href="{{ $home }}#faq" class="body-5 hover:text-brand-400">FAQ</a>
        </nav>

        <nav aria-label="Legal" class="flex flex-col gap-2">
            <p class="title-4 text-white/60">Legal</p>
            <a href="{{ route('privacy') }}" class="body-5 hover:text-brand-400">Privacy policy</a>
            <a href="{{ route('terms') }}" class="body-5 hover:text-brand-400">Terms of service</a>
        </nav>
    </div>

    <div class="mx-auto mt-12 flex max-w-6xl flex-col gap-2 text-white/40 md:flex-row md:items-center md:justify-between">
        <p class="caption-2">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        <p class="caption-2 flex items-center gap-2">
            Developed by
            <a href="https://github.com/ShifaulHasan" target="_blank" rel="noopener"
               class="body-5 inline-flex items-center gap-1 text-white/70 transition-colors duration-300 ease-weighted hover:text-brand-400">
                <i class="ph ph-github-logo" aria-hidden="true"></i>
                Md. Shifaul Hasan
            </a>
        </p>
    </div>
</footer>