@php
    $user = auth()->user();
    $activeBase = 'rounded-xl px-3 py-2 text-sm font-medium transition';
    $activeClass = 'bg-blue-50 text-blue-800';
    $idleClass = 'text-slate-600 hover:bg-slate-100 hover:text-slate-950';
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-18 items-center gap-4 py-3">
            <a href="{{ route('dashboard.siswa') }}" class="flex shrink-0 items-center gap-2.5" aria-label="FindIt dashboard">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-900 text-white shadow-sm shadow-blue-950/15">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" aria-hidden="true"><path d="M10.8 19a7.2 7.2 0 1 0 0-14.4 7.2 7.2 0 0 0 0 14.4Z" stroke="currentColor" stroke-width="1.8"/><path d="m16.1 16.1 4.4 4.4M8 10.8h5.6M10.8 8v5.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
                <span class="text-xl font-bold tracking-tight text-slate-950">Find<span class="text-blue-700">It</span></span>
            </a>

            <form action="{{ route('siswa.barang.index') }}" method="GET" role="search" class="ml-auto hidden w-full max-w-sm lg:block">
                <label for="navbar-search" class="sr-only">Cari nama barang</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.8" stroke="currentColor" stroke-width="1.6"/><path d="m13.2 13.2 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    <input id="navbar-search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari barang..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                </div>
            </form>

            <details class="group relative ml-auto shrink-0 lg:ml-0">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl p-1.5 pr-2 transition hover:bg-slate-100 [&::-webkit-details-marker]:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-900">{{ mb_strtoupper(mb_substr($user->nama, 0, 1)) }}</span>
                    <span class="hidden max-w-32 text-left sm:block"><span class="block truncate text-sm font-semibold text-slate-800">{{ $user->nama }}</span><span class="block text-xs text-slate-500">Siswa</span></span>
                    <svg class="h-4 w-4 text-slate-400 transition group-open:rotate-180" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </summary>
                <div class="absolute right-0 mt-2 w-60 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10">
                    <div class="border-b border-slate-100 px-3 py-2.5">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $user->nama }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-blue-800">Keluar dari akun</button>
                    </form>
                </div>
            </details>

            <button type="button" data-nav-toggle aria-expanded="false" aria-controls="student-mobile-nav" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 lg:hidden" aria-label="Buka menu navigasi">
                <svg data-menu-open class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3 5h14M3 10h14M3 15h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <svg data-menu-close class="hidden h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            </button>
        </div>

        <nav class="hidden items-center gap-1 border-t border-slate-100 py-2 lg:flex" aria-label="Navigasi utama">
            <a href="{{ route('dashboard.siswa') }}" class="{{ $activeBase }} {{ request()->routeIs('dashboard.siswa') ? $activeClass : $idleClass }}">Dashboard</a>
            <a href="{{ route('siswa.barang.index') }}" class="{{ $activeBase }} {{ request()->routeIs('siswa.barang.index') || request()->routeIs('siswa.barang.show') ? $activeClass : $idleClass }}">Semua barang</a>
            <a href="{{ route('siswa.barang.hilang') }}" class="{{ $activeBase }} {{ request()->routeIs('siswa.barang.hilang') ? $activeClass : $idleClass }}">Barang dicari</a>
            <a href="{{ route('siswa.barang.ditemukan') }}" class="{{ $activeBase }} {{ request()->routeIs('siswa.barang.ditemukan') ? $activeClass : $idleClass }}">Barang ditemukan</a>
            <a href="{{ route('siswa.laporan.create') }}" class="{{ $activeBase }} {{ request()->routeIs('siswa.laporan.create') ? $activeClass : $idleClass }}">Buat laporan</a>
            <a href="{{ route('siswa.laporan.index') }}" class="{{ $activeBase }} {{ request()->routeIs('siswa.laporan.index') ? $activeClass : $idleClass }}">Laporan saya</a>
            <a href="{{ route('siswa.klaim.index') }}" class="{{ $activeBase }} {{ request()->routeIs('siswa.klaim.index') ? $activeClass : $idleClass }}">Riwayat klaim</a>
        </nav>

        <nav id="student-mobile-nav" data-nav-menu class="hidden space-y-1 border-t border-slate-100 py-3 lg:hidden" aria-label="Navigasi mobile">
            <form action="{{ route('siswa.barang.index') }}" method="GET" role="search" class="relative mb-2">
                <label for="mobile-search" class="sr-only">Cari nama barang</label>
                <input id="mobile-search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari barang..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </form>
            <a href="{{ route('dashboard.siswa') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('dashboard.siswa') ? $activeClass : $idleClass }}">Dashboard</a>
            <a href="{{ route('siswa.barang.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('siswa.barang.index') || request()->routeIs('siswa.barang.show') ? $activeClass : $idleClass }}">Semua barang</a>
            <a href="{{ route('siswa.barang.hilang') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('siswa.barang.hilang') ? $activeClass : $idleClass }}">Barang dicari</a>
            <a href="{{ route('siswa.barang.ditemukan') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('siswa.barang.ditemukan') ? $activeClass : $idleClass }}">Barang ditemukan</a>
            <a href="{{ route('siswa.laporan.create') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('siswa.laporan.create') ? $activeClass : $idleClass }}">Buat laporan</a>
            <a href="{{ route('siswa.laporan.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('siswa.laporan.index') ? $activeClass : $idleClass }}">Laporan saya</a>
            <a href="{{ route('siswa.klaim.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('siswa.klaim.index') ? $activeClass : $idleClass }}">Riwayat klaim</a>
        </nav>
    </div>
</header>
