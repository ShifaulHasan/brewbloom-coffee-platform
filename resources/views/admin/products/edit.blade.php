@extends('layouts.admin')

@section('title', 'Edit ' . $product->name)

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-1">
            <h1 class="heading-5">Edit {{ $product->name }}</h1>
            <p class="body-6 text-white/60">Changes show on the home page right away.</p>
        </div>

        @include('admin.products._form')
    </div>
@endsection