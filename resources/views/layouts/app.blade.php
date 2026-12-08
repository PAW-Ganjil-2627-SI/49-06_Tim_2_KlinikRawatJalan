@extends('layout')

@section('title', 'Akun')
@section('menu', 'Akun')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    @isset($header)
        <div class="mb-6">
            {{ $header }}
        </div>
    @endisset

    {{ $slot }}
</main>
@endsection
