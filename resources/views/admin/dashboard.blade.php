<x-layouts.admin title="Dashboard">
    <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Ringkasan operasional</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">Selamat datang, {{ auth()->user()->nama }}</h2>
            <p class="mt-2 text-sm text-slate-500">Pantau laporan dan klaim komunitas sekolah dari satu tempat.</p>
        </div>
        <p class="text-sm text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik FindIt">
        @php
            $stats = [
                ['label' => 'Total barang', 'value' => $totalBarang, 'hint' => 'Data katalog', 'icon' => '◇', 'tone' => 'bg-blue-50 text-blue-800'],
                ['label' => 'Total laporan', 'value' => $totalLaporan, 'hint' => 'Seluruh status', 'icon' => '▤', 'tone' => 'bg-indigo-50 text-indigo-800'],
                ['label' => 'Menunggu verifikasi', 'value' => $laporanMenunggu, 'hint' => 'Laporan baru', 'icon' => '◷', 'tone' => 'bg-amber-50 text-amber-800'],
                ['label' => 'Total klaim', 'value' => $totalKlaim, 'hint' => $klaimMenunggu.' menunggu tinjauan', 'icon' => '⌑', 'tone' => 'bg-violet-50 text-violet-800'],
                ['label' => 'Klaim tertunda', 'value' => $klaimMenunggu, 'hint' => 'Perlu ditinjau admin', 'icon' => '◴', 'tone' => 'bg-orange-50 text-orange-800'],
                ['label' => 'Barang ditemukan', 'value' => $barangDitemukan, 'hint' => 'Laporan aktif', 'icon' => '⌖', 'tone' => 'bg-cyan-50 text-cyan-800'],
                ['label' => 'Barang selesai', 'value' => $barangSelesai, 'hint' => 'Tidak aktif, riwayat tersimpan', 'icon' => '✓', 'tone' => 'bg-emerald-50 text-emerald-800'],
            ];
        @endphp
        @foreach ($stats as $stat)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[0.02]">
                <div class="flex items-start justify-between gap-3">
                    <div><p class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</p><p class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">{{ number_format($stat['value']) }}</p></div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl text-lg font-bold {{ $stat['tone'] }}">{{ $stat['icon'] }}</span>
                </div>
                <p class="mt-3 text-xs text-slate-400">{{ $stat['hint'] }}</p>
            </article>
        @endforeach
    </section>

    <div class="mt-8 grid gap-6 2xl:grid-cols-[minmax(0,1.5fr)_minmax(320px,0.8fr)]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                <div><h3 class="font-semibold text-slate-950">Laporan terbaru</h3><p class="mt-1 text-xs text-slate-500">Status terbaru dari aktivitas siswa</p></div>
                <a href="{{ route('admin.laporan.index') }}" class="text-sm font-semibold text-blue-800 hover:text-blue-950">Semua laporan →</a>
            </div>
            @if ($laporanTerbaru->count())
                <div class="divide-y divide-slate-100">
                    @foreach ($laporanTerbaru as $laporan)
                        <a href="{{ route('admin.laporan.show', $laporan) }}" class="flex flex-col gap-2 px-5 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-900">{{ $laporan->barang->nama_barang }}</p><p class="mt-1 truncate text-xs text-slate-500">{{ $laporan->pelapor->nama }} · {{ $laporan->jenis_laporan === 'hilang' ? 'Hilang' : 'Ditemukan' }} · {{ $laporan->created_at->format('d/m/Y') }}</p></div>
                            <x-status-badge :status="$laporan->status" class="shrink-0" />
                        </a>
                    @endforeach
                </div>
            @else
                <p class="px-6 py-10 text-center text-sm text-slate-500">Belum ada laporan masuk.</p>
            @endif
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div><h3 class="font-semibold text-slate-950">Aktivitas admin</h3><p class="mt-1 text-xs text-slate-500">Jejak tindakan terakhir</p></div>
                <a href="{{ route('admin.activity.index') }}" class="text-sm font-semibold text-blue-800 hover:text-blue-950">Lihat semua →</a>
            </div>
            @if ($aktivitasTerbaru->count())
                <div class="divide-y divide-slate-100">
                    @foreach ($aktivitasTerbaru as $activity)
                        <div class="px-5 py-4">
                            <div class="flex items-center justify-between gap-3"><p class="text-xs font-semibold text-blue-800">{{ str_replace('_', ' ', ucfirst($activity->aktivitas)) }}</p><time class="shrink-0 text-[11px] text-slate-400">{{ $activity->created_at->diffForHumans() }}</time></div>
                            <p class="mt-1 text-sm leading-5 text-slate-700">{{ $activity->deskripsi }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $activity->user?->nama ?? 'Akun dihapus' }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="px-6 py-10 text-center text-sm text-slate-500">Aktivitas admin akan tercatat di sini.</p>
            @endif
        </section>
    </div>
</x-layouts.admin>
