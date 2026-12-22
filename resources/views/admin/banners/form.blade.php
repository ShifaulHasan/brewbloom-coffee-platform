@extends('layouts.admin')

@section('title', $banner ? 'Edit banner' : 'Add a banner')

@section('content')
    @php $isEdit = $banner !== null; @endphp

    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-1">
            <h1 class="heading-5">{{ $isEdit ? 'Edit banner' : 'Add a banner' }}</h1>
            <p class="body-6 text-white/60">The preview on the right updates as you type.</p>
        </div>

        <form method="POST"
              action="{{ $isEdit ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
              class="grid gap-6 lg:grid-cols-2"
              x-data="{
                  title: @js(old('title', $banner?->title ?? '')),
                  subtitle: @js(old('subtitle', $banner?->subtitle ?? '')),
                  button: @js(old('button_text', $banner?->button_text ?? '')),
                  busy: false
              }"
              @submit="busy = true">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6">
                <x-input name="title" label="Headline" :value="$banner?->title" maxlength="80" x-model="title" required
                         hint="Short and clear. Up to 80 characters." />

                <x-textarea name="subtitle" label="Supporting line" :value="$banner?->subtitle" rows="2"
                            maxlength="160" x-model="subtitle" hint="Up to 160 characters (optional)." />

                <x-input name="button_text" label="Button text" :value="$banner?->button_text" maxlength="30" x-model="button"
                         hint="Leave empty to use the default button, Order now." />

                <x-select name="button_url" label="Button goes to">
                    <option value="">Default (the menu)</option>
                    @foreach (\App\Models\Banner::DESTINATIONS as $url => $label)
                        <option value="{{ $url }}" @selected(old('button_url', $banner?->button_url) === $url)>{{ $label }}</option>
                    @endforeach
                </x-select>

                <x-input name="sort_order" type="number" label="Order" :value="$banner?->sort_order ?? 0" min="0" max="255"
                         hint="Smaller numbers come first. The first active banner is the main headline." />

                <x-toggle name="is_active" label="Show on the home page" :checked="$banner?->is_active ?? true" />

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="btn-primary button-md" :disabled="busy">
                        <span x-text="busy ? 'Saving' : '{{ $isEdit ? 'Save changes' : 'Add banner' }}'">{{ $isEdit ? 'Save changes' : 'Add banner' }}</span>
                    </button>
                    <a href="{{ route('admin.banners.index') }}" class="btn-secondary button-md">Cancel</a>
                </div>
            </div>

            {{-- Live preview --}}
            <div class="flex flex-col gap-3">
                <p class="title-4 text-white/70">Preview</p>
                <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-800 p-6">
                    <p class="heading-5 heading-gradient" x-text="title || 'Your headline appears here'"></p>
                    <p class="body-3 text-white/70" x-show="subtitle" x-text="subtitle"></p>
                    <div>
                        <span class="btn-primary button-md">
                            <span x-text="button || 'Order now'"></span>
                            <i class="ph ph-arrow-right" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection