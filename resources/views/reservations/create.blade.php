@extends('layouts.app')

@section('title', 'Reserve a table | BrewBloom')
@section('description', 'Pick a day, a time and the number of guests, then choose a free table.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="px-4 pb-24 pt-32 md:px-8">
        <div class="mx-auto flex max-w-4xl flex-col gap-8">
            <div class="flex flex-col gap-1">
                <h1 class="heading-5 md:heading-4">Reserve a table</h1>
                <p class="body-6 text-white/60">Each booking holds your table for a two hour slot.</p>
            </div>

            @if ($errors->any())
                <div role="alert" class="flex flex-col gap-1 rounded-lg border border-red-400 bg-ink-700 px-3 py-2">
                    @foreach ($errors->all() as $message)
                        <p class="body-5 flex items-center gap-2">
                            <i class="ph ph-warning-circle shrink-0 text-xl text-red-300" aria-hidden="true"></i>
                            {{ $message }}
                        </p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('reservations.store') }}" class="flex flex-col gap-6"
                  x-data="reservationForm(@js($config))" @submit="busy = true">
                @csrf
                <input type="hidden" name="date" :value="date">
                <input type="hidden" name="start" :value="start">
                <input type="hidden" name="guests" :value="guests">
                <input type="hidden" name="table_id" :value="tableId">

                {{-- 1. Din --}}
                <fieldset class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <legend class="title-1 mb-2">1. Pick a day</legend>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="d in dates" :key="d.value">
                            <button type="button" @click="date = d.value" :aria-pressed="date === d.value"
                                    class="button-sm rounded-lg border px-3 py-2 transition-[transform,background-color] duration-300 ease-weighted active:scale-[0.98]"
                                    :class="date === d.value ? 'border-brand-500 bg-brand-500 text-ink-900' : 'border-white/10 text-white/80 hover:bg-ink-500'"
                                    x-text="d.label"></button>
                        </template>
                    </div>
                </fieldset>

                {{-- 2. Somoy --}}
                <fieldset class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <legend class="title-1 mb-2">2. Pick a time</legend>
                    <div class="grid grid-cols-2 gap-2 md:grid-cols-3">
                        <template x-for="slot in slots" :key="slot.start">
                            <button type="button" @click="start = slot.start" :disabled="slotPast(slot)"
                                    :aria-pressed="start === slot.start"
                                    class="button-sm rounded-lg border px-3 py-2 transition-[transform,background-color] duration-300 ease-weighted active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-40"
                                    :class="start === slot.start ? 'border-brand-500 bg-brand-500 text-ink-900' : 'border-white/10 text-white/80 hover:bg-ink-500'"
                                    x-text="slot.label"></button>
                        </template>
                    </div>
                </fieldset>

                {{-- 3. Guest --}}
                <fieldset class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <legend class="title-1 mb-2">3. How many guests?</legend>
                    <div class="flex items-center gap-3">
                        <button type="button" class="icon-btn" :disabled="guests <= 1" @click="guests--" aria-label="Fewer guests">
                            <i class="ph ph-minus" aria-hidden="true"></i>
                        </button>
                        <p class="heading-6 w-12 text-center" x-text="guests" aria-live="polite"></p>
                        <button type="button" class="icon-btn" :disabled="guests >= maxGuests" @click="guests++" aria-label="More guests">
                            <i class="ph ph-plus" aria-hidden="true"></i>
                        </button>
                        <p class="caption-2 text-white/60" x-text="'Our largest table seats ' + maxGuests"></p>
                    </div>
                </fieldset>

                {{-- 4. Table --}}
                <fieldset class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <legend class="title-1 mb-2">4. Choose a table</legend>

                    <p x-show="!start" class="body-6 text-white/60">Pick a time to see which tables are free.</p>

                    <p x-show="error" x-text="error" x-cloak role="alert"
                       class="body-6 rounded-lg border border-red-400 bg-ink-600 px-3 py-2"></p>

                    {{-- Loading: skeleton --}}
                    <div x-show="loading" x-cloak class="grid grid-cols-2 gap-2 md:grid-cols-4">
                        <div class="h-16 animate-pulse rounded-xl bg-ink-500"></div>
                        <div class="h-16 animate-pulse rounded-xl bg-ink-500"></div>
                        <div class="h-16 animate-pulse rounded-xl bg-ink-500"></div>
                        <div class="h-16 animate-pulse rounded-xl bg-ink-500"></div>
                    </div>

                    {{-- Empty --}}
                    <div x-show="loaded && !loading && tables.length === 0" x-cloak
                         class="flex flex-col items-center gap-2 py-6 text-center">
                        <i class="ph ph-armchair text-6xl text-white/30" aria-hidden="true"></i>
                        <p class="title-3">No table is free for that time</p>
                        <p class="body-6 max-w-hero text-white/60">Try another time slot, another day or a smaller group.</p>
                    </div>

                    <div x-show="!loading" class="grid grid-cols-2 gap-2 md:grid-cols-4">
                        <template x-for="t in tables" :key="t.id">
                            <button type="button" @click="tableId = t.id" :aria-pressed="tableId === t.id"
                                    class="flex flex-col gap-1 rounded-xl border p-3 text-left transition-[transform,border-color] duration-300 ease-weighted active:scale-[0.98]"
                                    :class="tableId === t.id ? 'border-brand-500 bg-ink-600' : 'border-white/10 bg-ink-700 hover:border-brand-500/60'">
                                <span class="title-4" x-text="t.name"></span>
                                <span class="caption-2 flex items-center gap-1 text-white/60">
                                    <i class="ph ph-users" aria-hidden="true"></i>
                                    <span x-text="t.capacity + ' seats'"></span>
                                </span>
                            </button>
                        </template>
                    </div>
                </fieldset>

                <div class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6">
                    <x-textarea name="note" label="Anything we should know? (optional)" rows="2" maxlength="200"
                                hint="For example, a birthday or a high chair." />
                </div>

                {{-- Sarangsho + button --}}
                <div class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <p class="body-5 text-white/70" aria-live="polite">
                        <span x-show="tableId" x-text="tableName + ' for ' + guests + (guests === 1 ? ' guest' : ' guests') + ', ' + dateLabel + ', ' + slotLabel"></span>
                        <span x-show="!tableId">Choose a day, a time and a table to continue.</span>
                    </p>
                    <button type="submit" class="btn-primary button-lg" :disabled="busy || !start || !tableId">
                        <span x-text="busy ? 'Reserving' : 'Reserve table'">Reserve table</span>
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection