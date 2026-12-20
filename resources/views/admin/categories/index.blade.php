@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-1">
            <h1 class="heading-5">Categories</h1>
            <p class="body-6 text-white/60">These become the filter buttons on the menu.</p>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}"
              class="grid items-end gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6 sm:grid-cols-4"
              x-data="{ busy: false }" @submit="busy = true">
            @csrf
            <div class="sm:col-span-2">
                <x-input name="name" label="New category" placeholder="Smoothies" required />
            </div>
            <x-input name="sort_order" type="number" label="Order" min="0" max="255" value="0"
                     hint="Smaller numbers come first." />
            <button type="submit" class="btn-primary button-md" :disabled="busy">Add category</button>
            <input type="hidden" name="is_active" value="1">
        </form>

        <ul class="flex flex-col gap-2">
            @foreach ($categories as $category)
                <li class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-1">
                        <p class="title-3">{{ $category->name }}</p>
                        <p class="caption-2 text-white/60">
                            {{ $category->products_count }} {{ \Illuminate\Support\Str::plural('item', $category->products_count) }}
                            @unless ($category->is_active)
                                <span class="ml-2 rounded border border-white/20 px-2 py-1 text-white/60">Hidden</span>
                            @endunless
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn-secondary button-sm">Edit</a>

                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                              class="flex items-center gap-2" x-data="{ sure: false }">
                            @csrf
                            @method('DELETE')
                            <button type="button" x-show="!sure" @click="sure = true" class="icon-btn-sm" aria-label="Delete {{ $category->name }}">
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
    </div>
@endsection