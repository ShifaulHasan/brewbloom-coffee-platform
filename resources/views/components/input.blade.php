@props(['name', 'label', 'type' => 'text', 'hint' => null, 'value' => null])

@php
    $id = 'field-' . $name;
    $error = $errors->first($name);
    $isPassword = $type === 'password';
    $describedBy = trim(($hint ? "{$id}-hint " : '') . ($error ? "{$id}-error" : ''));
@endphp

<div class="flex flex-col gap-2" @if ($isPassword) x-data="{ show: false }" @endif>
    <label for="{{ $id }}" class="title-4 text-white/70">{{ $label }}</label>

    <div class="flex items-center rounded-lg border bg-ink-700 transition-colors duration-300 ease-weighted focus-within:border-brand-500 {{ $error ? 'border-red-400' : 'border-white/10' }}">
        <input id="{{ $id }}" name="{{ $name }}"
               @if ($isPassword) :type="show ? 'text' : 'password'" @else type="{{ $type }}" value="{{ old($name, $value) }}" @endif
               aria-invalid="{{ $error ? 'true' : 'false' }}"
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               {{ $attributes->merge(['class' => 'body-3 w-full border-0 bg-transparent px-3 py-2 text-white placeholder-white/40 focus:ring-0 focus-visible:outline-none']) }}>

        @if ($isPassword)
            <button type="button" @click="show = !show"
                    class="px-3 text-xl text-white/60 transition-colors duration-300 ease-weighted hover:text-white"
                    :aria-label="show ? 'Hide password' : 'Show password'">
                <i class="ph" :class="show ? 'ph-eye-slash' : 'ph-eye'" aria-hidden="true"></i>
            </button>
        @endif
    </div>

    @if ($hint)
        <p id="{{ $id }}-hint" class="caption-2 text-white/60">{{ $hint }}</p>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="caption-2 text-red-300" role="alert">{{ $error }}</p>
    @endif
</div>
