@props(['name', 'label', 'hint' => null])

@php
    $id = 'field-' . $name;
    $error = $errors->first($name);
@endphp

<div class="flex flex-col gap-2">
    <label for="{{ $id }}" class="title-4 text-white/70">{{ $label }}</label>
    <select id="{{ $id }}" name="{{ $name }}" aria-invalid="{{ $error ? 'true' : 'false' }}"
            {{ $attributes->merge(['class' => 'body-3 w-full rounded-lg border bg-ink-700 px-3 py-2 text-white focus:border-brand-500 focus:ring-0 focus-visible:outline-none ' . ($error ? 'border-red-400' : 'border-white/10')]) }}>
        {{ $slot }}
    </select>

    @if ($hint)
        <p class="caption-2 text-white/60">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="caption-2 text-red-300" role="alert">{{ $error }}</p>
    @endif
</div>