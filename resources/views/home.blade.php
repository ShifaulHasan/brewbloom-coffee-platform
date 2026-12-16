@extends('layouts.app')

@section('title', 'BrewBloom | Order coffee your way and reserve a table')
@section('description', 'Order coffee made your way, check which tables are free right now, and collect loyalty points on every order.')

@section('content')
    @php
        $slides = $banners->isNotEmpty()
            ? $banners->map(fn ($b) => [
                'title' => $b->title,
                'subtitle' => $b->subtitle,
                'text' => $b->button_text ?: 'Order now',
                'url' => $b->button_url ?: '#menu',
            ])->values()
            : collect([[
                'title' => 'Your coffee, made your way',
                'subtitle' => 'Choose your size, milk and sugar level, then collect it hot at the counter.',
                'text' => 'Order now',
                'url' => '#menu',
            ]]);
    @endphp

    @include('landing.hero')
    @include('landing.tagline')
    @include('landing.menu')
    @include('landing.benefits')
    @include('landing.stats')
    @include('landing.orders')
    @include('landing.tables')
    @include('landing.testimonials')
    @include('landing.faq')
    @include('landing.cta')
@endsection

@push('modals')
    @include('landing.customizer')
@endpush
