<x-layouts.admin title="Data barang">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Katalog FindIt</p><h2 class="mt-1 text-2xl font-semibold tracking-tight text-slate-950">Manajemen barang</h2><p class="mt-1 text-sm text-slate-500">Barang terkait laporan terlindungi dari penghapusan.</p></div>
        <span class="rounded-xl bg-white px-3 py-2 text-sm text-slate-600 ring-1 ring-slate-200">{{ number_format($barangs->total()) }} barang</span>
    </div>

    <form method="GET" action="{{ route('admin.barang.index') }}" class="mb-5 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[minmax(0,1fr)_220px_auto]">
        <label class="sr-only" for="q">Cari barang atau merk</label>
        <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama barang atau merk..." class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
        <label class="sr-only" for="kategori">Kategori</label>
        <select id="kategori" name="kategori" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"><option value="">Semua kategori</option>@foreach ($kategoriList as $kategori)<option value="{{ $kategori }}" @selected(($filters['kategori'] ?? '') === $kategori)>{{ $kategori }}</option>@endforeach</select>
        <div class="flex gap-2"><button class="rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Cari</button><a href="{{ route('admin.barang.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a></div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3.5">Barang</th><th class="px-5 py-3.5">Kategori</th><th class="px-5 py-3.5">Merk</th><th class="px-5 py-3.5">Laporan</th><th class="px-5 py-3.5 text-right">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($barangs as $barang)
                        <tr class="hover:bg-slate-50/70"><td class="px-5 py-4"><a href="{{ route('admin.barang.show', $barang) }}" class="font-semibold text-slate-900 hover:text-blue-800">{{ $barang->nama_barang }}</a><p class="mt-1 max-w-md truncate text-xs text-slate-500">{{ $barang->deskripsi }}</p></td><td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $barang->kategori }}</td><td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $barang->merk ?: '—' }}</td><td class="px-5 py-4"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-800">{{ $barang->laporans_count }}</span></td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.barang.show', $barang) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-800 hover:bg-blue-50">Detail</a><a href="{{ route('admin.barang.edit', $barang) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>@if ($barang->laporans_count === 0)<form method="POST" action="{{ route('admin.barang.destroy', $barang) }}" onsubmit="return confirm('Hapus barang {{ addslashes($barang->nama_barang) }}? Tindakan ini tidak dapat dibatalkan.')">@csrf @method('DELETE')<button class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button></form>@else<span title="Barang yang memiliki laporan tidak dapat dihapus" class="cursor-not-allowed rounded-lg px-2.5 py-1.5 text-xs text-slate-300">Hapus</span>@endif</div></td></tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Tidak ada data barang yang cocok dengan pencarian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($barangs->hasPages())<div class="border-t border-slate-100 px-5 py-4">{{ $barangs->links() }}</div>@endif
    </div>
</x-layouts.admin>
