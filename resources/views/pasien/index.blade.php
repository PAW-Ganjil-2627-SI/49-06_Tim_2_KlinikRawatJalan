@extends('layout')

@section('title', 'Master Data Pasien')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
    <div class="mb-7 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-blue-700">Administrasi klinik</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Master Data Pasien</h1>
        </div>
        <a href="{{ route('pasien.create') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-blue-800 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <span aria-hidden="true" class="text-lg leading-none">+</span>
            Tambah pasien
        </a>
    </div>

    @if (session('success'))
        <p class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
            {{ session('success') }}
        </p>
    @endif

    <section aria-label="Ringkasan data pasien" class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <article class="flex items-center gap-4 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div>
                <p class="text-sm font-medium text-slate-500">Total pasien terdaftar</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $pasiens->count() }}</p>
            </div>
        </article>
    </section>

    <section aria-labelledby="daftar-pasien-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-4 py-5 sm:px-6">
            <h2 id="daftar-pasien-heading" class="text-lg font-bold text-slate-900 sm:text-xl">Daftar Pasien</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola data pasien rawat jalan dengan mudah dan cepat.</p>
        </div>

        @if ($pasiens->isEmpty())
            <div class="px-4 py-14 text-center sm:px-6">
                <h3 class="font-semibold text-slate-900">Belum ada data pasien</h3>
                <p class="mt-1 text-sm text-slate-500">Tambahkan data pasien untuk mulai mengisi daftar.</p>
            </div>
        @else
            {{-- Tampilan HP (kartu) --}}
            <ul class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 md:hidden" aria-label="Daftar pasien">
                @foreach ($pasiens as $pasien)
                    <li class="rounded-xl border border-slate-200 bg-white p-4 transition hover:border-blue-200 hover:shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-semibold leading-6 text-slate-900">{{ $pasien->nama }}</h3>
                            <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $pasien->jenis_kelamin }}</span>
                        </div>
                        <dl class="mt-4 grid grid-cols-1 gap-3 border-t border-slate-100 pt-3 text-sm">
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">NIK</dt>
                                <dd class="mt-1 break-all font-medium text-slate-800">{{ $pasien->nik }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Tanggal lahir</dt>
                                <dd class="mt-1 font-medium text-slate-800">{{ $pasien->tanggal_lahir }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">No HP</dt>
                                <dd class="mt-1 break-all font-medium text-slate-800">{{ $pasien->no_hp }}</dd>
                            </div>
                        </dl>
                        <div class="mt-4 flex gap-2 border-t border-slate-100 pt-3">
                            <a href="{{ route('pasien.edit', $pasien->id) }}" class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>

                            @if (auth()->user()->role === 'admin')
                                <form action="{{ route('pasien.destroy', $pasien->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data pasien ini?')">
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
                    <caption class="sr-only">Daftar pasien yang terdaftar di Klinik Rawat Jalan</caption>
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-semibold">No</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">NIK</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Nama pasien</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Jenis kelamin</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Tanggal lahir</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">No HP</th>
                            <th scope="col" class="px-6 py-3.5 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($pasiens as $index => $pasien)
                            <tr class="transition hover:bg-blue-50/50">
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $index + 1 }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $pasien->nik }}</td>
                                <th scope="row" class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">{{ $pasien->nama }}</th>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $pasien->jenis_kelamin }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $pasien->tanggal_lahir }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $pasien->no_hp }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('pasien.edit', $pasien->id) }}" class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</a>

                                        @if (auth()->user()->role === 'admin')
                                            <form action="{{ route('pasien.destroy', $pasien->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data pasien ini?')">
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
