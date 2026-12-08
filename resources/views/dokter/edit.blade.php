@extends('layout')

@section('title', 'Edit Data Dokter')
@section('menu', 'Edit Data')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight text-slate-900">Edit Data Dokter</h1>

    <section class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold text-slate-900">Informasi Dokter</h2>
            <a href="{{ route('dokter.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <span aria-hidden="true" class="mr-2">←</span>
                Kembali ke daftar
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
            </div>
        @endif

        <form action="{{ route('dokter.update', $dokter->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="mb-1.5 block text-sm font-medium text-slate-700">Nama</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama', $dokter->nama) }}" maxlength="150" placeholder="Nama lengkap dokter"
                    class="block w-full rounded-lg border {{ $errors->has('nama') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('nama')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sip" class="mb-1.5 block text-sm font-medium text-slate-700">SIP</label>
                <input id="sip" name="sip" type="text" value="{{ old('sip', $dokter->sip) }}" maxlength="50" placeholder="Nomor Surat Izin Praktik"
                    class="block w-full rounded-lg border {{ $errors->has('sip') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('sip')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="spesialisasi" class="mb-1.5 block text-sm font-medium text-slate-700">Spesialisasi</label>
                <input id="spesialisasi" name="spesialisasi" type="text" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" maxlength="100" placeholder="Contoh: Mata"
                    class="block w-full rounded-lg border {{ $errors->has('spesialisasi') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('spesialisasi')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kontak" class="mb-1.5 block text-sm font-medium text-slate-700">Kontak</label>
                <input id="kontak" name="kontak" type="text" value="{{ old('kontak', $dokter->kontak) }}" maxlength="30" placeholder="Nomor telepon aktif"
                    class="block w-full rounded-lg border {{ $errors->has('kontak') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('kontak')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('dokter.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Batal</a>
                <button type="submit" class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Update dokter</button>
            </div>
        </form>
    </section>
</main>
@endsection