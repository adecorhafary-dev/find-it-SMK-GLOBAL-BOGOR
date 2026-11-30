<x-layouts.student title="Laporan saya">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Aktivitas akun</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Laporan saya</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Pantau status dan hasil peninjauan laporan barangmu.</p>
        </div>
        <x-ui.button :href="route('siswa.laporan.create')">Buat laporan <span aria-hidden="true">+</span></x-ui.button>
    </div>

    @if ($laporans->count() > 0)
        <div class="space-y-4">
            @foreach ($laporans as $laporan)
                @php
                    $handoverReadyClaim = $laporan->klaims->first(fn ($claim) => $claim->pelapor_confirmed_at && $claim->pengaju_confirmed_at);
                @endphp
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <div class="flex h-20 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-100">
                            @if ($laporan->foto)
                                <img src="{{ asset('storage/'.$laporan->foto) }}" alt="Foto {{ $laporan->barang->nama_barang }}" loading="lazy" class="h-full w-full object-cover">
                            @else
                                <svg viewBox="0 0 64 64" fill="none" class="h-9 w-9 text-blue-900/40" aria-hidden="true"><rect x="11" y="14" width="42" height="36" rx="8" stroke="currentColor" stroke-width="2.5"/><circle cx="24" cy="27" r="4" stroke="currentColor" stroke-width="2.5"/><path d="m15 44 12-11 8 7 6-5 8 8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-semibold text-slate-950">{{ $laporan->barang->nama_barang }}</h2>
                                <x-status-badge :status="$laporan->status" />
                            </div>
                            <p class="mt-1 text-sm text-slate-500">{{ $laporan->jenis_laporan === 'hilang' ? 'Barang hilang' : 'Barang ditemukan' }} · {{ $laporan->barang->kategori }}</p>
                            <p class="mt-2 text-xs text-slate-500">Kejadian {{ $laporan->tanggal_kejadian->format('d/m/Y') }} · Dikirim {{ $laporan->tanggal_laporan->format('d/m/Y') }}</p>
                            @if ($laporan->status === 'rejected' && $laporan->catatan_admin)
                                <p class="mt-3 rounded-xl bg-rose-50 px-3 py-2 text-sm leading-5 text-rose-800"><span class="font-semibold">Catatan admin:</span> {{ $laporan->catatan_admin }}</p>
                            @endif
                            @if ($laporan->status === 'pending')
                                <p class="mt-2 text-xs text-amber-700">Menunggu peninjauan admin. Laporan belum terlihat di daftar barang.</p>
                            @endif
                            @if ($laporan->status === 'completed')
                                <p class="mt-2 text-xs text-emerald-700">Postingan telah diselesaikan. Riwayat dan klaim tetap tersimpan.</p>
                            @endif
                        </div>
                        <div class="flex shrink-0 flex-col gap-2">
                            <x-ui.button :href="route('siswa.barang.show', $laporan)" variant="secondary">Lihat status</x-ui.button>
                            @if ($laporan->status === 'published' && $handoverReadyClaim)
                                <form method="POST" action="{{ route('siswa.laporan.complete', $laporan) }}" onsubmit="return confirm('Selesaikan postingan ini? Postingan tidak lagi tampil sebagai barang aktif, tetapi riwayat tetap tersimpan.')">
                                    @csrf
                                    <x-ui.button type="submit" class="w-full">Selesaikan postingan</x-ui.button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $laporans->links() }}</div>
    @else
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-800"><svg viewBox="0 0 20 20" fill="none" class="h-7 w-7" aria-hidden="true"><path d="M5 3.5h7l3 3v10H5v-13Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M12 3.5v3h3M7.5 10h5M7.5 13h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
            <h2 class="mt-4 text-lg font-semibold text-slate-900">Belum ada laporan dari kamu</h2>
            <p class="mt-1 text-sm text-slate-500">Laporan yang kamu kirim akan tampil di sini beserta status verifikasinya.</p>
            <x-ui.button :href="route('siswa.laporan.create')" class="mt-5">Buat laporan pertama</x-ui.button>
        </div>
    @endif
</x-layouts.student>
