<x-layouts.student :title="$pageTitle">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Temukan barang</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">{{ $pageTitle }}</h1>
            <p class="mt-2 text-sm text-slate-500">Cari laporan barang di lingkungan SMK Global Indonesia.</p>
        </div>
        <p class="text-sm text-slate-500"><span class="font-semibold text-slate-900">{{ $laporans->total() }}</span> laporan ditemukan</p>
    </div>

    <nav class="mb-6 flex gap-2 overflow-x-auto pb-1" aria-label="Jenis daftar barang">
        <a href="{{ route('siswa.barang.index') }}" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition {{ ! $forcedJenis ? 'bg-blue-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100' }}">Semua barang</a>
        <a href="{{ route('siswa.barang.hilang') }}" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition {{ $forcedJenis === 'hilang' ? 'bg-blue-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100' }}">Barang dicari</a>
        <a href="{{ route('siswa.barang.ditemukan') }}" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition {{ $forcedJenis === 'ditemukan' ? 'bg-blue-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100' }}">Barang ditemukan</a>
    </nav>

    <form action="{{ route('siswa.barang.index') }}" method="GET" class="mb-8 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[minmax(220px,1.5fr)_repeat(3,minmax(140px,1fr))_auto] lg:items-end">
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="q" class="mb-2 block text-xs font-semibold text-slate-600">Nama barang</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: dompet hitam" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
            </div>
            <div>
                <label for="kategori" class="mb-2 block text-xs font-semibold text-slate-600">Kategori</label>
                <select id="kategori" name="kategori" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoriList as $kategori)
                        <option value="{{ $kategori }}" @selected(($filters['kategori'] ?? '') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jenis" class="mb-2 block text-xs font-semibold text-slate-600">Jenis laporan</label>
                <select id="jenis" name="jenis" @disabled($forcedJenis) class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 disabled:bg-slate-100">
                    <option value="">Semua jenis</option>
                    <option value="hilang" @selected(($filters['jenis'] ?? '') === 'hilang')>Barang dicari</option>
                    <option value="ditemukan" @selected(($filters['jenis'] ?? '') === 'ditemukan')>Barang ditemukan</option>
                </select>
                @if ($forcedJenis)<input type="hidden" name="jenis" value="{{ $forcedJenis }}">@endif
            </div>
            <div>
                <label for="status" class="mb-2 block text-xs font-semibold text-slate-600">Status</label>
                <select id="status" name="status" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    <option value="">Semua status</option>
                    <option value="published" @selected(($filters['status'] ?? '') === 'published')>Dipublikasikan</option>
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-2 lg:col-span-1">
                <x-ui.button type="submit" class="flex-1">Terapkan</x-ui.button>
                <x-ui.button :href="$forcedJenis ? route('siswa.barang.'.($forcedJenis === 'hilang' ? 'hilang' : 'ditemukan')) : route('siswa.barang.index')" variant="secondary" aria-label="Hapus filter">Reset</x-ui.button>
            </div>
        </div>
        <p class="mt-4 flex items-center gap-2 text-xs text-slate-500"><svg viewBox="0 0 20 20" fill="none" class="h-4 w-4" aria-hidden="true"><path d="M4 6h12M6.5 10h7M8.5 14h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>Diurutkan dari tanggal kejadian terbaru.</p>
    </form>

    @if ($laporans->count() > 0)
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($laporans as $laporan)
                <x-item-card :report="$laporan" />
            @endforeach
        </div>
        <div class="mt-8">{{ $laporans->links() }}</div>
    @else
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-800">
                <svg viewBox="0 0 24 24" fill="none" class="h-7 w-7" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            </span>
            <h2 class="mt-4 text-lg font-semibold text-slate-900">Belum ada barang yang cocok</h2>
            <p class="mx-auto mt-1 max-w-md text-sm leading-6 text-slate-500">Coba ubah kata pencarian atau filter. Laporan baru akan muncul di halaman ini setelah tersedia.</p>
            <x-ui.button :href="$forcedJenis ? route('siswa.barang.'.($forcedJenis === 'hilang' ? 'hilang' : 'ditemukan')) : route('siswa.barang.index')" variant="secondary" class="mt-5">Bersihkan filter</x-ui.button>
        </div>
    @endif
</x-layouts.student>
