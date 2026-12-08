@extends('layout')

@section('title', 'Tambah Ruang Poliklinik')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('ruang.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
            &larr; Kembali ke Daftar Ruang
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            Terjadi kesalahan input. Periksa kembali form Anda.
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-xl font-bold text-slate-900">Tambah Ruang Poliklinik Baru</h1>

        <form action="{{ route('ruang.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Nama Ruang</label>
                <input type="text" name="nama_ruang" value="{{ old('nama_ruang') }}" placeholder="contoh: Poli Umum 1" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Jenis Poli</label>
                <select name="jenis_poli" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="Gigi" @selected(old('jenis_poli') == 'Gigi')>Gigi</option>
                    <option value="Umum" @selected(old('jenis_poli') == 'Umum')>Umum</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Lokasi Gedung</label>
                <input type="text" name="gedung" value="{{ old('gedung') }}" placeholder="contoh: Gedung A" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Lantai</label>
                <input type="number" name="lantai" min="1" value="{{ old('lantai') }}" placeholder="contoh: 1" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Kapasitas</label>
                <input type="text" name="kapasitas" value="{{ old('kapasitas') }}" placeholder="contoh: 2 dental chair" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Simpan Ruang
                </button>
                <a href="{{ route('ruang.index') }}"
                   class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</main>
@endsection