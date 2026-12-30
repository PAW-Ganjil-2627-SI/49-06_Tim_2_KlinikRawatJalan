@extends('layout')

@section('title', 'Manajemen Ruang Poliklinik')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    @if(session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header Halaman & Tombol Tambah Ruang --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Ruang Poliklinik</h1>
            <p class="mt-1 text-sm text-slate-600">Pilih ruang poli untuk melihat detail dan mengelola inventaris alat medis.</p>
        </div>

        {{-- Hak Akses Tambah Ruang (Admin & Petugas) --}}
        @if(auth()->user() && in_array(auth()->user()->role, ['admin', 'petugas']))
            <a href="{{ route('ruang.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <span>+ Tambah Ruang</span>
            </a>
        @endif
    </div>

    {{-- Saring Berdasarkan Dokter Kepala --}}
    <form action="{{ route('ruang.index') }}" method="GET" class="mb-6 flex flex-wrap items-center gap-2">
        <select name="dokter_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Semua Dokter</option>
            @foreach ($dokters as $d)
                <option value="{{ $d->id }}" @selected($dokterId == $d->id)>{{ $d->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Saring
        </button>
        @if ($dokterId)
            <a href="{{ route('ruang.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Lihat Semua Poli
            </a>
        @endif
    </form>

    {{-- Daftar Kartu Ruang --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($daftar as $r)
            <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                <div>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-slate-900">{{ $r->nama_ruang }}</h2>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                            Poli {{ $r->jenis_poli }}
                        </span>
                    </div>
                    <div class="space-y-1 text-sm text-slate-600">
                        <p><span class="font-medium text-slate-700">Lokasi:</span> {{ $r->gedung }}, Lantai {{ $r->lantai }}</p>
                        <p><span class="font-medium text-slate-700">Kapasitas:</span> {{ $r->kapasitas }}</p>
                        <p><span class="font-medium text-slate-700">Dokter Kepala:</span> {{ $r->dokterKepala->nama ?? 'Belum ditentukan' }}</p>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                    {{-- Semua Role: Lihat Detail --}}
                    <a href="{{ route('ruang.show', $r->id) }}"
                       class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700">
                        Detail &amp; Alat &rarr;
                    </a>

                    {{-- Hak Akses Edit (Admin & Petugas) --}}
                    @if(auth()->user() && in_array(auth()->user()->role, ['admin', 'petugas']))
                        <a href="{{ route('ruang.edit', $r->id) }}"
                           class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                            Edit
                        </a>
                    @endif

                    {{-- Hak Akses Hapus (Khusus Admin) --}}
                    @if(auth()->user() && auth()->user()->role === 'admin')
                        <form action="{{ route('ruang.destroy', $r->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus ruang ini beserta inventarisnya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                @if ($dokterId)
                    Dokter ini belum menjadi kepala di poli mana pun.
                @else
                    Belum ada data ruang poliklinik. Klik tombol <strong>+ Tambah Ruang</strong> di atas untuk menambahkan.
                @endif
            </div>
        @endforelse
    </div>
</main>
@endsection