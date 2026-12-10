<!DOCTYPE html>
<html lang="id" class="overflow-y-scroll">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Rawat Jalan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

    @auth
        <nav class="bg-blue-700 text-white shadow-md">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                
                {{-- Kiri: Nama Aplikasi + Menu 4 Modul Terpadu --}}
                <div class="flex flex-wrap items-center gap-6">
                    <a href="{{ route('dokter.index') }}" class="text-lg font-bold tracking-tight text-white">
                        Klinik Rawat Jalan
                    </a>

                    <div class="inline-flex flex-wrap items-center rounded-lg bg-blue-800/80 p-1">
                        <a href="{{ route('dokter.index') }}"
                           class="rounded-md px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('dokter.*') ? 'bg-white font-semibold text-blue-700 shadow-sm' : 'text-blue-100 hover:bg-blue-700/60 hover:text-white' }}">
                            Dokter
                        </a>

                        <a href="{{ route('pasien.index') }}"
                           class="rounded-md px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('pasien.*') ? 'bg-white font-semibold text-blue-700 shadow-sm' : 'text-blue-100 hover:bg-blue-700/60 hover:text-white' }}">
                            Pasien
                        </a>

                        <a href="{{ route('tabel_obat.index') }}"
                           class="rounded-md px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('tabel_obat.*') ? 'bg-white font-semibold text-blue-700 shadow-sm' : 'text-blue-100 hover:bg-blue-700/60 hover:text-white' }}">
                            Farmasi &amp; Obat
                        </a>

                        <a href="{{ route('ruang.index') }}"
                           class="rounded-md px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('ruang.*') ? 'bg-white font-semibold text-blue-700 shadow-sm' : 'text-blue-100 hover:bg-blue-700/60 hover:text-white' }}">
                            Ruang Poliklinik
                        </a>
                    </div>
                </div>

                {{-- Kanan: Info User & Tombol Logout --}}
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 text-sm text-blue-100">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        <span class="font-medium text-white">{{ auth()->user()->name }}</span>
                        <span class="rounded bg-blue-900/70 px-2 py-0.5 text-xs font-semibold uppercase tracking-wide text-blue-200">
                            {{ auth()->user()->role }}
                        </span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="rounded-lg bg-rose-500 px-3.5 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-600">
                            Logout
                        </button>
                    </form>
                </div>

            </div>
        </nav>
    @endauth

    @yield('content')
    @yield('isi')
    @yield('main')

    <footer class="mt-10 border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500">
            @hasSection('footer')
            @yield('footer')
            @elseif (request()->is('dokter*'))
            Created by <strong class="text-slate-700">Gregori Paul Simangunsong</strong> | 102022530063 | SI4906 | Kelompok 2 | Modul B: Dokter &amp; Medis
            @elseif (request()->is('pasien*'))
            Created by <strong class="text-slate-700">Christian Anugrah Hadinata Saragih</strong> | 102022500350 | SI4906 | Kelompok 2 | Modul A: Pendaftaran &amp; Pasien
            @elseif (request()->is('data-obat*'))
            Created by <strong class="text-slate-700">Nabila Isya Putri</strong> | 102022500011 | SI4906 | Kelompok 2 | Modul C: Farmasi &amp; Obat
            @elseif (request()->is('ruang*') || request()->is('alat-medis*') || request()->is('alat_medis*'))
            Created by <strong class="text-slate-700">Muhammad Nadhif Wijaya</strong> | 102022500033 | SI4906 | Kelompok 2 | Modul D: Ruang Poliklinik &amp; Alat Medis
            @else
            Created by <strong class="text-slate-700">Tim 2</strong> | SI4906 | Kelompok 2 | Sistem Informasi Klinik Rawat Jalan
            @endif
        </footer>

</body>
</html>