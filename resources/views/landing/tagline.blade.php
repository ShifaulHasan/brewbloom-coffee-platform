@php
    $tagline = 'Every cup is brewed after you order it. Choose your size, your milk and your sweetness, and we pour it fresh while you wait.';
@endphp

<section id="tagline" class="px-4 py-24 md:px-8" aria-label="Our promise">
    <p id="tagline-text" class="heading-3 md:heading-2 mx-auto max-w-hero">
        @foreach (explode(' ', $tagline) as $word)
            <span data-word class="tagline-word">{{ $word }}</span>
        @endforeach
    </p>
</section>