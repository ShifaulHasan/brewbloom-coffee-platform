@extends('layouts.admin')

@section('title', 'Edit ' . $table->name)

@section('content')
    <div class="flex max-w-xl flex-col gap-8">
        <h1 class="heading-5">Edit {{ $table->name }}</h1>

        <form method="POST" action="{{ route('admin.tables.update', $table) }}"
              class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6"
              x-data="{ busy: false }" @submit="busy = true">
            @csrf
            @method('PUT')

            <x-input name="name" label="Name" :value="$table->name" maxlength="50" required />
            <x-input name="capacity" type="number" label="Seats" :value="$table->capacity" min="1" max="20" required />
            <x-toggle name="is_active" label="Show on the live tables board"
                      hint="Turn off to hide the table without deleting its bookings."
                      :checked="$table->is_active" />

            <div class="flex flex-wrap gap-2">
                <button type="submit" class="btn-primary button-md" :disabled="busy">Save changes</button>
                <a href="{{ route('admin.tables.index') }}" class="btn-secondary button-md">Cancel</a>
            </div>
        </form>
    </div>
@endsection