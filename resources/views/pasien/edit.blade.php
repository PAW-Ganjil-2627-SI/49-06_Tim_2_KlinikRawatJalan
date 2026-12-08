@extends('layout')

@section('title', 'Edit Data Pasien')
@section('menu', 'Edit Data')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight text-slate-900">Edit Data Pasien</h1>

    <section class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold text-slate-900">Informasi Pasien</h2>
            <a href="{{ route('pasien.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <span aria-hidden="true" class="mr-2">←</span>
                Kembali ke daftar
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
            </div>
        @endif

        <form action="{{ route('pasien.update', $pasien->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nik" class="mb-1.5 block text-sm font-medium text-slate-700">NIK</label>
                <input id="nik" name="nik" type="text" value="{{ old('nik', $pasien->nik) }}" maxlength="16" placeholder="Nomor Induk Kependudukan"
                    class="block w-full rounded-lg border {{ $errors->has('nik') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('nik')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama', $pasien->nama) }}" maxlength="100" placeholder="Nama lengkap pasien"
                    class="block w-full rounded-lg border {{ $errors->has('nama') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('nama')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jenis_kelamin" class="mb-1.5 block text-sm font-medium text-slate-700">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin"
                    class="block w-full rounded-lg border {{ $errors->has('jenis_kelamin') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_lahir" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal Lahir</label>
                <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}"
                    class="block w-full rounded-lg border {{ $errors->has('tanggal_lahir') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('tanggal_lahir')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_hp" class="mb-1.5 block text-sm font-medium text-slate-700">No HP</label>
                <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $pasien->no_hp) }}" maxlength="15" placeholder="Nomor telepon aktif"
                    class="block w-full rounded-lg border {{ $errors->has('no_hp') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('no_hp')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $pasien->email) }}" placeholder="Email pasien (opsional)"
                    class="block w-full rounded-lg border {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @error('email')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alamat" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap pasien (opsional)"
                    class="block w-full rounded-lg border {{ $errors->has('alamat') ? 'border-red-500' : 'border-slate-300' }} px-3 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('alamat', $pasien->alamat) }}</textarea>
                @error('alamat')
                    <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('pasien.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Batal</a>
                <button type="submit" class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Update pasien</button>
            </div>
        </form>
    </section>
</main>
@endsection
