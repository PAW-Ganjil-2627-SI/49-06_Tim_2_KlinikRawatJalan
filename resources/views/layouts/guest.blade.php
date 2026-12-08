@extends('layout')

@section('title', 'Akun')
@section('menu', 'Akun')

@section('content')
<main class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <section class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
        {{ $slot }}
    </section>
</main>
@endsection
