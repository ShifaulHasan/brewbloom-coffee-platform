@extends('layouts.admin')

@section('title', 'Add an item')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-1">
            <h1 class="heading-5">Add an item</h1>
            <p class="body-6 text-white/60">It appears on the home page as soon as you save.</p>
        </div>

        @include('admin.products._form')
    </div>
@endsection