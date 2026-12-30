@extends('layout')

@section('title', 'Edit Ruang Poliklinik')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8">
    <a href="{{ route('ruang.index') }}" class="text-sm font-semibold text-blue-600">&larr; Kembali ke Daftar Ruang</a>

    @if($errors->any())
        <div class="mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-800">Periksa kembali inputan.</div>
    @endif

    <div class="mt-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-xl font-bold">Edit Ruang: {{ $ruang->nama_ruang }}</h1>

        <form action="{{ route('ruang.update', $ruang->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <label class="block text-sm font-medium">Nama Ruang
                <input type="text" name="nama_ruang" value="{{ old('nama_ruang', $ruang->nama_ruang) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </label>

            <label class="block text-sm font-medium">Dokter Kepala
                <select name="dokter_kepala_id" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                    <option value="">-- Belum ditentukan --</option>
                    @foreach ($dokters as $d)
                        <option value="{{ $d->id }}" @selected(old('dokter_kepala_id', $ruang->dokter_kepala_id) == $d->id)>{{ $d->nama }} ({{ $d->spesialisasi }})</option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-medium">Jenis Poli
                <select name="jenis_poli" required class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                    <option value="Gigi" @selected(old('jenis_poli', $ruang->jenis_poli) == 'Gigi')>Gigi</option>
                    <option value="Umum" @selected(old('jenis_poli', $ruang->jenis_poli) == 'Umum')>Umum</option>
                </select>
            </label>

            <label class="block text-sm font-medium">Lokasi Gedung
                <input type="text" name="gedung" value="{{ old('gedung', $ruang->gedung) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </label>

            <label class="block text-sm font-medium">Lantai
                <input type="number" name="lantai" min="1" value="{{ old('lantai', $ruang->lantai) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </label>

            <label class="block text-sm font-medium">Kapasitas
                <input type="text" name="kapasitas" value="{{ old('kapasitas', $ruang->kapasitas) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </label>

            <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white">Simpan Perubahan</button>
        </form>
    </div>
</main>
@endsection