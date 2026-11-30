@php
    $navClass = 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition';
    $activeClass = 'bg-blue-800 text-white shadow-sm shadow-blue-950/20';
    $idleClass = 'text-slate-300 hover:bg-slate-800 hover:text-white';
@endphp

<aside id="admin-sidebar" data-admin-sidebar class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-slate-950 text-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
    <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-700 text-lg font-bold">F</span>
        <div><p class="text-lg font-bold tracking-tight">FindIt</p><p class="text-[11px] text-slate-400">ADMIN PANEL</p></div>
        <button type="button" data-admin-nav-close class="ml-auto rounded-lg p-2 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup navigasi">✕</button>
    </div>
    <div class="border-b border-white/10 px-5 py-5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Workspace</p>
        <p class="mt-1 text-sm font-medium text-slate-200">SMK Global Indonesia</p>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto p-4" aria-label="Menu admin">
        <p class="mb-2 px-3 pt-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Ringkasan</p>
        <a href="{{ route('dashboard.admin') }}" class="{{ $navClass }} {{ request()->routeIs('dashboard.admin') ? $activeClass : $idleClass }}"><span class="w-5 text-center">▦</span>Dashboard</a>
        <p class="mb-2 mt-7 px-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Kelola data</p>
        <a href="{{ route('admin.barang.index') }}" class="{{ $navClass }} {{ request()->routeIs('admin.barang.*') ? $activeClass : $idleClass }}"><span class="w-5 text-center">◇</span>Data barang</a>
        <a href="{{ route('admin.laporan.index') }}" class="{{ $navClass }} {{ request()->routeIs('admin.laporan.index', 'admin.laporan.show') ? $activeClass : $idleClass }}"><span class="w-5 text-center">▤</span>Semua laporan</a>
        <a href="{{ route('admin.laporan.pending') }}" class="{{ $navClass }} {{ request()->routeIs('admin.laporan.pending') ? $activeClass : $idleClass }}"><span class="w-5 text-center">◷</span>Verifikasi laporan</a>
        <a href="{{ route('admin.klaim.index') }}" class="{{ $navClass }} {{ request()->routeIs('admin.klaim.index', 'admin.klaim.show') ? $activeClass : $idleClass }}"><span class="w-5 text-center">⌑</span>Semua klaim</a>
        <a href="{{ route('admin.klaim.pending') }}" class="{{ $navClass }} {{ request()->routeIs('admin.klaim.pending') ? $activeClass : $idleClass }}"><span class="w-5 text-center">◷</span>Verifikasi klaim</a>
        <p class="mb-2 mt-7 px-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500">Audit</p>
        <a href="{{ route('admin.activity.index') }}" class="{{ $navClass }} {{ request()->routeIs('admin.activity.*') ? $activeClass : $idleClass }}"><span class="w-5 text-center">◴</span>Riwayat aktivitas</a>
    </nav>
    <div class="border-t border-white/10 p-4">
        <p class="rounded-xl bg-white/5 px-3 py-3 text-xs leading-5 text-slate-400">Gunakan panel ini untuk meninjau laporan dan klaim dengan cermat.</p>
    </div>
</aside>
<div data-admin-overlay class="fixed inset-0 z-30 hidden bg-slate-950/50 lg:hidden"></div>
