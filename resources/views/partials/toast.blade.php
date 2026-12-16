<div x-data class="pointer-events-none fixed inset-x-0 bottom-4 z-50 flex justify-center px-4" aria-live="polite">
    <div class="pointer-events-auto flex items-center gap-3 rounded-xl border border-white/10 bg-ink-600 p-3 transition-[opacity,transform,visibility] duration-500 ease-weighted"
         :class="$store.toast.visible ? 'visible translate-y-0 opacity-100' : 'invisible translate-y-8 opacity-0'">
        <i class="ph ph-check-circle text-xl text-brand-400" aria-hidden="true"></i>
        <p class="body-5" x-text="$store.toast.message"></p>
        <button type="button" class="button-sm rounded-lg px-3 py-2 text-brand-400 transition-colors duration-300 ease-weighted hover:bg-ink-500"
                @click="$store.toast.hide(); $store.cart.show()">
            View cart
        </button>
    </div>
</div>