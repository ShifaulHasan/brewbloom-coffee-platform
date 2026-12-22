@extends('layouts.admin')

@section('title', 'Tables')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-1">
            <h1 class="heading-5">Tables</h1>
            <p class="body-6 text-white/60">These appear on the live tables board on the home page.</p>
        </div>

        <form method="POST" action="{{ route('admin.tables.store') }}"
              class="grid items-end gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6 sm:grid-cols-4"
              x-data="{ busy: false }" @submit="busy = true">
            @csrf
            <div class="sm:col-span-2">
                <x-input name="name" label="New table" placeholder="Window 4" maxlength="50" required />
            </div>
            <x-input name="capacity" type="number" label="Seats" min="1" max="20" value="2" required />
            <button type="submit" class="btn-primary button-md" :disabled="busy">Add table</button>
            <input type="hidden" name="is_active" value="1">
        </form>

        @if ($tables->isEmpty())
            <div class="flex flex-col items-center gap-3 rounded-2xl border border-white/10 bg-ink-700 px-4 py-16 text-center">
                <i class="ph ph-armchair text-6xl text-white/30" aria-hidden="true"></i>
                <p class="title-2">No tables yet</p>
                <p class="body-6 text-white/60">Add a table above and it shows up on the home page.</p>
            </div>
        @else
            <ul class="grid gap-2 md:grid-cols-2">
                @foreach ($tables as $table)
                    @php $now = $live->get($table->id); @endphp

                    <li class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-col gap-1">
                            <p class="title-3">{{ $table->name }}</p>
                            <p class="caption-2 flex flex-wrap items-center gap-2 text-white/60">
                                <span class="flex items-center gap-1"><i class="ph ph-users" aria-hidden="true"></i>{{ $table->capacity }} seats</span>
                                <span>{{ $table->reservations_count }} bookings in total</span>
                            </p>
                            @if (! $table->is_active)
                                <p class="caption-3 w-fit rounded border border-white/20 px-2 py-1 text-white/60">Hidden</p>
                            @elseif ($now && $now['is_free'])
                                <p class="caption-3 flex items-center gap-1 text-brand-400"><i class="ph ph-check-circle" aria-hidden="true"></i>Free now</p>
                            @else
                                <p class="caption-3 flex items-center gap-1 text-white/60"><i class="ph ph-clock" aria-hidden="true"></i>Taken now</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.tables.edit', $table) }}" class="btn-secondary button-sm">Edit</a>

                            <form method="POST" action="{{ route('admin.tables.destroy', $table) }}"
                                  class="flex items-center gap-2" x-data="{ sure: false }">
                                @csrf
                                @method('DELETE')
                                <button type="button" x-show="!sure" @click="sure = true" class="icon-btn-sm" aria-label="Delete {{ $table->name }}">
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