<section id="reservations" class="px-4 py-24 md:px-8" data-reveal aria-labelledby="tables-heading"
         x-data="tableBoard(@js($tables), '{{ route('tables.availability') }}')">
    <div class="mx-auto flex max-w-6xl flex-col gap-8">
        <div class="flex flex-col gap-2">
            <p class="caption-3 text-brand-400">Live tables</p>
            <h2 id="tables-heading" class="heading-5 md:heading-4">
                <span x-text="data.free"></span> of <span x-text="data.total"></span> tables free right now
            </h2>
            <p class="caption-2 text-white/60" aria-live="polite">
                Updated <span x-text="data.updated_at"></span>. This board refreshes every 30 seconds.
            </p>
            @unless (auth()->user()?->isAdmin())
                <div class="pt-2">
                    <a href="{{ route('reservations.create') }}" class="btn-primary button-md">
                        <i class="ph ph-armchair" aria-hidden="true"></i>
                        Reserve a table
                    </a>
                </div>
            @endunless
        </div>

        <p x-show="error" x-text="error" x-cloak role="alert"
           class="body-6 rounded-lg border border-white/10 bg-ink-500 px-3 py-2"></p>

        <div x-show="data.total === 0" x-cloak
             class="flex flex-col items-center gap-2 rounded-2xl border border-white/10 bg-ink-700 px-4 py-12 text-center">
            <i class="ph ph-armchair text-6xl text-white/30" aria-hidden="true"></i>
            <p class="title-2">No tables are set up yet</p>
            <p class="body-6 text-white/60">Once the team adds tables, you will see them here.</p>
        </div>

        <ul class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <template x-for="t in data.tables" :key="t.id">
                <li class="flex flex-col gap-2 rounded-xl border p-3"
                    :class="t.is_free ? 'border-brand-500/60 bg-ink-700' : 'border-white/10 bg-ink-600 opacity-70'">
                    <p class="title-4" x-text="t.name"></p>
                    <p class="caption-2 flex items-center gap-1 text-white/60">
                        <i class="ph ph-users" aria-hidden="true"></i>
                        <span x-text="t.capacity + ' seats'"></span>
                    </p>
                    <p class="caption-3 flex items-center gap-1" :class="t.is_free ? 'text-brand-400' : 'text-white/50'">
                        <i class="ph" :class="t.is_free ? 'ph-check-circle' : 'ph-clock'" aria-hidden="true"></i>
                        <span x-text="t.is_free ? 'Free' : 'Taken'"></span>
                    </p>
                </li>
            </template>
        </ul>
    </div>
</section>
