<!DOCTYPE html>
<html lang="id" class="overflow-y-scroll">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Rawat Jalan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <header class="bg-gradient-to-r from-blue-800 to-blue-600 text-white shadow-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a class="flex min-w-0 items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-white" href="{{ route('tabel_obat.index') }}">
                <span class="truncate text-base font-bold tracking-wide sm:text-lg">Klinik Rawat Jalan</span>
            </a>
            <nav aria-label="Navigasi utama" class="flex shrink-0 items-center gap-3">
                <span class="rounded-full bg-white/10 px-3 py-2 text-xs font-medium sm:px-4 sm:text-sm">@yield('menu', 'Pengelolaan')</span>

                @auth
                    <span class="rounded-full bg-white/10 px-3 py-2 text-xs font-medium sm:px-4 sm:text-sm">
                        {{ auth()->user()->username ?? auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>

                {{-- Menu 4 Modul Dijadikan Satu Bar --}}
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

            {{-- Kanan: Info User & Tombol Logout Terpisah --}}
            @auth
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
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-white px-3 py-2 text-xs font-semibold text-blue-800 hover:bg-blue-50 sm:px-4 sm:text-sm">Login</a>
                @endauth
            </nav>
        </div>
    </header> 

    @yield('content')

    <footer class="mt-10 border-t border-slate-200 bg-white">
        <p class="mx-auto max-w-7xl px-4 py-5 text-center text-xs leading-5 text-slate-500 sm:px-6 lg:px-8">
            Created by Nabila Isya Putri | 102022500011 | SI4906 | Kelompok 2 | Modul C: Katalog Farmasi
        </p>
    </footer>
</body>
</html>