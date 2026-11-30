<x-layouts.admin title="Detail barang">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div><a href="{{ route('admin.barang.index') }}" class="text-sm font-medium text-blue-800 hover:text-blue-950">← Kembali ke data barang</a><h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-950">{{ $barang->nama_barang }}</h2><p class="mt-1 text-sm text-slate-500">Detail katalog dan seluruh laporan yang terkait.</p></div>
        <a href="{{ route('admin.barang.edit', $barang) }}" class="rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Edit barang</a>
    </div>
    <div class="grid gap-6 xl:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Informasi barang</p>
            <dl class="mt-5 space-y-4">
                <div><dt class="text-xs font-semibold text-slate-400">Nama barang</dt><dd class="mt-1 font-semibold text-slate-900">{{ $barang->nama_barang }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-400">Kategori</dt><dd class="mt-1 text-sm text-slate-700">{{ $barang->kategori }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-400">Merk</dt><dd class="mt-1 text-sm text-slate-700">{{ $barang->merk ?: '—' }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-400">Deskripsi</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $barang->deskripsi }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-400">Dibuat</dt><dd class="mt-1 text-sm text-slate-700">{{ $barang->created_at->format('d/m/Y H:i') }}</dd></div>
            </dl>
        </section>
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4"><h3 class="font-semibold text-slate-950">Laporan terkait</h3><p class="mt-1 text-xs text-slate-500">{{ $barang->laporans->count() }} laporan · data historis tidak dihapus</p></div>
            @if ($barang->laporans->count())
                <div class="divide-y divide-slate-100">
                    @foreach ($barang->laporans as $laporan)
                        <a href="{{ route('admin.laporan.show', $laporan) }}" class="flex flex-col gap-2 px-5 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-sm font-semibold text-slate-900">{{ $laporan->jenis_laporan === 'hilang' ? 'Barang hilang' : 'Barang ditemukan' }}</p><p class="mt-1 text-xs text-slate-500">{{ $laporan->pelapor->nama }} · {{ $laporan->tanggal_laporan->format('d/m/Y') }}</p></div><x-status-badge :status="$laporan->status" /></a>
                    @endforeach
                </div>
            @else
                <p class="px-5 py-10 text-center text-sm text-slate-500">Belum terhubung ke laporan.</p>
            @endif
        </section>
    </div>
</x-layouts.admin>
