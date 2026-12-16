<section id="menu" class="px-4 py-24 md:px-8" data-reveal x-data="menuBrowser(@js($catalog))">
    <div class="mx-auto flex max-w-6xl flex-col gap-16">

        {{-- Today’s special --}}
        <div class="flex flex-col gap-6" aria-labelledby="special-heading">
            <div class="flex flex-col gap-2">
                <p class="caption-3 text-brand-400">Picked for today</p>
                <h2 id="special-heading" class="heading-5 md:heading-4">Today’s special</h2>
            </div>

            @if (count($special) === 0)
                <div class="flex flex-col items-center gap-2 rounded-2xl border border-white/10 bg-ink-700 px-4 py-12 text-center">
                    <i class="ph ph-coffee text-6xl text-white/30" aria-hidden="true"></i>
                    <p class="title-2">No special today</p>
                    <p class="body-6 max-w-hero text-white/60">Browse the full menu below, or check back tomorrow.</p>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($special as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Full menu --}}
        <div class="flex flex-col gap-6" aria-labelledby="menu-heading">
            <div class="flex flex-col gap-2">
                <p class="caption-3 text-brand-400">Menu</p>
                <h2 id="menu-heading" class="heading-5 md:heading-4">Choose your cup</h2>
            </div>

            @if (count($catalog) === 0)
                <div class="flex flex-col items-center gap-2 rounded-2xl border border-white/10 bg-ink-700 px-4 py-12 text-center">
                    <i class="ph ph-coffee text-6xl text-white/30" aria-hidden="true"></i>
                    <p class="title-2">The menu is being updated</p>
                    <p class="body-6 max-w-hero text-white/60">Please check back in a few minutes.</p>
                </div>
            @else
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter the menu by category">
                        <button type="button" @click="filter = 'all'" :aria-pressed="filter === 'all'"
                                class="button-sm rounded-lg border px-3 py-2 transition-[transform,background-color] duration-300 ease-weighted active:scale-[0.98]"
                                :class="filter === 'all' ? 'border-brand-500 bg-brand-500 text-ink-900' : 'border-white/10 text-white/80 hover:bg-ink-500'">
                            All
                        </button>
                        @foreach ($categories as $category)
                            <button type="button" @click="filter = '{{ $category->slug }}'" :aria-pressed="filter === '{{ $category->slug }}'"
                                    class="button-sm rounded-lg border px-3 py-2 transition-[transform,background-color] duration-300 ease-weighted active:scale-[0.98]"
                                    :class="filter === '{{ $category->slug }}' ? 'border-brand-500 bg-brand-500 text-ink-900' : 'border-white/10 text-white/80 hover:bg-ink-500'">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>

                    <div>
                        <label for="menu-search" class="sr-only">Search the menu</label>
                        <div class="flex items-center gap-2 rounded-lg border border-white/10 bg-ink-700 px-3 py-2 transition-colors duration-300 ease-weighted focus-within:border-brand-500 md:w-80">
                            <i class="ph ph-magnifying-glass text-xl text-white/50" aria-hidden="true"></i>
                            <input id="menu-search" type="search" x-model="query" placeholder="Search coffee or pastries"
                                   autocomplete="off"
                                   class="body-5 w-full border-0 bg-transparent p-0 text-white placeholder-white/40 focus:ring-0 focus-visible:outline-none">
                        </div>
                    </div>
                </div>

                <p class="caption-2 text-white/60" aria-live="polite">
                    Showing <span x-text="count"></span> of {{ count($catalog) }} items
                </p>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($catalog as $product)
                        <div x-show="visible({{ $product['id'] }})"
                             x-transition:enter="transition duration-500 ease-weighted"
                             x-transition:enter-start="translate-y-2 opacity-0"
                             x-transition:enter-end="translate-y-0 opacity-100">
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>

                {{-- Kichu na pele --}}
                <div x-show="count === 0" x-cloak
                     class="flex flex-col items-center gap-3 rounded-2xl border border-white/10 bg-ink-700 px-4 py-12 text-center">
                    <i class="ph ph-magnifying-glass text-6xl text-white/30" aria-hidden="true"></i>
                    <p class="title-2">Nothing matches your search</p>
                    <p class="body-6 max-w-hero text-white/60">Try a different word or clear the filters.</p>
                    <button type="button" class="btn-secondary" @click="reset()">Clear filters</button>
                </div>
            @endif
        </div>
    </div>
</section>