@php
    $benefits = [
        ['ph-timer', 'Brewed after you order', 'Your cup is made when you place the order, so it reaches the counter hot.'],
        ['ph-sliders-horizontal', 'Your cup, your way', 'Pick size, milk and sugar level. The price updates before you add it to the cart.'],
        ['ph-medal', 'Points on every order', 'Earn 1 point for every ৳10 you spend and watch your balance grow.'],
        ['ph-armchair', 'A seat when you arrive', 'See which tables are free right now and reserve one in advance.'],
    ];

    $steps = [
        ['Pick a coffee', 'Browse hot coffee, cold brew and pastries, or start from today’s special.'],
        ['Make it yours', 'Choose size, milk and sugar level and see the price change as you go.'],
        ['Collect it hot', 'Follow your order from pending to brewing to ready, then pick it up.'],
    ];
@endphp

<section class="px-4 py-24 md:px-8" data-reveal aria-labelledby="benefits-heading">
    <div class="mx-auto flex max-w-6xl flex-col gap-12">
        <div class="flex flex-col gap-2">
            <p class="caption-3 text-brand-400">Why guests come back</p>
            <h2 id="benefits-heading" class="heading-5 md:heading-4 max-w-hero">A better coffee run, from the first tap</h2>
        </div>

        <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($benefits as [$icon, $title, $text])
                <li class="group flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6 transition-[transform,border-color] duration-500 ease-weighted hover:-translate-y-1 hover:border-brand-500/60">
                    <i class="ph {{ $icon }} text-3xl text-brand-400 transition-transform duration-500 ease-weighted group-hover:scale-110" aria-hidden="true"></i>
                    <h3 class="title-2">{{ $title }}</h3>
                    <p class="body-6 text-white/60">{{ $text }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section id="how" class="px-4 py-24 md:px-8" data-reveal aria-labelledby="how-heading">
    <div class="mx-auto flex max-w-6xl flex-col gap-12">
        <div class="flex flex-col gap-2">
            <p class="caption-3 text-brand-400">How it works</p>
            <h2 id="how-heading" class="heading-5 md:heading-4">Three steps to your cup</h2>
        </div>

        <ol class="grid gap-4 md:grid-cols-3">
            @foreach ($steps as $index => [$title, $text])
                <li class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <span class="heading-5 text-brand-400">{{ $index + 1 }}</span>
                    <h3 class="title-2">{{ $title }}</h3>
                    <p class="body-6 text-white/60">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
