@extends('layouts.app')

@section('title', 'Access denied | BrewBloom')
@section('description', 'You do not have permission to open this page.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <x-error-page code="403" title="This area is for staff only"
                  message="Your account does not have permission to open this page." />
@endsection