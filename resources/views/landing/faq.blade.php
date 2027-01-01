@php
    $faqs = [
        ['How do I customize my coffee?', 'Press Customize on any coffee, then choose a size, a milk type and a sugar level. The preview and the price update as you choose.'],
        ['Does the price change with size and milk?', 'Yes. Each option shows its extra price next to its name, and the total is shown before you add the cup to your cart.'],
        ['How do loyalty points work?', 'You earn 1 point for every ৳10 on a completed order. Your balance is saved to your account.'],
        ['How will I know my order is ready?', 'Your order moves from pending to brewing to ready. You can follow each step on your order page.'],
        ['Can I reserve a table?', 'Yes. Pick a free table, a date and a two hour slot. A table that is already booked for that slot cannot be reserved twice.'],
        ['How does the live table board work?', 'It shows which tables are free at this moment and refreshes every 30 seconds, so you can check before you leave home.'],
        ['How do I pay online?', 'You can pay online through the SSLCommerz sandbox, or through a built in demo gateway that simulates it. Either way, no real money moves.'],
    ];
@endphp

<section id="faq" class="px-4 py-24 md:px-8" data-reveal aria-labelledby="faq-heading">
    <div class="mx-auto flex max-w-3xl flex-col gap-8">
        <div class="flex flex-col gap-2">
            <p class="caption-3 text-brand-400">FAQ</p>
            <h2 id="faq-heading" class="heading-5 md:heading-4">Questions guests ask</h2>
        </div>

        <div class="flex flex-col gap-2">
            @foreach ($faqs as [$question, $answer])
                <details class="group rounded-xl border border-white/10 bg-ink-700 p-4">
                    <summary class="title-3 flex cursor-pointer list-none items-center justify-between gap-4">
                        {{ $question }}
                        <i class="ph ph-caret-down shrink-0 transition-transform duration-500 ease-weighted group-open:rotate-180" aria-hidden="true"></i>
                    </summary>
                    <p class="body-3 mt-3 text-white/70">{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($faqs)->map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
    ])->all(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
</script>
