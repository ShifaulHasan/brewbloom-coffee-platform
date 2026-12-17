@extends('layouts.app')

@section('title', 'Privacy policy | BrewBloom')
@section('description', 'What information BrewBloom stores, why it is stored and how you can ask for it to be removed.')

@section('content')
    <x-prose-page title="Privacy policy">
        <p>
            BrewBloom is a portfolio project that shows how a coffee shop platform can work.
            Please do not enter real payment details or sensitive personal information while you try it.
        </p>

        <h2>What we store</h2>
        <ul>
            <li>Your name, email address and an optional mobile number when you create an account.</li>
            <li>Your password, stored only as a secure hash. We cannot read it.</li>
            <li>Your orders, table reservations and loyalty points.</li>
            <li>A session cookie that keeps you signed in and remembers the items in your cart.</li>
        </ul>

        <h2>Payments</h2>
        <p>
            Online payment runs through the SSLCommerz sandbox, which is a test environment.
            We never see or store card numbers.
        </p>

        <h2>Why we store it</h2>
        <p>
            We use this information to sign you in, prepare your orders, hold your tables and show your points.
            We do not sell it or share it for advertising.
        </p>

        <h2>Your choices</h2>
        <p>
            You can ask us to delete your account and the data linked to it at any time.
            Write to @{{contact_email}} and we will remove it.
        </p>
    </x-prose-page>
@endsection