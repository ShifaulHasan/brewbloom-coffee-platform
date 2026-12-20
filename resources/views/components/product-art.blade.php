@props(['art'])

@php
    $kind = $art['kind'] ?? 'cup';
    $uid = 'art' . \Illuminate\Support\Str::random(6);
    $tone = $art['tone'] ?? '#8B5A2B';
    $topping = $art['topping'] ?? 'plain';
    $layer = $art['layer'] ?? null;
    $slice = $art['slice'] ?? false;
    $sparkles = [[150, 46, 0], [52, 60, 1.2]];
@endphp

<svg viewBox="0 0 200 150" class="h-full w-full" aria-hidden="true" focusable="false">
    <circle cx="100" cy="78" r="60" fill="#2F2F2F"/>

    @switch($kind)

        {{-- Hot coffee cup --}}
        @case('cup')
            <ellipse cx="100" cy="126" rx="66" ry="9" fill="#3A3A3A"/>
            <ellipse cx="100" cy="123" rx="54" ry="6" fill="#454545"/>
            <g class="art-float">
                <path d="M148 74 C180 74 180 104 142 104" fill="none" stroke="#EDE6DA" stroke-width="8" stroke-linecap="round"/>
                <path d="M52 64 L148 64 L138 110 Q136 122 124 122 L76 122 Q64 122 62 110 Z" fill="#EDE6DA"/>
                <path d="M138 64 L148 64 L138 110 Q136 122 124 122 L118 122 Q130 118 132 108 Z" fill="#D9D0C0"/>
                <ellipse cx="100" cy="64" rx="48" ry="9" fill="#F6F1E8"/>
                <ellipse cx="100" cy="65" rx="42" ry="6.5" fill="{{ $tone }}"/>
                @if ($topping === 'foam')
                    <ellipse cx="100" cy="65" rx="30" ry="4.5" fill="#F1E3CC"/>
                    <ellipse cx="100" cy="65" rx="12" ry="2" fill="#C9AE86"/>
                @elseif ($topping === 'drizzle')
                    <path d="M70 65 L80 61 L90 67 L100 61 L110 67 L120 61 L130 65" fill="none" stroke="#C8884A" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                @elseif ($topping === 'cocoa')
                    @foreach ([[80, 64], [90, 67], [98, 63], [108, 67], [118, 64], [124, 66], [88, 62], [112, 62]] as [$dx, $dy])
                        <circle cx="{{ $dx }}" cy="{{ $dy }}" r="1.4" fill="#2B1608"/>
                    @endforeach
                @else
                    <ellipse cx="88" cy="63.5" rx="10" ry="1.6" fill="#FFFFFF" opacity=".14"/>
                @endif
            </g>
            <g fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                <path class="art-steam" d="M84 50 C76 40 92 34 84 22"/>
                <path class="art-steam" style="--d:.8s" d="M100 48 C92 38 108 32 100 18"/>
                <path class="art-steam" style="--d:1.6s" d="M116 50 C108 40 124 34 116 22"/>
            </g>
            @break

        {{-- Iced glass --}}
        @case('glass')
            <defs>
                <clipPath id="{{ $uid }}">
                    <path d="M64 36 L136 36 L128 120 Q127 126 121 126 L79 126 Q73 126 72 120 Z"/>
                </clipPath>
            </defs>
            <ellipse cx="100" cy="128" rx="46" ry="6" fill="#3A3A3A"/>
            <path d="M64 36 L136 36 L128 120 Q127 126 121 126 L79 126 Q73 126 72 120 Z" fill="#FFFFFF" opacity=".07"/>
            <g clip-path="url(#{{ $uid }})">
                <rect x="60" y="56" width="80" height="72" fill="{{ $tone }}"/>
                @if ($layer)
                    <rect x="60" y="56" width="80" height="24" fill="{{ $layer }}"/>
                @endif
                @foreach ([[80, 66, -12, 0], [104, 78, 14, 0.8], [88, 96, -6, 1.6]] as [$ix, $iy, $ir, $id])
                    <g transform="translate({{ $ix }} {{ $iy }}) rotate({{ $ir }})">
                        <rect class="art-bob" style="--d:{{ $id }}s" x="-9" y="-9" width="18" height="18" rx="4"
                              fill="#FFFFFF" fill-opacity=".3" stroke="#FFFFFF" stroke-opacity=".5" stroke-width="1.5"/>
                    </g>
                @endforeach
            </g>
            <path d="M114 12 L100 108" stroke="#C8884A" stroke-width="5" stroke-linecap="round"/>
            <path d="M64 36 L136 36 L128 120 Q127 126 121 126 L79 126 Q73 126 72 120 Z" fill="none" stroke="#7A7A7A" stroke-width="3" stroke-linejoin="round"/>
            <ellipse class="art-drop" cx="126" cy="64" rx="2" ry="3" fill="#FFFFFF"/>
            <ellipse class="art-drop" style="--d:1.4s" cx="120" cy="82" rx="1.6" ry="2.6" fill="#FFFFFF"/>
            @if ($slice)
                <circle cx="132" cy="38" r="11" fill="#E8913A"/>
                <circle cx="132" cy="38" r="7.5" fill="#F4B25C"/>
                <path d="M132 38 L132 30 M132 38 L139 40 M132 38 L127 44" stroke="#E8913A" stroke-width="1.2"/>
            @endif
            @break

        {{-- Croissant --}}
        @case('croissant')
            <ellipse cx="100" cy="124" rx="66" ry="9" fill="#3A3A3A"/>
            <ellipse cx="100" cy="121" rx="54" ry="6" fill="#454545"/>
            <g class="art-float">
                <ellipse cx="46" cy="108" rx="15" ry="11" transform="rotate(-55 46 108)" fill="#BF7F34"/>
                <ellipse cx="154" cy="108" rx="15" ry="11" transform="rotate(55 154 108)" fill="#BF7F34"/>
                <ellipse cx="68" cy="96" rx="23" ry="18" transform="rotate(-30 68 96)" fill="#C98A3C"/>
                <ellipse cx="132" cy="96" rx="23" ry="18" transform="rotate(30 132 96)" fill="#C98A3C"/>
                <ellipse cx="100" cy="88" rx="31" ry="25" fill="#D79A4A"/>
                <path d="M84 70 C80 84 82 98 88 108 M100 66 C98 82 98 98 100 111 M116 70 C120 84 118 98 112 108" fill="none" stroke="#A8692A" stroke-width="2" stroke-linecap="round"/>
                <ellipse cx="94" cy="77" rx="12" ry="5" fill="#E8B66A" opacity=".7"/>
            </g>
            @break

        {{-- Muffin --}}
        @case('muffin')
            <ellipse cx="100" cy="128" rx="60" ry="8" fill="#3A3A3A"/>
            <g class="art-float">
                <path d="M68 88 L132 88 L125 122 Q124 126 120 126 L80 126 Q76 126 75 122 Z" fill="#C8884A"/>
                <path d="M84 90 L82 124 M96 90 L95 125 M108 90 L109 125 M120 90 L122 124" stroke="#A8692A" stroke-width="2"/>
                <path d="M62 90 C56 54 86 38 100 38 C114 38 144 54 138 90 Z" fill="{{ $tone }}"/>
                <ellipse cx="86" cy="56" rx="12" ry="6" transform="rotate(-25 86 56)" fill="#FFFFFF" opacity=".12"/>
                <circle cx="80" cy="70" r="3" fill="#1E0F06"/>
                <circle cx="104" cy="56" r="2.6" fill="#E8D5B7"/>
                <circle cx="118" cy="72" r="3" fill="#1E0F06"/>
                <circle cx="94" cy="80" r="2.6" fill="#E8D5B7"/>
                <circle cx="126" cy="60" r="2.4" fill="#1E0F06"/>
            </g>
            @break

        {{-- Cinnamon roll / danish (top view) --}}
        @default
            <ellipse cx="100" cy="82" rx="58" ry="46" fill="#3A3A3A"/>
            <ellipse cx="100" cy="80" rx="50" ry="39" fill="#454545"/>
            <g class="art-float">
                <ellipse cx="100" cy="78" rx="40" ry="33" fill="#D9A066"/>
                <ellipse cx="100" cy="78" rx="29" ry="24" fill="none" stroke="#8B5A2B" stroke-width="3.5"/>
                <ellipse cx="100" cy="78" rx="19" ry="15" fill="none" stroke="#8B5A2B" stroke-width="3.5"/>
                <ellipse cx="100" cy="78" rx="9" ry="7" fill="none" stroke="#8B5A2B" stroke-width="3.5"/>
                @if ($topping === 'almond')
                    @foreach ([[84, 64, -30], [116, 64, 30], [70, 84, -80], [130, 84, 80], [86, 102, 30], [114, 102, -30]] as [$ax, $ay, $ar])
                        <ellipse cx="{{ $ax }}" cy="{{ $ay }}" rx="7" ry="3" transform="rotate({{ $ar }} {{ $ax }} {{ $ay }})" fill="#F0D9A8"/>
                    @endforeach
                    <circle cx="100" cy="78" r="7" fill="#F3E6D2"/>
                @else
                    <path d="M68 64 Q82 54 96 64 T128 60" fill="none" stroke="#F3E6D2" stroke-width="5" stroke-linecap="round"/>
                    <path d="M64 82 Q80 72 96 82 T132 80" fill="none" stroke="#F3E6D2" stroke-width="5" stroke-linecap="round"/>
                    <path d="M70 100 Q84 90 98 100 T126 98" fill="none" stroke="#F3E6D2" stroke-width="5" stroke-linecap="round"/>
                @endif
            </g>
    @endswitch

    {{-- Pastry-te mitmit kora tara --}}
    @if (in_array($kind, ['croissant', 'muffin', 'roll'], true))
        @foreach ($sparkles as [$sx, $sy, $sd])
            <g transform="translate({{ $sx }} {{ $sy }})">
                <path class="art-twinkle" style="--d:{{ $sd }}s" d="M0 -6 L1.6 -1.6 L6 0 L1.6 1.6 L0 6 L-1.6 1.6 L-6 0 L-1.6 -1.6Z" fill="#FFFFFF"/>
            </g>
        @endforeach
    @endif
</svg>