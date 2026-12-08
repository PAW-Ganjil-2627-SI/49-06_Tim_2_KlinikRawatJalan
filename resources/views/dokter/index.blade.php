@extends('layout')

@section('title', 'Master Data Dokter')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
    <div class="mb-7 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-blue-700">Administrasi klinik</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Master Data Dokter</h1>
        </div>
        <a href="{{ route('dokter.create') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-blue-800 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <span aria-hidden="true" class="text-lg leading-none">+</span>
            Tambah dokter
        </a>
    </div>

    @if (session('success'))
        <p class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
            {{ session('success') }}
        </p>
    @endif

    <section aria-label="Ringkasan data dokter" class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <article class="flex items-center gap-4 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div>
                <p class="text-sm font-medium text-slate-500">Total dokter terdaftar</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $total }}</p>
            </div>
        </article>
        <article class="flex items-center gap-4 rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
            <div>
                <p class="text-sm font-medium text-slate-500">Spesialisasi tersedia</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $spesialisasiList->count() }}</p>
            </div>
        </article>
    </section>

    <section aria-labelledby="daftar-dokter-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-4 py-5 sm:px-6">
            <div class="mb-4">
                <h2 id="daftar-dokter-heading" class="text-lg font-bold text-slate-900 sm:text-xl">Daftar Dokter</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $dokters->count() }} dokter ditampilkan</p>
            </div>

            <form action="{{ route('dokter.index') }}" method="GET" role="search" class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(12rem,0.45fr)_auto_auto]">
                <div class="relative">
                    <label for="q" class="sr-only">Cari dokter</label>
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">⌕</span>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ request('q') }}"
                        placeholder="Cari nama, SIP, spesialisasi, kontak..."
                        autocomplete="off"
                        class="min-h-11 w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-100"
                    >
                </div>
                <div>
                    <label for="spesialisasi" class="sr-only">Filter spesialisasi</label>
                    <select id="spesialisasi" name="spesialisasi" class="min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-100">
                        <option value="">Semua spesialisasi</option>
                        @foreach ($spesialisasiList as $spesialisasi)
                            <option value="{{ $spesialisasi }}" {{ request('spesialisasi') == $spesialisasi ? 'selected' : '' }}>
                                {{ $spesialisasi }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="min-h-11 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                    Terapkan
                </button>
                @if (request('q') || request('spesialisasi'))
                    <a href="{{ route('dokter.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
                @endif
            </form>
        </div>

        @if ($dokters->isEmpty())
            <div class="px-4 py-14 text-center sm:px-6">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-2xl text-slate-500" aria-hidden="true">⌕</span>
                <h3 class="mt-4 font-semibold text-slate-900">{{ $total == 0 ? 'Belum ada data dokter' : 'Dokter tidak ditemukan' }}</h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $total == 0 ? 'Tambahkan data dokter untuk mulai mengisi daftar.' : 'Coba ubah kata kunci atau filter spesialisasi.' }}
                </p>
            </div>
        @else
            {{-- Tampilan HP (kartu) --}}
            <ul class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 md:hidden" aria-label="Daftar dokter">
                @foreach ($dokters as $dokter)
                    <li class="rounded-xl border border-slate-200 bg-white p-4 transition hover:border-blue-200 hover:shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-semibold leading-6 text-slate-900">{{ $dokter->nama }}</h3>
                            <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $dokter->spesialisasi }}</span>
                        </div>
                        <dl class="mt-4 grid grid-cols-1 gap-3 border-t border-slate-100 pt-3 text-sm">
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Nomor SIP</dt>
                                <dd class="mt-1 break-all font-medium text-slate-800">{{ $dokter->sip }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Kontak</dt>
                                <dd class="mt-1 break-all font-medium text-slate-800">{{ $dokter->kontak }}</dd>
                            </div>
                        </dl>
                        <div class="mt-4 flex gap-2 border-t border-slate-100 pt-3">
                            <a href="{{ route('dokter.edit', $dokter->id) }}" class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>

                            @if (auth()->user()->role == 'admin')
                                <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data dokter ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800 hover:bg-red-200">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- Tampilan laptop (tabel) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <caption class="sr-only">Daftar dokter yang terdaftar di Klinik Rawat Jalan</caption>
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Nama dokter</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Nomor SIP</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Spesialisasi</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Kontak</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($dokters as $dokter)
                            <tr class="transition hover:bg-blue-50/50">
                                <th scope="row" class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">{{ $dokter->nama }}</th>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $dokter->sip }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $dokter->spesialisasi }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $dokter->kontak }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('dokter.edit', $dokter->id) }}" class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>

                                        @if (auth()->user()->role == 'admin')
                                            <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data dokter ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800 hover:bg-red-200">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>
@endsection