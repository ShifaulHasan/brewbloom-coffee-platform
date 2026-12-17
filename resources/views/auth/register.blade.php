@extends('layouts.app')

@section('title', 'Create an account | BrewBloom')
@section('description', 'Create a free account to order coffee, reserve tables and collect loyalty points.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="flex min-h-screen items-center justify-center px-4 pb-16 pt-24">
        <div class="flex w-full max-w-md flex-col gap-6 rounded-2xl border border-white/10 bg-ink-700 p-6">
            <div class="flex flex-col gap-2">
                <h1 class="heading-5">Create your account</h1>
                <p class="body-6 text-white/60">Order faster, reserve tables and collect points on every cup.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4"
                  x-data="{ busy: false }" @submit="busy = true">
                @csrf

                <x-input name="name" label="Full name" autocomplete="name" required autofocus />
                <x-input name="email" type="email" label="Email" autocomplete="email" required />
                <x-input name="phone" type="tel" label="Mobile number (optional)" autocomplete="tel"
                         hint="We only use it if we need to reach you about an order." />
                <x-input name="password" type="password" label="Password" autocomplete="new-password"
                         hint="At least 8 characters." required />
                <x-input name="password_confirmation" type="password" label="Confirm password" autocomplete="new-password" required />

                <button type="submit" class="btn-primary button-md w-full" :disabled="busy">
                    <span x-text="busy ? 'Creating your account' : 'Create account'">Create account</span>
                </button>
            </form>

            <p class="caption-2 text-white/60">
                By creating an account you agree to the
                <a href="{{ route('terms') }}" class="text-brand-400 hover:underline">Terms of service</a>
                and the
                <a href="{{ route('privacy') }}" class="text-brand-400 hover:underline">Privacy policy</a>.
            </p>

            <p class="body-6 text-white/60">
                Already have an account?
                <a href="{{ route('login') }}" class="body-4 text-brand-400 hover:underline">Sign in</a>
            </p>
        </div>
    </section>
@endsection