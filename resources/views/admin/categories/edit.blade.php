@extends('layouts.admin')

@section('title', 'Edit ' . $category->name)

@section('content')
    <div class="flex max-w-xl flex-col gap-8">
        <h1 class="heading-5">Edit {{ $category->name }}</h1>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}"
              class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6"
              x-data="{ busy: false }" @submit="busy = true">
            @csrf
            @method('PUT')

            <x-input name="name" label="Name" :value="$category->name" required />
            <x-input name="sort_order" type="number" label="Order" :value="$category->sort_order" min="0" max="255"
                     hint="Smaller numbers come first." />
            <x-toggle name="is_active" label="Show on the menu"
                      hint="Turn off to hide the whole category."
                      :checked="$category->is_active" />

            <div class="flex flex-wrap gap-2">
                <button type="submit" class="btn-primary button-md" :disabled="busy">Save changes</button>
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary button-md">Cancel</a>
            </div>
        </form>
    </div>
@endsection