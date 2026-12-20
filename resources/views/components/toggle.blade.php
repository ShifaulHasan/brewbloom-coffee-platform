@props(['name', 'label', 'hint' => null, 'checked' => false])

<label class="flex cursor-pointer items-start gap-3">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" class="peer sr-only" @checked(old($name, $checked)) {{ $attributes }}>
    <span class="mt-0.5 flex h-6 w-10 shrink-0 items-center rounded-full bg-ink-400 p-1 transition-colors duration-300 ease-weighted peer-checked:bg-brand-500 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-400 peer-checked:[&>span]:translate-x-4">
        <span class="block h-4 w-4 rounded-full bg-white transition-transform duration-500 ease-weighted"></span>
    </span>
    <span class="flex flex-col gap-1">
        <span class="body-5">{{ $label }}</span>
        @if ($hint)
            <span class="caption-2 text-white/60">{{ $hint }}</span>
        @endif
    </span>
</label>