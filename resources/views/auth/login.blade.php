@extends('layouts.app')

@section('title', 'Sign in | BrewBloom')
@section('description', 'Sign in to order coffee, follow your orders and collect loyalty points.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="flex min-h-screen items-center justify-center px-4 pb-16 pt-24">
        <div class="flex w-full max-w-md flex-col gap-6 rounded-2xl border border-white/10 bg-ink-700 p-6">
            <div class="flex flex-col gap-2">
                <h1 class="heading-5">Sign in</h1>
                <p class="body-6 text-white/60">Welcome back. Pick up where you left off.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4"
                  x-data="{ busy: false }" @submit="busy = true">
                @csrf

                <x-input name="email" type="email" label="Email" autocomplete="email" required autofocus />
                <x-input name="password" type="password" label="Password" autocomplete="current-password" required />

                <label class="body-5 flex items-center gap-2 text-white/70">
                    <input type="checkbox" name="remember" class="rounded border-white/20 bg-ink-600 text-brand-500 focus:ring-brand-500">
                    Keep me signed in
                </label>

                <button type="submit" class="btn-primary button-md w-full" :disabled="busy">
                    <span x-text="busy ? 'Signing in' : 'Sign in'">Sign in</span>
                </button>
            </form>

            <p class="body-6 text-white/60">
                New here?
                <a href="{{ route('register') }}" class="body-4 text-brand-400 hover:underline">Create an account</a>
            </p>

            @if (config('brewbloom.demo_logins'))
                <div class="flex flex-col gap-3 rounded-xl border border-white/10 bg-ink-600 p-4">
                    <p class="title-4">Reviewing this project?</p>
                    <p class="caption-2 text-white/60">
                        Use a demo account to explore the customer and admin sides. No sign up needed.
                    </p>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <form method="POST" action="{{ route('demo.login', 'admin') }}" class="flex-1">
                            @csrf
                            <button type="submit" class="btn-secondary button-sm w-full">
                                <i class="ph ph-shield-check" aria-hidden="true"></i>
                                Sign in as admin (demo)
                            </button>
                        </form>
                        <form method="POST" action="{{ route('demo.login', 'customer') }}" class="flex-1">
                            @csrf
                            <button type="submit" class="btn-secondary button-sm w-full">
                                <i class="ph ph-user" aria-hidden="true"></i>
                                Sign in as customer (demo)
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection