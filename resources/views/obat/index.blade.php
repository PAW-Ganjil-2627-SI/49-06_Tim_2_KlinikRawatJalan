@extends('layout')

@section('title', 'Katalog Farmasi')
@section('menu', 'Katalog Farmasi')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
    <div class="mb-7 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-blue-700">Sistem Informasi Klinik</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Katalog Farmasi - Master Data Obat</h1>
        </div>
        <a href="{{ route('tabel_obat.tambah') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-blue-800 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <span aria-hidden="true" class="text-lg leading-none">+</span>
            Tambah data obat
        </a>
    </div>

    @if (session('success'))
        <p class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
            {{ session('success') }}
        </p>
    @endif

    <section aria-label="Ringkasan data obat" class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <article class="flex items-center gap-4 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div>
                <p class="text-sm font-medium text-slate-500">Total obat terdaftar</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $total }}</p>
            </div>
        </article>
        <article class="flex items-center gap-4 rounded-2xl border border-violet-100 bg-white p-5 shadow-sm">
            <div>
                <p class="text-sm font-medium text-slate-500">Kategori tersedia</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $kategoriList->count() }}</p>
            </div>
        </article>
    </section>

    <section aria-labelledby="daftar-obat-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-4 py-5 sm:px-6">
            <div class="mb-4">
                <h2 id="daftar-obat-heading" class="text-lg font-bold text-slate-900 sm:text-xl">Daftar Obat</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $obat->count() }} obat ditampilkan</p>
            </div>

            <form action="{{ route('tabel_obat.index') }}" method="GET" role="search" class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(12rem,0.45fr)_auto_auto]">
                <div class="relative">
                    <label for="cari" class="sr-only">Cari obat</label>
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">⌕</span>
                    <input
                        id="cari"
                        name="cari"
                        type="search"
                        value="{{ request('cari') }}"
                        placeholder="Cari nama obat, kategori, sediaan, pabrikan..."
                        autocomplete="off"
                        class="min-h-11 w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-100"
                    >
                </div>
                <div>
                    <label for="kategori" class="sr-only">Filter kategori</label>
                    <select id="kategori" name="kategori" class="min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-100">
                        <option value="">Semua kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="min-h-11 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                    Terapkan
                </button>
                @if (request('cari') || request('kategori'))
                    <a href="{{ route('tabel_obat.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
                @endif
            </form>
        </div>

        @if ($obat->isEmpty())
            <div class="px-4 py-14 text-center sm:px-6">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-2xl text-slate-500" aria-hidden="true">⌕</span>
                <h3 class="mt-4 font-semibold text-slate-900">{{ $total == 0 ? 'Belum ada data obat' : 'Obat tidak ditemukan' }}</h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $total == 0 ? 'Tambahkan data obat untuk mulai mengisi katalog.' : 'Coba ubah kata kunci atau filter kategori.' }}
                </p>
            </div>
        @else
        
            <ul class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 md:hidden" aria-label="Daftar obat">
                @foreach ($obat as $row)
                    <li class="rounded-xl border border-slate-200 bg-white p-4 transition hover:border-blue-200 hover:shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-semibold leading-6 text-slate-900">{{ $row->nama_obat }}</h3>
                            <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $row->sediaan }}</span>
                        </div>
                        <dl class="mt-4 grid grid-cols-1 gap-3 border-t border-slate-100 pt-3 text-sm">
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Kategori</dt>
                                <dd class="mt-1 break-all font-medium text-slate-800">{{ $row->kategori }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Pabrikan</dt>
                                <dd class="mt-1 break-all font-medium text-slate-800">{{ $row->pabrikan }}</dd>
                            </div>
                        </dl>
                        <div class="mt-4 flex gap-2 border-t border-slate-100 pt-3">
                            @auth
                                <a href="{{ route('tabel_obat.edit', $row->id) }}" class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>

                                @if (auth()->user()->role == 'admin')
                                    <form action="{{ route('tabel_obat.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800 hover:bg-red-200">Hapus</button>
                                    </form>
                                @endif
                            @else
                                <span class="text-xs italic text-slate-400">Silakan login</span>
                            @endauth
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <caption class="sr-only">Daftar obat yang terdaftar di Klinik Rawat Jalan</caption>
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-semibold">No</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Nama Obat</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Kategori</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Sediaan</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Pabrikan</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($obat as $index => $row)
                            <tr class="transition hover:bg-blue-50/50">
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-900">{{ $index + 1 }}</td>
                                <th scope="row" class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">{{ $row->nama_obat }}</th>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $row->kategori }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $row->sediaan }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $row->pabrikan }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @auth
                                        <div class="flex gap-2">
                                            <a href="{{ route('tabel_obat.edit', $row->id) }}" class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>

                                            @if (auth()->user()->role == 'admin')
                                                <form action="{{ route('tabel_obat.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-800 hover:bg-red-200">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs italic text-slate-400">Silakan login</span>
                                    @endauth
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