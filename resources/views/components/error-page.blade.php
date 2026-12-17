@props(['code', 'title', 'message'])

<section class="flex min-h-screen items-center justify-center px-4 pb-16 pt-24 text-center">
    <div class="flex max-w-hero flex-col items-center gap-6">
        <i class="ph ph-coffee text-6xl text-brand-500" aria-hidden="true"></i>
        <p class="caption-3 text-brand-400">Error {{ $code }}</p>
        <h1 class="heading-4 md:heading-3">{{ $title }}</h1>
        <p class="body-3 text-white/70">{{ $message }}</p>
        <a href="{{ route('home') }}" class="btn-primary button-md">Back to the home page</a>
    </div>
</section>