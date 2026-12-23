<div x-data @keydown.escape.window="$store.cart.hide()">
    <div class="fixed inset-0 z-50 bg-black/70 transition-[opacity,visibility] duration-500 ease-weighted"
         :class="$store.cart.isOpen ? 'visible opacity-100' : 'invisible opacity-0'"
         @click="$store.cart.hide()" aria-hidden="true"></div>

    <aside class="fixed inset-y-0 right-0 z-50 flex w-full max-w-md flex-col gap-4 bg-ink-700 p-4 transition-transform duration-500 ease-weighted"
           :class="$store.cart.isOpen ? 'translate-x-0' : 'translate-x-full'"
           role="dialog" aria-modal="true" aria-labelledby="cart-title"
           :inert="!$store.cart.isOpen">

        <div class="flex items-center justify-between">
            <h2 id="cart-title" class="heading-6">Your order</h2>
            <button type="button" class="icon-btn" @click="$store.cart.hide()" aria-label="Close cart">
                <i class="ph ph-x" aria-hidden="true"></i>
            </button>
        </div>

        <p x-show="$store.cart.error" x-text="$store.cart.error" x-cloak role="alert"
           class="body-6 rounded-lg border border-white/10 bg-ink-500 px-3 py-2"></p>

        <div class="flex-1 overflow-y-auto">
            {{-- Loading: skeleton --}}
            <div x-show="!$store.cart.ready" class="flex flex-col gap-2">
                <div class="h-16 animate-pulse rounded-xl bg-ink-500"></div>
                <div class="h-16 animate-pulse rounded-xl bg-ink-500"></div>
            </div>

            {{-- Empty state --}}
            <div x-show="$store.cart.ready && $store.cart.items.length === 0" x-cloak
                 class="flex h-full flex-col items-center justify-center gap-4 text-center">
                <i class="ph ph-shopping-bag text-6xl text-white/30" aria-hidden="true"></i>
                <p class="title-2">Your cart is empty</p>
                <p class="body-6 max-w-hero text-white/60">Pick a coffee from the menu and it will show up here.</p>
                <a href="{{ route('home') }}#menu" class="btn-primary" @click="$store.cart.hide()">See the menu</a>
            </div>

            {{-- Items --}}
            <ul class="flex flex-col gap-2">
                <template x-for="item in $store.cart.items" :key="item.key">
                    <li class="flex items-center gap-3 rounded-xl border border-white/10 bg-ink-600 p-2">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded bg-ink-500">
                            <template x-if="item.image">
                                <img :src="item.image" :alt="item.name" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!item.image">
                                <i class="ph ph-coffee text-xl text-brand-500" aria-hidden="true"></i>
                            </template>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="title-4 truncate" x-text="item.name"></p>
                            <p class="caption-2 text-white/60"
                               x-show="item.size"
                               x-text="[item.size, item.milk, item.sugar ? item.sugar + ' sugar' : null].filter(Boolean).join(', ')"></p>
                            <p class="body-5 text-brand-400" x-text="$store.cart.money(item.line_total)"></p>
                        </div>

                        <div class="flex items-center gap-1">
                            <button type="button" class="icon-btn-sm" :disabled="$store.cart.busy"
                                    @click="$store.cart.setQty(item.key, item.quantity - 1)"
                                    :aria-label="'Decrease quantity of ' + item.name">
                                <i class="ph ph-minus" aria-hidden="true"></i>
                            </button>
                            <span class="body-5 w-6 text-center" x-text="item.quantity"></span>
                            <button type="button" class="icon-btn-sm"
                                    :disabled="$store.cart.busy || item.quantity >= 10"
                                    @click="$store.cart.setQty(item.key, item.quantity + 1)"
                                    :aria-label="'Increase quantity of ' + item.name">
                                <i class="ph ph-plus" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="icon-btn-sm" :disabled="$store.cart.busy"
                                    @click="$store.cart.remove(item.key)"
                                    :aria-label="'Remove ' + item.name">
                                <i class="ph ph-trash" aria-hidden="true"></i>
                            </button>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <div class="flex flex-col gap-3 rounded-xl border border-white/10 bg-ink-600 p-4" x-show="$store.cart.items.length > 0" x-cloak>
            <div class="flex items-center justify-between">
                <span class="body-2">Subtotal</span>
                <span class="title-2" x-text="$store.cart.money($store.cart.subtotal)"></span>
            </div>
            <a href="{{ route('checkout.show') }}" class="btn-primary w-full"
               :class="$store.cart.hasSoldOut && 'pointer-events-none opacity-50'"
               :aria-disabled="$store.cart.hasSoldOut">
                Checkout
            </a>
            <p class="caption-2 text-white/60" x-show="$store.cart.hasSoldOut">Remove the sold out items to continue.</p>
            @guest
                <p class="caption-2 text-white/60">You will be asked to sign in before you pay.</p>
            @endguest
        </div>
    </aside>
</div>
