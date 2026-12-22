@extends('layouts.admin')

@section('title', 'Banners')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="heading-5">Hero banners</h1>
                <p class="body-6 max-w-hero text-white/60">
                    The first active banner is the main headline on the home page. The others rotate in the same spot every 7 seconds.
                </p>
            </div>
            <a href="{{ route('admin.banners.create') }}" class="btn-primary button-md">
                <i class="ph ph-plus" aria-hidden="true"></i>
                Add a banner
            </a>
        </div>

        @if ($banners->isEmpty())
            <div class="flex flex-col items-center gap-3 rounded-2xl border border-white/10 bg-ink-700 px-4 py-16 text-center">
                <i class="ph ph-sliders-horizontal text-6xl text-white/30" aria-hidden="true"></i>
                <p class="title-2">No banners yet</p>
                <p class="body-6 max-w-hero text-white/60">The home page shows a default headline until you add one.</p>
            </div>
        @else
            <ul class="flex flex-col gap-2">
                @foreach ($banners as $banner)
                    <li class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-4 lg:flex-row lg:items-center">
                        <div class="flex min-w-0 flex-1 flex-col gap-1">
                            <p class="title-3">{{ $banner->title }}</p>
                            <p class="body-6 text-white/60">{{ $banner->subtitle ?: 'No supporting line.' }}</p>
                            <p class="caption-2 text-white/60">
                                Button:
                                {{ $banner->button_text ?: 'Order now (default)' }}
                                to {{ \App\Models\Banner::DESTINATIONS[$banner->button_url] ?? 'The menu' }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="caption-3 rounded border px-2 py-1 {{ $banner->is_active ? 'border-brand-500 text-brand-400' : 'border-white/20 text-white/60' }}">
                                {{ $banner->is_active ? 'Showing' : 'Hidden' }}
                            </span>
                            <span class="caption-3 rounded border border-white/10 px-2 py-1 text-white/60">Order {{ $banner->sort_order }}</span>

                            <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-secondary button-sm">{{ $banner->is_active ? 'Hide' : 'Show' }}</button>
                            </form>

                            <a href="{{ route('admin.banners.edit', $banner) }}" class="btn-secondary button-sm">Edit</a>

                            <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}"
                                  class="flex items-center gap-2" x-data="{ sure: false }">
                                @csrf
                                @method('DELETE')
                                <button type="button" x-show="!sure" @click="sure = true" class="icon-btn-sm" aria-label="Delete banner">
                                    <i class="ph ph-trash" aria-hidden="true"></i>
                                </button>
                                <div x-show="sure" x-cloak class="flex items-center gap-2">
                                    <span class="caption-2 text-white/60">Delete?</span>
                                    <button type="submit" class="btn-primary button-sm">Delete</button>
                                    <button type="button" @click="sure = false" class="btn-secondary button-sm">Keep</button>
                                </div>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection