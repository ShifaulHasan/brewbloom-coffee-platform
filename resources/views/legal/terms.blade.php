@extends('layouts.app')

@section('title', 'Terms of service | BrewBloom')
@section('description', 'The rules for using the BrewBloom demo platform, including orders, reservations and loyalty points.')

@section('content')
    <x-prose-page title="Terms of service">
        <p>
            By using BrewBloom you agree to these terms. BrewBloom is a demonstration project,
            so orders and reservations made here are not prepared or held in a real shop.
        </p>

        <h2>Accounts</h2>
        <p>
            Keep your password private. You are responsible for activity on your account.
            Demo accounts are shared, so please do not store personal information in them.
        </p>

        <h2>Orders and payments</h2>
        <p>
            Prices are shown in Bangladeshi taka. Payments in this demo run in a sandbox and no real money moves.
        </p>

        <h2>Reservations</h2>
        <p>
            A table can be held for one booking per time slot. Bookings that overlap with an existing one are declined.
        </p>

        <h2>Loyalty points</h2>
        <p>
            Points are earned on completed orders and have no cash value.
        </p>

        <h2>Contact</h2>
        <p>Questions about these terms can be sent to @{{contact_email}}.</p>
    </x-prose-page>
@endsection