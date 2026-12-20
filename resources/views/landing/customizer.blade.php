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
                        <svg viewBox="0 0 200 150" class="w-full max-w-xs" role="img"
                             :aria-label="'Preview of your ' + product.name">
                            <defs>
                                <clipPath id="previewGlass">
                                    <path d="M64 36 L136 36 L128 120 Q127 126 121 126 L79 126 Q73 126 72 120 Z"/>
                                </clipPath>
                            </defs>
                            <circle cx="100" cy="78" r="60" fill="#2F2F2F"/>

                            {{-- Hot coffee mug --}}
                            <g x-show="product.art.kind === 'cup'">
                                <ellipse cx="100" cy="126" rx="66" ry="9" fill="#3A3A3A"/>
                                <ellipse cx="100" cy="123" rx="54" ry="6" fill="#454545"/>
                                <g class="art-float">
                                    <path d="M148 74 C180 74 180 104 142 104" fill="none" stroke="#EDE6DA" stroke-width="8" stroke-linecap="round"/>
                                    <path d="M52 64 L148 64 L138 110 Q136 122 124 122 L76 122 Q64 122 62 110 Z" fill="#EDE6DA"/>
                                    <path d="M138 64 L148 64 L138 110 Q136 122 124 122 L118 122 Q130 118 132 108 Z" fill="#D9D0C0"/>
                                    <ellipse cx="100" cy="64" rx="48" ry="9" fill="#F6F1E8"/>
                                    <ellipse cx="100" cy="65" rx="42" ry="6.5" :fill="liquidColor"
                                             style="transition: fill 300ms cubic-bezier(0.22, 1, 0.36, 1)"/>
                                    <ellipse x-show="product.art.topping === 'foam'" cx="100" cy="65" rx="30" ry="4.5" fill="#F1E3CC"/>
                                </g>
                                <g fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                                    <path class="art-steam" d="M84 50 C76 40 92 34 84 22"/>
                                    <path class="art-steam" style="--d:.8s" d="M100 48 C92 38 108 32 100 18"/>
                                    <path class="art-steam" style="--d:1.6s" d="M116 50 C108 40 124 34 116 22"/>
                                </g>
                            </g>

                            {{-- Iced glass --}}
                            <g x-show="product.art.kind === 'glass'">
                                <ellipse cx="100" cy="128" rx="46" ry="6" fill="#3A3A3A"/>
                                <path d="M64 36 L136 36 L128 120 Q127 126 121 126 L79 126 Q73 126 72 120 Z" fill="#FFFFFF" opacity=".07"/>
                                <g clip-path="url(#previewGlass)">
                                    <rect x="60" y="56" width="80" height="72" :fill="liquidColor"
                                          style="transition: fill 300ms cubic-bezier(0.22, 1, 0.36, 1)"/>
                                    <rect x-show="product.art.layer" x="60" y="56" width="80" height="24" :fill="product.art.layer || 'none'"/>
                                    <g transform="translate(80 66) rotate(-12)">
                                        <rect class="art-bob" x="-9" y="-9" width="18" height="18" rx="4" fill="#FFFFFF" fill-opacity=".3" stroke="#FFFFFF" stroke-opacity=".5" stroke-width="1.5"/>
                                    </g>
                                    <g transform="translate(104 78) rotate(14)">
                                        <rect class="art-bob" style="--d:.8s" x="-9" y="-9" width="18" height="18" rx="4" fill="#FFFFFF" fill-opacity=".3" stroke="#FFFFFF" stroke-opacity=".5" stroke-width="1.5"/>
                                    </g>
                                    <g transform="translate(88 96) rotate(-6)">
                                        <rect class="art-bob" style="--d:1.6s" x="-9" y="-9" width="18" height="18" rx="4" fill="#FFFFFF" fill-opacity=".3" stroke="#FFFFFF" stroke-opacity=".5" stroke-width="1.5"/>
                                    </g>
                                </g>
                                <path d="M114 12 L100 108" stroke="#C8884A" stroke-width="5" stroke-linecap="round"/>
                                <path d="M64 36 L136 36 L128 120 Q127 126 121 126 L79 126 Q73 126 72 120 Z" fill="none" stroke="#7A7A7A" stroke-width="3" stroke-linejoin="round"/>
                                <ellipse class="art-drop" cx="126" cy="64" rx="2" ry="3" fill="#FFFFFF"/>
                                <ellipse class="art-drop" style="--d:1.4s" cx="120" cy="82" rx="1.6" ry="2.6" fill="#FFFFFF"/>
                            </g>

                            {{-- Sugar cube (SVG-r bhetor x-for chole na, tai sthir 3ta) --}}
                            <rect x-show="cubes.length > 0" x="14" y="112" width="14" height="12" rx="2" fill="#FFFFFF"/>
                            <rect x-show="cubes.length > 1" x="14" y="98" width="14" height="12" rx="2" fill="#FFFFFF"/>
                            <rect x-show="cubes.length > 2" x="14" y="84" width="14" height="12" rx="2" fill="#FFFFFF"/>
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