@extends('layout')

@section('title', 'Detail Ruang & Inventaris')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('ruang.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
            &larr; Kembali ke Daftar Ruang
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            Data alat medis tidak valid. Periksa kembali inputan Anda.
        </div>
    @endif

    {{-- Informasi Detail Ruang --}}
    <div class="mb-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="mb-4 text-xl font-bold text-slate-900">Detail Ruang: {{ $ruang->nama_ruang }}</h1>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg bg-slate-50 p-3">
                <dt class="text-xs font-medium text-slate-500">Jenis Poli</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $ruang->jenis_poli }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-3">
                <dt class="text-xs font-medium text-slate-500">Lokasi Gedung</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $ruang->gedung }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-3">
                <dt class="text-xs font-medium text-slate-500">Lantai</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">Lantai {{ $ruang->lantai }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-3">
                <dt class="text-xs font-medium text-slate-500">Kapasitas</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $ruang->kapasitas }}</dd>
            </div>
        </dl>
    </div>

    {{-- Tabel Inventaris Alat Medis --}}
    <div class="mb-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-lg font-bold text-slate-900">Inventaris Alat Medis</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Nama Alat</th>
                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Jumlah</th>
                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Kondisi</th>
                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Tahun Pengadaan</th>
                        @if(auth()->user() && auth()->user()->role === 'admin')
                            <th class="px-6 py-3 text-left font-semibold text-slate-700">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($ruang->alatMedis as $a)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $a->nama_alat }}</td>
                            <td class="px-6 py-3 text-slate-600">{{ $a->jumlah }}</td>
                            <td class="px-6 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                    {{ $a->kondisi === 'Baik' ? 'bg-emerald-50 text-emerald-700' : ($a->kondisi === 'Perlu Perawatan' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                    {{ $a->kondisi }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-slate-600">{{ $a->tahun_pengadaan }}</td>
                            @if(auth()->user() && auth()->user()->role === 'admin')
                                <td class="px-6 py-3">
                                    <form action="{{ route('alat.destroy', $a->id) }}" method="POST" onsubmit="return confirm('Hapus alat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1 text-xs font-semibold text-white hover:bg-rose-700">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-6 text-center text-slate-500">Belum ada alat medis di ruang ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Tambah Alat Medis --}}
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold text-slate-900">Tambah Alat Medis</h2>
        <form action="{{ route('alat.store', $ruang->id) }}" method="POST" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Nama Alat</label>
                <input type="text" name="nama_alat" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Jumlah</label>
                <input type="number" name="jumlah" min="1" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Kondisi</label>
                <select name="kondisi" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <option value="Baik">Baik</option>
                    <option value="Perlu Perawatan">Perlu Perawatan</option>
                    <option value="Rusak">Rusak</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Tahun Pengadaan</label>
                <input type="number" name="tahun_pengadaan" min="1990" max="{{ date('Y') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="sm:col-span-2 lg:col-span-4">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Simpan Alat
                </button>
            </div>
        </form>
    </div>
</main>
@endsection