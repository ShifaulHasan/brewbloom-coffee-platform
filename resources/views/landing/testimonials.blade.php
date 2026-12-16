@if ($testimonials->isNotEmpty())
    <section class="px-4 py-24 md:px-8" data-reveal aria-labelledby="reviews-heading">
        <div class="mx-auto flex max-w-6xl flex-col gap-12">
            <div class="flex flex-col gap-2">
                <p class="caption-3 text-brand-400">Guest reviews</p>
                <h2 id="reviews-heading" class="heading-5 md:heading-4">What our guests say</h2>
            </div>

            <ul class="grid gap-4 md:grid-cols-2">
                @foreach ($testimonials as $review)
                    <li class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6">
                        <p class="flex gap-1" role="img" aria-label="{{ $review->rating }} out of 5 stars">
                            @for ($s = 1; $s <= 5; $s++)
                                <i class="ph-fill ph-star {{ $s <= $review->rating ? 'text-brand-400' : 'text-white/20' }}" aria-hidden="true"></i>
                            @endfor
                        </p>
                        <blockquote class="body-3">{{ $review->quote }}</blockquote>
                        <p class="body-5">
                            {{ $review->name }}
                            @if ($review->title)
                                <span class="text-white/60">, {{ $review->title }}</span>
                            @endif
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif