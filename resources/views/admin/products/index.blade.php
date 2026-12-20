@extends('layouts.admin')

@section('title', 'Menu items')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-1">
                <h1 class="heading-5">Menu items</h1>
                <p class="body-6 text-white/60">Add items, set prices and tell customers when something runs out.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn-primary button-md">
                <i class="ph ph-plus" aria-hidden="true"></i>
                Add an item
            </a>
        </div>

        @if ($products->isEmpty())
            <div class="flex flex-col items-center gap-3 rounded-2xl border border-white/10 bg-ink-700 px-4 py-16 text-center">
                <i class="ph ph-coffee text-6xl text-white/30" aria-hidden="true"></i>
                <p class="title-2">No items yet</p>
                <p class="body-6 text-white/60">Add your first coffee and it appears on the menu at once.</p>
            </div>
        @else
            <ul class="flex flex-col gap-2">
                @foreach ($products as $product)
                    @php $art = \App\Support\ProductArt::for($product->slug, $product->category->slug); @endphp

                    <li class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-4 lg:flex-row lg:items-center">
                        <div class="flex min-w-0 flex-1 items-center gap-4">
                            <div class="h-16 w-20 shrink-0 overflow-hidden rounded-lg bg-ink-500 {{ $product->is_sold_out ? 'opacity-50 grayscale' : '' }}">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                @else
                                    <x-product-art :art="$art" />
                                @endif
                            </div>

                            <div class="flex min-w-0 flex-col gap-1">
                                <p class="title-3 truncate">{{ $product->name }}</p>
                                <p class="caption-2 text-white/60">{{ $product->category->name }}</p>
                                <p class="body-5">
                                    ৳{{ number_format($product->current_price) }}
                                    @if ($product->is_special && $product->special_price !== null)
                                        <span class="caption-2 text-white/40 line-through">৳{{ number_format($product->base_price) }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Status chips --}}
                        <div class="flex flex-wrap gap-2 lg:w-1/4">
                            @if ($product->is_sold_out)
                                <span class="caption-3 rounded border border-red-400 px-2 py-1 text-red-300">Sold out</span>
                            @endif
                            @if (! $product->is_available)
                                <span class="caption-3 rounded border border-white/20 px-2 py-1 text-white/60">Hidden</span>
                            @endif
                            @if ($product->is_special)
                                <span class="caption-3 rounded border border-brand-500 px-2 py-1 text-brand-400">Today’s special</span>
                            @endif
                            @if ($product->is_sold_out && $product->stock_note)
                                <p class="caption-2 w-full text-white/60">“{{ $product->stock_note }}”</p>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                            {{-- Stock toggle --}}
                            <form method="POST" action="{{ route('admin.products.stock', $product) }}"
                                  class="flex flex-wrap items-center gap-2" x-data="{ ask: false }">
                                @csrf
                                @method('PATCH')

                                @if ($product->is_sold_out)
                                    <input type="hidden" name="is_sold_out" value="0">
                                    <button type="submit" class="btn-secondary button-sm">Back in stock</button>
                                @else
                                    <input type="hidden" name="is_sold_out" value="1">
                                    <button type="button" x-show="!ask" @click="ask = true" class="btn-secondary button-sm">Mark sold out</button>

                                    <div x-show="ask" x-cloak class="flex flex-wrap items-center gap-2">
                                        <label class="sr-only" for="note-{{ $product->id }}">Note for customers</label>
                                        <input id="note-{{ $product->id }}" type="text" name="stock_note" maxlength="160"
                                               placeholder="Note for customers"
                                               class="body-5 rounded-lg border border-white/10 bg-ink-600 px-3 py-2 text-white placeholder-white/40 focus:border-brand-500 focus:ring-0 focus-visible:outline-none">
                                        <button type="submit" class="btn-primary button-sm">Save</button>
                                        <button type="button" @click="ask = false" class="btn-secondary button-sm">Cancel</button>
                                    </div>
                                @endif
                            </form>

                            <a href="{{ route('admin.products.edit', $product) }}" class="btn-secondary button-sm">
                                <i class="ph ph-sliders-horizontal" aria-hidden="true"></i>
                                Edit
                            </a>

                            {{-- Delete: age jiggesh kore --}}
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  class="flex items-center gap-2" x-data="{ sure: false }">
                                @csrf
                                @method('DELETE')
                                <button type="button" x-show="!sure" @click="sure = true" class="icon-btn-sm" aria-label="Delete {{ $product->name }}">
                                    <i class="ph ph-trash" aria-hidden="true"></i>
                                </button>
                                <div x-show="sure" x-cloak class="flex items-center gap-2">
                                    <span class="caption-2 text-white/60">Delete for good?</span>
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