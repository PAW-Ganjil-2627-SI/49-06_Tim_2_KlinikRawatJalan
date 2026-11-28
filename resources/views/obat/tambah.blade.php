@extends('layout')

@section('title', 'Tambah Data Obat')
@section('menu', 'Katalog Farmasi')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Form Tambah Data Obat</h1>
            <p class="mt-1 text-sm text-slate-500">Silakan isi form di bawah ini untuk menambahkan data obat baru.</p>
        </div>
        <a href="{{ route('tabel_obat.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            &larr; Kembali ke Katalog Utama
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200 text-sm text-red-700">
            <span class="font-bold">Terjadi kesalahan input:</span>
            <ul class="mt-1 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('tabel_obat.store') }}" class="space-y-6">
            @csrf

            <div>
                <label for="nama_obat" class="block text-sm font-semibold text-slate-700">Nama Obat:</label>
                <input type="text" name="nama_obat" id="nama_obat" value="{{ old('nama_obat') }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 sm:text-sm"
                    placeholder="Masukkan nama obat">
            </div>

            <div>
                <label for="kategori" class="block text-sm font-semibold text-slate-700">Kategori:</label>
                <input type="text" name="kategori" id="kategori" value="{{ old('kategori') }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 sm:text-sm"
                    placeholder="Masukkan kategori obat">
            </div>

            <div>
                <label for="sediaan" class="block text-sm font-semibold text-slate-700">Sediaan:</label>
                <input type="text" name="sediaan" id="sediaan" value="{{ old('sediaan') }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 sm:text-sm"
                    placeholder="Masukkan bentuk sediaan (contoh: Tablet/Sirup)">
            </div>

            <div>
                <label for="pabrikan" class="block text-sm font-semibold text-slate-700">Pabrikan:</label>
                <input type="text" name="pabrikan" id="pabrikan" value="{{ old('pabrikan') }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 sm:text-sm"
                    placeholder="Masukkan nama pabrikan">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('tabel_obat.index') }}" class="rounded-lg bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-300">
                    Batal
                </a>
                <button type="submit" name="simpan" class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</main>
@endsection