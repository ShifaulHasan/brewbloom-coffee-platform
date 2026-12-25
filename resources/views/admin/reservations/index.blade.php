@extends('layouts.admin')

@section('title', 'Reservations')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-1">
            <h1 class="heading-5">Reservations</h1>
            <p class="body-6 text-white/60">Upcoming bookings, grouped by day.</p>
        </div>

        @forelse ($days as $date => $items)
            @php $day = \Carbon\Carbon::parse($date); @endphp

            <section class="flex flex-col gap-3" aria-labelledby="day-{{ $date }}">
                <h2 id="day-{{ $date }}" class="title-1">
                    {{ $day->isToday() ? 'Today' : ($day->isTomorrow() ? 'Tomorrow' : $day->format('l')) }},
                    <span class="text-white/60">{{ $day->format('M j') }}</span>
                </h2>

                <ul class="flex flex-col gap-2">
                    @foreach ($items as $r)
                        <li class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-ink-700 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-col gap-1">
                                <p class="title-3">{{ $r->timeRange() }}</p>
                                <p class="body-5">
                                    {{ $r->table->name }}, {{ $r->guests }} {{ \Illuminate\Support\Str::plural('guest', $r->guests) }}
                                </p>
                                <p class="caption-2 text-white/60">
                                    {{ $r->user->name }}@if ($r->user->phone), {{ $r->user->phone }}@endif
                                </p>
                                @if ($r->note)
                                    <p class="caption-2 rounded bg-ink-600 px-2 py-1 text-white/70">“{{ $r->note }}”</p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('admin.reservations.cancel', $r) }}"
                                  class="flex items-center gap-2" x-data="{ sure: false }">
                                @csrf
                                @method('PATCH')
                                <button type="button" x-show="!sure" @click="sure = true" class="btn-secondary button-sm">Cancel booking</button>
                                <div x-show="sure" x-cloak class="flex items-center gap-2">
                                    <span class="caption-2 text-white/60">Cancel this booking?</span>
                                    <button type="submit" class="btn-primary button-sm">Yes, cancel</button>
                                    <button type="button" @click="sure = false" class="btn-secondary button-sm">Keep</button>
                                </div>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <div class="flex flex-col items-center gap-3 rounded-2xl border border-white/10 bg-ink-700 px-4 py-16 text-center">
                <i class="ph ph-armchair text-6xl text-white/30" aria-hidden="true"></i>
                <p class="title-2">No upcoming reservations</p>
                <p class="body-6 text-white/60">New bookings appear here as soon as guests make them.</p>
            </div>
        @endforelse
    </div>
@endsection