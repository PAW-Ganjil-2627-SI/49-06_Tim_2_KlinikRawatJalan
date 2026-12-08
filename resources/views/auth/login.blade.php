@extends('layout')

@section('title', 'Login')
@section('menu', 'Login')

@section('content')
<main class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <h1 class="mb-6 text-center text-2xl font-bold tracking-tight text-slate-900">Login Klinik</h1>

    @if (session('status'))
        <p class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
            {{ session('status') }}
        </p>
    @endif

    <section class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="test@gmail.com" autofocus autocomplete="username" required
                    class="block w-full rounded-lg border {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('email')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                <input id="password" name="password" type="password" placeholder="Password" autocomplete="current-password" required
                    class="block w-full rounded-lg border {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('password')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember_me" class="flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                Ingat Saya
            </label>

            <button type="submit" class="w-full rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Login</button>

            <p class="text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-blue-700 hover:underline">Register</a>
            </p>
        </form>
    </section>

    {{-- Login cepat untuk demo (Admin & Petugas) --}}
    <section class="mt-5 rounded-xl bg-white p-5 shadow-sm sm:p-7">
        <h2 class="mb-3 text-center text-sm font-semibold text-slate-500">Login Cepat</h2>

        <div class="space-y-2">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="admin@klinik.com">
                <input type="hidden" name="password" value="password">
                <button type="submit" class="w-full rounded-lg bg-red-100 px-5 py-2.5 text-sm font-semibold text-red-800 hover:bg-red-200">Login sebagai Admin</button>
            </form>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="petugas@klinik.com">
                <input type="hidden" name="password" value="password">
                <button type="submit" class="w-full rounded-lg bg-amber-100 px-5 py-2.5 text-sm font-semibold text-amber-800 hover:bg-amber-200">Login sebagai Petugas</button>
            </form>
        </div>
    </section>
</main>
@endsection
