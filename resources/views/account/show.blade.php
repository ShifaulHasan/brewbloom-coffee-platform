@extends('layouts.app')

@section('title', 'My account | BrewBloom')
@section('description', 'Your details, loyalty points, reservations and recent orders.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="px-4 pb-24 pt-32 md:px-8">
        <div class="mx-auto flex max-w-5xl flex-col gap-8">
            <div class="flex flex-col gap-1">
                <h1 class="heading-5 md:heading-4">My account</h1>
                <p class="body-6 text-white/60">{{ $user->email }}</p>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Points --}}
                @unless ($user->isAdmin())
                    <section class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6" aria-labelledby="points-heading">
                        <h2 id="points-heading" class="title-1">Loyalty points</h2>
                        <div class="flex items-center gap-3">
                            <i class="ph ph-medal text-3xl text-brand-400" aria-hidden="true"></i>
                            <p class="heading-4">{{ number_format($user->loyalty_points) }}</p>
                        </div>
                        <p class="caption-2 text-white/60">You earn 1 point for every ৳10 on an order you collect.</p>

                        <ul class="flex flex-col gap-2">
                            @forelse ($transactions as $tx)
                                <li class="flex items-center justify-between gap-3 rounded-lg bg-ink-600 px-3 py-2">
                                    <div class="flex min-w-0 flex-col">
                                        <p class="caption-2 truncate">{{ $tx->description }}</p>
                                        <p class="caption-4 text-white/50">{{ $tx->created_at->format('M j, Y') }}</p>
                                    </div>
                                    <p class="title-4 shrink-0 {{ $tx->points >= 0 ? 'text-brand-400' : 'text-white/70' }}">
                                        {{ $tx->points >= 0 ? '+' : '' }}{{ $tx->points }}
                                    </p>
                                </li>
                            @empty
                                <li class="body-6 text-white/60">Points appear here after your first collected order.</li>
                            @endforelse
                        </ul>
                    </section>
                @endunless

                {{-- Profile --}}
                <section class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6 {{ $user->isAdmin() ? 'lg:col-span-3' : 'lg:col-span-2' }}" aria-labelledby="profile-heading">
                    <h2 id="profile-heading" class="title-1">Your details</h2>

                    <form method="POST" action="{{ route('account.update') }}" class="flex flex-col gap-4"
                          x-data="{ busy: false }" @submit="busy = true">
                        @csrf
                        @method('PATCH')

                        <x-input name="name" label="Full name" :value="$user->name" autocomplete="name" required />
                        <x-input name="phone" type="tel" label="Mobile number (optional)" :value="$user->phone" autocomplete="tel"
                                 hint="Used for online payments and if we need to reach you about an order." />

                        <div>
                            <button type="submit" class="btn-primary button-md" :disabled="busy">
                                <span x-text="busy ? 'Saving' : 'Save changes'">Save changes</span>
                            </button>
                        </div>
                    </form>
                </section>
            </div>

            @unless ($user->isAdmin())
                {{-- Reservations --}}
                <section id="reservations" class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6" aria-labelledby="res-heading">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h2 id="res-heading" class="title-1">My reservations</h2>
                        <a href="{{ route('reservations.create') }}" class="btn-primary button-sm">
                            <i class="ph ph-plus" aria-hidden="true"></i>
                            Reserve a table
                        </a>
                    </div>

                    @forelse ($upcoming as $r)
                        <div class="flex flex-col gap-3 rounded-xl border border-white/10 bg-ink-600 p-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-col gap-1">
                                <p class="title-3">{{ $r->table->name }}, {{ $r->guests }} {{ \Illuminate\Support\Str::plural('guest', $r->guests) }}</p>
                                <p class="caption-2 text-white/60">{{ $r->reservation_date->format('D, M j') }}, {{ $r->timeRange() }}</p>
                                <p class="caption-3 w-fit text-brand-400">{{ $r->status->value === 'confirmed' ? 'Confirmed' : ucfirst($r->status->value) }}</p>
                            </div>

                            @if ($r->canBeCancelled())
                                <form method="POST" action="{{ route('reservations.destroy', $r) }}"
                                      class="flex items-center gap-2" x-data="{ sure: false }">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" x-show="!sure" @click="sure = true" class="btn-secondary button-sm">Cancel booking</button>
                                    <div x-show="sure" x-cloak class="flex items-center gap-2">
                                        <span class="caption-2 text-white/60">Cancel this booking?</span>
                                        <button type="submit" class="btn-primary button-sm">Yes, cancel</button>
                                        <button type="button" @click="sure = false" class="btn-secondary button-sm">Keep</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="flex flex-col items-center gap-2 py-8 text-center">
                            <i class="ph ph-armchair text-6xl text-white/30" aria-hidden="true"></i>
                            <p class="title-3">No upcoming reservations</p>
                            <p class="body-6 text-white/60">Book a table and it shows up here.</p>
                        </div>
                    @endforelse

                    @if ($past->isNotEmpty())
                        <h3 class="title-4 pt-2 text-white/60">Earlier</h3>
                        <ul class="flex flex-col gap-2">
                            @foreach ($past as $r)
                                <li class="flex items-center justify-between gap-3 rounded-lg bg-ink-600 px-3 py-2">
                                    <p class="caption-2">{{ $r->table->name }}, {{ $r->reservation_date->format('M j') }}, {{ $r->timeRange() }}</p>
                                    <p class="caption-3 shrink-0 text-white/60">{{ $r->status->value === 'cancelled' ? 'Cancelled' : 'Done' }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Orders --}}
                <section class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-ink-700 p-6" aria-labelledby="orders-heading">
                    <div class="flex items-center justify-between gap-3">
                        <h2 id="orders-heading" class="title-1">Recent orders</h2>
                        <a href="{{ route('orders.index') }}" class="button-sm text-brand-400 hover:underline">See all</a>
                    </div>

                    @forelse ($orders as $order)
                        <a href="{{ route('orders.show', $order) }}"
                           class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-ink-600 p-3 transition-colors duration-300 ease-weighted hover:border-brand-500/60">
                            <div class="flex flex-col gap-1">
                                <p class="title-4">#{{ $order->order_number }}</p>
                                <p class="caption-2 text-white/60">{{ $order->created_at->format('M j') }}, {{ (int) $order->items_sum_quantity }} {{ \Illuminate\Support\Str::plural('cup', (int) $order->items_sum_quantity) }}</p>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <p class="title-4">৳{{ number_format($order->total) }}</p>
                                <p class="caption-3 text-white/60">{{ $order->status->label() }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="body-6 py-4 text-white/60">Your orders show up here.</p>
                    @endforelse
                </section>
            @endunless
        </div>
    </section>
@endsection