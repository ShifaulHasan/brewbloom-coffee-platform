@php
    $isEdit = $product !== null;
    $soldOutNow = old('is_sold_out', $product?->is_sold_out ?? false) ? 'true' : 'false';
    $specialNow = old('is_special', $product?->is_special ?? false) ? 'true' : 'false';
@endphp

<form method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
      class="grid gap-6 lg:grid-cols-3"
      x-data="{ soldOut: {{ $soldOutNow }}, special: {{ $specialNow }}, busy: false, preview: @js($product?->image_url), removeImage: false }"
      @submit="busy = true">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- Details and price --}}
    <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6 lg:col-span-2">
        <h2 class="title-1">Item details</h2>

        <x-input name="name" label="Name" :value="$product?->name" required />

        <x-select name="category_id" label="Category">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </x-select>

        <x-textarea name="description" label="Description" :value="$product?->description"
                    hint="One or two sentences customers will read on the menu." />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="base_price" type="number" label="Price (৳)" :value="$product?->base_price"
                     step="1" min="0" inputmode="decimal" required />

            <div x-show="special" x-cloak>
                <x-input name="special_price" type="number" label="Special price (৳)" :value="$product?->special_price"
                         step="1" min="0" inputmode="decimal"
                         hint="Shown next to the normal price, which is crossed out." />
            </div>
        </div>
    </div>

    {{-- Photo, visibility, stock --}}
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6">
            <h2 class="title-1">Photo</h2>

            <div class="flex aspect-[4/3] items-center justify-center overflow-hidden rounded-lg bg-ink-500">
                <template x-if="preview">
                    <img :src="preview" alt="Photo preview" class="h-full w-full object-cover">
                </template>
                <p x-show="!preview" class="body-6 px-4 text-center text-white/60">
                    No photo yet. A drawn illustration is shown until you add one.
                </p>
            </div>

            <div class="flex flex-col gap-2">
                <label for="field-image" class="title-4 text-white/70">Upload a photo</label>
                <input id="field-image" type="file" name="image" accept="image/png,image/jpeg,image/webp"
                       @change="if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]); removeImage = false }"
                       class="body-6 text-white/70 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-500 file:px-3 file:py-2 file:text-ink-900">
                <p class="caption-2 text-white/60">JPG, PNG or WebP, up to 2 MB.</p>
                @error('image')
                    <p class="caption-2 text-red-300" role="alert">{{ $message }}</p>
                @enderror
            </div>

            @if ($isEdit && $product->image_path)
                <label class="body-5 flex items-center gap-2 text-white/70">
                    <input type="checkbox" name="remove_image" value="1" x-model="removeImage"
                           @change="if (removeImage) preview = null"
                           class="rounded border-white/20 bg-ink-600 text-brand-500 focus:ring-brand-500">
                    Remove the current photo
                </label>
            @endif
        </div>

        <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6">
            <h2 class="title-1">On the menu</h2>

            <x-toggle name="is_available" label="Show on the menu"
                      hint="Turn off to hide the item without deleting it."
                      :checked="$product?->is_available ?? true" />

            <x-toggle name="is_special" label="Today’s special" x-model="special"
                      hint="Featured at the top of the menu with the special price."
                      :checked="$product?->is_special ?? false" />

            <x-toggle name="is_customizable" label="Customizable"
                      hint="Customers choose size, milk and sugar level."
                      :checked="$product?->is_customizable ?? true" />
        </div>

        <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6">
            <h2 class="title-1">Stock</h2>

            <x-toggle name="is_sold_out" label="Sold out" x-model="soldOut"
                      hint="Customers see it marked as sold out and cannot order it."
                      :checked="$product?->is_sold_out ?? false" />

            <div x-show="soldOut" x-cloak>
                <x-input name="stock_note" label="Note for customers" :value="$product?->stock_note" maxlength="160"
                         placeholder="Sold out for today. Fresh batch tomorrow morning."
                         hint="This message is shown on the item on the home page." />
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 lg:col-span-3">
        <button type="submit" class="btn-primary button-md" :disabled="busy">
            <span x-text="busy ? 'Saving' : '{{ $isEdit ? 'Save changes' : 'Add to the menu' }}'">{{ $isEdit ? 'Save changes' : 'Add to the menu' }}</span>
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary button-md">Cancel</a>
    </div>
</form>