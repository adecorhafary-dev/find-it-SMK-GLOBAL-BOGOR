<x-layouts.student title="Dashboard siswa">
    <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-blue-950 via-blue-900 to-slate-900 px-6 py-8 text-white shadow-xl shadow-blue-950/10 sm:px-9 sm:py-10 lg:px-12">
        <div class="grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium text-blue-100 ring-1 ring-white/15">
                    <span class="h-1.5 w-1.5 rounded-full bg-sky-300"></span>
                    Komunitas SMK Global Indonesia
                </p>
                <h1 class="mt-5 text-3xl font-semibold tracking-tight sm:text-4xl">Halo, {{ auth()->user()->nama }} <span aria-hidden="true">👋</span></h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-blue-100/80 sm:text-base">Selamat datang di FindIt. Cari barang yang tertinggal atau bantu teman menemukan barangnya kembali.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-ui.button :href="route('siswa.barang.index')" class="border-white/20 bg-blue-100 text-blue-950 hover:bg-blue-50 focus:ring-white/30">Jelajahi barang <span aria-hidden="true">→</span></x-ui.button>
                    <x-ui.button :href="route('siswa.laporan.create')" variant="secondary" class="border-white/20 bg-white/10 text-white hover:bg-white/15 focus:ring-white/20">Buat laporan <span aria-hidden="true">+</span></x-ui.button>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3 lg:min-w-72">
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10 backdrop-blur">
                    <p class="text-2xl font-semibold tracking-tight">{{ number_format($totalLaporan) }}</p>
                    <p class="mt-1 text-xs text-blue-100/75">Semua</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10 backdrop-blur">
                    <p class="text-2xl font-semibold tracking-tight">{{ number_format($jumlahHilang) }}</p>
                    <p class="mt-1 text-xs text-blue-100/75">Dicari</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10 backdrop-blur">
                    <p class="text-2xl font-semibold tracking-tight">{{ number_format($jumlahDitemukan) }}</p>
                    <p class="mt-1 text-xs text-blue-100/75">Ditemukan</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-8 rounded-2xl border border-blue-100 bg-blue-50/80 p-4 sm:flex sm:items-start sm:gap-4 sm:p-5" aria-label="Informasi FindIt">
        <span class="mb-3 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-blue-800 shadow-sm sm:mb-0">
            <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5" aria-hidden="true"><circle cx="10" cy="10" r="7.2" stroke="currentColor" stroke-width="1.5"/><path d="M10 9v4M10 6.5h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </span>
        <div>
            <h2 class="text-sm font-semibold text-blue-950">Temukan dengan aman dan saling menghargai</h2>
            <p class="mt-1 text-sm leading-6 text-blue-900/70">Periksa detail dan lokasi barang sebelum menghubungi pelapor. Informasi pribadi pelapor tetap kami jaga.</p>
        </div>
    </section>

    <section class="mt-10">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Jelajahi</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-950">Temukan yang kamu cari</h2>
            </div>
            <a href="{{ route('siswa.barang.index') }}" class="hidden text-sm font-semibold text-blue-800 hover:text-blue-950 sm:inline-flex">Lihat semua barang <span class="ml-1" aria-hidden="true">→</span></a>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <a href="{{ route('siswa.barang.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><svg viewBox="0 0 20 20" fill="none" class="h-5 w-5" aria-hidden="true"><rect x="3" y="3" width="5.5" height="5.5" rx="1" stroke="currentColor" stroke-width="1.5"/><rect x="11.5" y="3" width="5.5" height="5.5" rx="1" stroke="currentColor" stroke-width="1.5"/><rect x="3" y="11.5" width="5.5" height="5.5" rx="1" stroke="currentColor" stroke-width="1.5"/><rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1" stroke="currentColor" stroke-width="1.5"/></svg></span>
                <h3 class="mt-4 text-sm font-semibold text-slate-900">Semua barang</h3>
                <p class="mt-1 text-xs text-slate-500">Jelajahi semua laporan</p>
            </a>
            <a href="{{ route('siswa.barang.hilang') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-800"><svg viewBox="0 0 20 20" fill="none" class="h-5 w-5" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5" stroke="currentColor" stroke-width="1.5"/><path d="m12.5 12.5 4 4M6.5 8.5h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
                <h3 class="mt-4 text-sm font-semibold text-slate-900">Barang dicari</h3>
                <p class="mt-1 text-xs text-slate-500">Bantu temukan barang hilang</p>
            </a>
            <a href="{{ route('siswa.barang.ditemukan') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-800"><svg viewBox="0 0 20 20" fill="none" class="h-5 w-5" aria-hidden="true"><path d="M10 17s6-4.5 6-9a6 6 0 1 0-12 0c0 4.5 6 9 6 9Z" stroke="currentColor" stroke-width="1.5"/><path d="m7.5 8.5 1.7 1.7 3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <h3 class="mt-4 text-sm font-semibold text-slate-900">Barang ditemukan</h3>
                <p class="mt-1 text-xs text-slate-500">Lihat barang yang ditemukan</p>
            </a>
            <a href="{{ route('siswa.laporan.create') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-200 text-slate-500"><svg viewBox="0 0 20 20" fill="none" class="h-5 w-5" aria-hidden="true"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                <h3 class="mt-4 text-sm font-semibold text-slate-700">Buat laporan</h3>
                <p class="mt-1 text-xs text-slate-500">Laporkan barang hilang atau temuan</p>
            </a>
            <a href="{{ route('siswa.laporan.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-200 text-slate-500"><svg viewBox="0 0 20 20" fill="none" class="h-5 w-5" aria-hidden="true"><path d="M4 5.5h12M4 10h12M4 14.5h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M3 3h14v14H3z" stroke="currentColor" stroke-width="1.3"/></svg></span>
                <h3 class="mt-4 text-sm font-semibold text-slate-700">Riwayat laporan</h3>
                <p class="mt-1 text-xs text-slate-500">Pantau status laporanmu</p>
            </a>
        </div>
    </section>

    <section class="mt-10">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Dari komunitas</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-950">Laporan terbaru</h2>
            </div>
            <a href="{{ route('siswa.barang.index') }}" class="text-sm font-semibold text-blue-800 hover:text-blue-950">Jelajahi <span class="ml-1" aria-hidden="true">→</span></a>
        </div>
        @if ($laporanTerbaru->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($laporanTerbaru as $laporan)
                    <x-item-card :report="$laporan" />
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                <p class="font-semibold text-slate-800">Belum ada laporan barang</p>
                <p class="mt-1 text-sm text-slate-500">Laporan yang sudah tersedia akan muncul di sini.</p>
            </div>
        @endif
    </section>
</x-layouts.student>
