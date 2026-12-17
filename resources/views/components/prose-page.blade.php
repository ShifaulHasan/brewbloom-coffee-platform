@props(['title', 'updated' => 'December 2026'])

<section class="px-4 pb-24 pt-32 md:px-8">
    <article class="mx-auto flex max-w-3xl flex-col gap-8">
        <header class="flex flex-col gap-2">
            <h1 class="heading-5 md:heading-4">{{ $title }}</h1>
            <p class="caption-2 text-white/60">Last updated {{ $updated }}</p>
        </header>

        <div class="flex flex-col gap-6 [&_h2]:title-1 [&_p]:body-3 [&_p]:text-white/70 [&_ul]:flex [&_ul]:flex-col [&_ul]:gap-2 [&_li]:body-3 [&_li]:text-white/70">
            {{ $slot }}
        </div>
    </article>
</section>