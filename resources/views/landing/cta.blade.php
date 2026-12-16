@php $cta = $slides->first(); @endphp

<section class="px-4 py-24 md:px-8" data-reveal aria-labelledby="cta-heading">
    <div class="mx-auto flex max-w-6xl flex-col items-center gap-6 rounded-2xl border border-white/10 bg-ink-700 px-4 py-16 text-center">
        <h2 id="cta-heading" class="heading-5 md:heading-4 max-w-hero">Your next cup is a few taps away</h2>
        <p class="body-3 max-w-hero text-white/70">
            No account needed to browse. Choose your coffee, make it yours and we will have it ready.
        </p>
        <a href="{{ $cta['url'] }}" class="btn-primary button-md">
            {{ $cta['text'] }}
            <i class="ph ph-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</section>