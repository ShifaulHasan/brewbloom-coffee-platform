<div x-data="customizer(@js($catalog), @js($options))"
     @open-customizer.window="openFor($event.detail.id)"
     @keydown.escape.window="close()">

    <div class="fixed inset-0 z-50 flex items-end justify-center p-2 transition-[opacity,visibility] duration-500 ease-weighted md:items-center md:p-4"
         :class="open ? 'visible opacity-100' : 'invisible opacity-0'"
         role="dialog" aria-modal="true" aria-labelledby="customizer-title" :inert="!open">

        <div class="absolute inset-0 bg-black/70" @click="close()" aria-hidden="true"></div>

        <template x-if="product">
            <div class="relative grid max-h-full w-full max-w-3xl gap-2 overflow-y-auto rounded-2xl border border-white/10 bg-ink-700 p-2 md:grid-cols-2">

                {{-- Live preview --}}
                <div class="flex flex-col items-center justify-center gap-4 rounded-lg bg-ink-600 p-6">
                    <div class="origin-bottom transition-transform duration-500 ease-weighted"
                         :style="`transform: scale(${cupScale})`">
                        <svg viewBox="0 0 200 200" class="w-full max-w-xs" role="img"
                             :aria-label="'Preview of your ' + product.name">
                            <defs>
                                <clipPath id="previewClip">
                                    <path d="M40 60 L150 60 L136 150 Q134 164 120 164 L70 164 Q56 164 54 150 Z"/>
                                </clipPath>
                            </defs>
                            <ellipse cx="95" cy="170" rx="70" ry="6" fill="#272727"/>
                            <path d="M40 60 L150 60 L136 150 Q134 164 120 164 L70 164 Q56 164 54 150 Z" fill="#1F1F1F"/>
                            <g clip-path="url(#previewClip)">
                                <rect x="40" y="74" width="110" height="92" :fill="liquidColor"
                                      style="transition: fill 300ms cubic-bezier(0.22, 1, 0.36, 1)"/>
                            </g>
                            <path d="M146 76 C186 76 186 130 134 130" fill="none" stroke="#313131" stroke-width="8" stroke-linecap="round"/>
                            <path d="M40 60 L150 60 L136 150 Q134 164 120 164 L70 164 Q56 164 54 150 Z" fill="none" stroke="#4A4A4A" stroke-width="3"/>
                            <template x-for="n in cubes" :key="n">
                                <rect x="14" :y="152 - n * 14" width="14" height="12" rx="2" fill="#FFFFFF"/>
                            </template>
                        </svg>
                    </div>

                    <div class="text-center">
                        <p class="caption-2 text-white/60" x-text="[current('size')?.name, current('milk')?.name, current('sugar')?.name ? current('sugar').name + ' sugar' : null].filter(Boolean).join(', ')"></p>
                        <p class="heading-5" x-text="money(unitPrice)"></p>
                    </div>
                </div>

                {{-- Options --}}
                <div class="flex flex-col gap-6 p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex flex-col gap-1">
                            <h2 id="customizer-title" class="heading-6" x-text="product.name"></h2>
                            <p class="body-6 text-white/60" x-text="product.description"></p>
                        </div>
                        <button type="button" class="icon-btn shrink-0" @click="close()" aria-label="Close customizer">
                            <i class="ph ph-x" aria-hidden="true"></i>
                        </button>
                    </div>

                    <template x-for="group in groups" :key="group.type">
                        <fieldset class="flex flex-col gap-2">
                            <legend class="title-4 mb-2 text-white/70" x-text="group.label"></legend>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="o in (options[group.type] || [])" :key="o.id">
                                    <button type="button" @click="select(group.type, o.id)"
                                            :aria-pressed="isSelected(group.type, o.id)"
                                            class="body-5 flex items-center gap-2 rounded-lg border px-3 py-2 transition-[transform,background-color] duration-300 ease-weighted active:scale-[0.98]"
                                            :class="isSelected(group.type, o.id) ? 'border-brand-500 bg-brand-500 text-ink-900' : 'border-white/10 text-white/80 hover:bg-ink-500'">
                                        <span x-text="o.name"></span>
                                        <span x-show="o.price_modifier > 0" class="caption-4 opacity-70" x-text="'+' + money(o.price_modifier)"></span>
                                    </button>
                                </template>
                            </div>
                        </fieldset>
                    </template>

                    <div class="flex items-center justify-between gap-4">
                        <span class="title-4 text-white/70">Quantity</span>
                        <div class="flex items-center gap-2">
                            <button type="button" class="icon-btn-sm" :disabled="qty <= 1" @click="qty--" aria-label="Decrease quantity">
                                <i class="ph ph-minus" aria-hidden="true"></i>
                            </button>
                            <span class="body-2 w-6 text-center" x-text="qty"></span>
                            <button type="button" class="icon-btn-sm" :disabled="qty >= 10" @click="qty++" aria-label="Increase quantity">
                                <i class="ph ph-plus" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <p x-show="error" x-text="error" x-cloak role="alert"
                       class="body-6 rounded-lg border border-white/10 bg-ink-500 px-3 py-2"></p>

                    <button type="button" class="btn-primary button-lg w-full" :disabled="adding" @click="add()">
                        <span x-text="adding ? 'Adding' : 'Add to cart'"></span>
                        <span x-show="!adding" x-text="money(total)"></span>
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>