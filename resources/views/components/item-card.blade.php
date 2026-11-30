@props(['report'])

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[0.03] transition duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-slate-900/[0.07]">
    <a href="{{ route('siswa.barang.show', $report) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100" aria-label="Lihat detail {{ $report->barang->nama_barang }}">
        @if ($report->foto)
            <img src="{{ asset('storage/'.$report->foto) }}" alt="Foto {{ $report->barang->nama_barang }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-blue-50 to-slate-100 text-blue-900/50">
                <svg viewBox="0 0 64 64" fill="none" class="h-16 w-16" aria-hidden="true"><rect x="11" y="14" width="42" height="36" rx="8" stroke="currentColor" stroke-width="2.5"/><circle cx="24" cy="27" r="4" stroke="currentColor" stroke-width="2.5"/><path d="m15 44 12-11 8 7 6-5 8 8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        @endif
        <span class="absolute left-3 top-3 rounded-full px-2.5 py-1 text-xs font-semibold shadow-sm {{ $report->jenis_laporan === 'hilang' ? 'bg-white/95 text-blue-900' : 'bg-emerald-600 text-white' }}">{{ $report->jenis_laporan === 'hilang' ? 'Dicari' : 'Ditemukan' }}</span>
    </a>
    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <div class="mb-2 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="truncate text-lg font-semibold tracking-tight text-slate-950">{{ $report->barang->nama_barang }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $report->barang->kategori }}</p>
            </div>
            <x-status-badge :status="$report->status" class="shrink-0" />
        </div>
        <div class="mt-2 space-y-2 text-sm text-slate-500">
            <p class="flex items-center gap-2 truncate">
                <svg class="h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M16 8.3c0 4.5-6 9-6 9s-6-4.5-6-9a6 6 0 1 1 12 0Z" stroke="currentColor" stroke-width="1.5"/><circle cx="10" cy="8" r="2" stroke="currentColor" stroke-width="1.5"/></svg>
                {{ $report->lokasi }}
            </p>
            <p class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="3.2" y="4.5" width="13.6" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M6.5 3v3M13.5 3v3M3.5 8h13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                {{ $report->tanggal_kejadian->format('d/m/Y') }}
            </p>
        </div>
        <x-ui.button :href="route('siswa.barang.show', $report)" variant="secondary" class="mt-5 w-full">Lihat detail <span aria-hidden="true">→</span></x-ui.button>
    </div>
</article>
