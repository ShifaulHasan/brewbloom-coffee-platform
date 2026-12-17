@extends('layouts.app')

@section('title', 'Page not found | BrewBloom')
@section('description', 'The page you are looking for does not exist.')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <x-error-page code="404" title="This page is not on the menu"
                  message="The link may be old or mistyped. Head back home to pick something fresh, or contact developer Md. Shifaul Hasan if you think this is a broken route." />
@endsection
