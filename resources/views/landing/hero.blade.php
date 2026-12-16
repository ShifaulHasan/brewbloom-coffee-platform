<section id="hero" class="relative flex min-h-screen items-center px-4 pb-12 pt-24 md:px-8" aria-label="Welcome">
    <div class="mx-auto grid w-full max-w-6xl items-center gap-12 md:grid-cols-2">

        <div class="flex flex-col gap-6" x-data="heroSlider({{ $slides->count() }})">
            <div class="grid">
                @foreach ($slides as $slide)
                    @php $tag = $loop->first ? 'h1' : 'p'; @endphp
                    <div class="col-start-1 row-start-1 flex flex-col gap-6 transition-opacity duration-500 ease-weighted"
                         :class="i === {{ $loop->index }} ? 'opacity-100' : 'pointer-events-none opacity-0'"
                         :aria-hidden="i !== {{ $loop->index }}">
                        <{{ $tag }} class="heading-3 md:heading-2 lg:heading-1 heading-gradient max-w-hero">{{ $slide['title'] }}</{{ $tag }}>
                        <p class="body-3 max-w-hero text-white/70">{{ $slide['subtitle'] }}</p>
                        <div>
                            <a href="{{ $slide['url'] }}" class="btn-primary button-md"
                               :tabindex="i === {{ $loop->index }} ? 0 : -1">
                                {{ $slide['text'] }}
                                <i class="ph ph-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($slides->count() > 1)
                <div class="flex items-center" role="group" aria-label="Choose a banner">
                    @foreach ($slides as $slide)
                        <button type="button" @click="go({{ $loop->index }})" class="p-2"
                                aria-label="Show banner {{ $loop->iteration }}">
                            <span class="block h-1 w-6 rounded-full bg-brand-500 transition-opacity duration-300 ease-weighted"
                                  :class="i === {{ $loop->index }} ? 'opacity-100' : 'opacity-30'"></span>
                        </button>
                    @endforeach
                </div>
            @endif

            @if ($rating)
                <p class="body-5 flex items-center gap-2 text-white/70">
                    <span class="flex gap-1" aria-hidden="true">
                        @for ($s = 1; $s <= 5; $s++)
                            <i class="ph-fill ph-star {{ $s <= round($rating['average']) ? 'text-brand-400' : 'text-white/20' }}"></i>
                        @endfor
                    </span>
                    {{ number_format($rating['average'], 1) }} average from {{ $rating['count'] }} guest reviews
                </p>
            @endif
        </div>

        <div class="flex flex-col items-center gap-2">
            <div id="pour-wrap" class="w-full">
                <svg id="pour-scene" viewBox="0 0 480 480" class="mx-auto w-full max-w-md" role="img"
                     aria-label="A kettle pours coffee into a cup as you scroll down the page">
                    <defs>
                        <clipPath id="cupClip">
                            <path d="M200 300 L360 300 L340 410 Q338 424 324 424 L236 424 Q222 424 220 410 Z"/>
                        </clipPath>
                    </defs>

                    <circle cx="260" cy="280" r="170" fill="#181818"/>
                    <circle cx="260" cy="280" r="130" fill="none" stroke="#272727" stroke-width="2"/>

                    <g id="beans">
                        @foreach ([[60, 330, -25, 0], [430, 150, 30, 0.6], [445, 280, -10, 1.2], [90, 400, 40, 1.8], [380, 60, 15, 2.4], [210, 30, -35, 3]] as [$bx, $by, $rot, $delay])
                            <g transform="translate({{ $bx }} {{ $by }}) rotate({{ $rot }})">
                                <g class="bean" style="--d: {{ $delay }}s">
                                    <ellipse rx="11" ry="7" fill="{{ $loop->even ? '#8B5A2B' : '#6B3F1F' }}"/>
                                    <path d="M-9 0 Q0 -3 9 0" fill="none" stroke="#3B2412" stroke-width="1.5"/>
                                </g>
                            </g>
                        @endforeach
                    </g>

                    <ellipse cx="280" cy="432" rx="116" ry="10" fill="#272727"/>
                    <ellipse cx="280" cy="428" rx="100" ry="7" fill="#313131"/>

                    <path d="M200 300 L360 300 L340 410 Q338 424 324 424 L236 424 Q222 424 220 410 Z" fill="#1F1F1F"/>

                    <rect id="stream" x="277.5" y="143" width="5" height="281" rx="2.5" fill="#8B5A2B"/>

                    <g clip-path="url(#cupClip)">
                        <rect id="liquid" x="200" y="300" width="160" height="124" fill="#6B3F1F"/>
                    </g>

                    <path d="M358 322 C410 322 410 392 342 392" fill="none" stroke="#313131" stroke-width="10" stroke-linecap="round"/>
                    <path d="M200 300 L360 300 L340 410 Q338 424 324 424 L236 424 Q222 424 220 410 Z" fill="none" stroke="#4A4A4A" stroke-width="3"/>

                    <g id="steam" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path class="steam-path" d="M250 284 C240 268 262 254 250 238"/>
                        <path class="steam-path" d="M280 284 C270 268 292 254 280 238"/>
                        <path class="steam-path" d="M310 284 C300 268 322 254 310 238"/>
                    </g>

                    <g id="kettle">
                        <path d="M100 100 C60 100 60 150 102 150" fill="none" stroke="#313131" stroke-width="10" stroke-linecap="round"/>
                        <path d="M212 148 C245 140 260 110 278 90" fill="none" stroke="#272727" stroke-width="12" stroke-linecap="round"/>
                        <rect x="100" y="80" width="120" height="90" rx="28" fill="#272727" stroke="#313131" stroke-width="3"/>
                        <rect x="100" y="118" width="120" height="8" fill="#C8884A"/>
                        <rect x="130" y="68" width="60" height="14" rx="6" fill="#313131"/>
                        <circle cx="160" cy="62" r="6" fill="#C8884A"/>
                    </g>
                </svg>
            </div>

            <p id="scroll-hint" class="caption-2 flex items-center gap-2 text-white/60">
                <i class="ph ph-arrow-down" aria-hidden="true"></i>
                Scroll to pour
            </p>
        </div>
    </div>
</section>
