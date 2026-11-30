<x-layouts.student title="Klaim saya">
    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Aktivitas akun</p>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Riwayat klaim</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Pantau pengajuan klaim, keputusan admin, dan konfirmasi penyerahan barang.</p>
    </div>

    @if ($notifications->isNotEmpty())
        <section class="mb-8" aria-labelledby="notification-heading">
            <div class="mb-3 flex items-center justify-between">
                <h2 id="notification-heading" class="text-lg font-semibold text-slate-950">Notifikasi</h2>
                <span class="text-xs text-slate-500">{{ $notifications->whereNull('read_at')->count() }} belum dibaca</span>
            </div>
            <div class="space-y-3">
                @foreach ($notifications as $notification)
                    <article class="flex flex-col gap-3 rounded-2xl border p-4 sm:flex-row sm:items-start sm:justify-between {{ $notification->read_at ? 'border-slate-200 bg-white' : 'border-blue-200 bg-blue-50/70' }}">
                        <div class="flex gap-3">
                            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-blue-800 shadow-sm"><svg viewBox="0 0 20 20" fill="none" class="h-5 w-5" aria-hidden="true"><path d="M10 17a2 2 0 0 0 2-2H8a2 2 0 0 0 2 2ZM15 8a5 5 0 0 0-10 0c0 5-2 5-2 6h14c0-1-2-1-2-6Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg></span>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900">{{ $notification->data['title'] ?? 'Notifikasi FindIt' }}</h3>
                                <p class="mt-1 text-sm leading-6 text-slate-600">{{ $notification->data['message'] ?? '' }}</p>
                                <p class="mt-2 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @unless ($notification->read_at)
                            <form method="POST" action="{{ route('siswa.notifications.read', $notification->id) }}" class="shrink-0">
                                @csrf
                                <button class="rounded-lg px-3 py-2 text-xs font-semibold text-blue-800 hover:bg-white">Tandai dibaca</button>
                            </form>
                        @endunless
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section aria-labelledby="claim-history-heading">
        <div class="mb-4 flex items-center justify-between">
            <h2 id="claim-history-heading" class="text-lg font-semibold text-slate-950">Klaim dan penyerahan</h2>
            <span class="text-sm text-slate-500">{{ $klaims->total() }} klaim</span>
        </div>

            <div class="space-y-4">
                @foreach ($klaims as $klaim)
                    @php
                        $isClaimant = (string) auth()->id() === (string) $klaim->user_id;
                        $isReporter = (string) auth()->id() === (string) $klaim->laporan->user_id;
                        $isApproved = $klaim->status_klaim === 'approved';
                        $bothConfirmed = $klaim->pelapor_confirmed_at && $klaim->pengaju_confirmed_at;
                        $myConfirmation = $isReporter ? $klaim->pelapor_confirmed_at : $klaim->pengaju_confirmed_at;
                    @endphp
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-semibold text-slate-950">{{ $klaim->laporan->barang->nama_barang }}</h3>
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ match ($klaim->status_klaim) { 'pending' => 'bg-amber-50 text-amber-800', 'approved' => 'bg-emerald-50 text-emerald-800', 'rejected' => 'bg-rose-50 text-rose-800', default => 'bg-slate-100 text-slate-700' } }}">{{ match ($klaim->status_klaim) { 'pending' => 'Menunggu verifikasi', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', default => ucfirst($klaim->status_klaim) } }}</span>
                                </div>
                                <p class="mt-1 text-sm text-slate-500">{{ $isClaimant ? 'Kamu mengajukan klaim' : 'Klaim diajukan oleh '.$klaim->user->nama }} · {{ $klaim->laporan->lokasi }}</p>
                                <p class="mt-2 text-xs text-slate-500">Diajukan {{ $klaim->tanggal_klaim->format('d/m/Y') }}</p>
                            </div>
                            <x-ui.button :href="route('siswa.barang.show', $klaim->laporan)" variant="secondary" class="shrink-0">Lihat postingan</x-ui.button>
                        </div>

                        <div class="mt-4 rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Keterangan pengaju</p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $klaim->keterangan }}</p>
                        </div>

                        @if ($klaim->catatan_admin)
                            <p class="mt-3 rounded-xl {{ $klaim->status_klaim === 'rejected' ? 'bg-rose-50 text-rose-900' : 'bg-blue-50 text-blue-900' }} p-4 text-sm leading-6"><span class="font-semibold">Catatan admin:</span> {{ $klaim->catatan_admin }}</p>
                        @endif

                        @if ($isApproved)
                            <div class="mt-4 rounded-xl border {{ $bothConfirmed ? 'border-emerald-200 bg-emerald-50' : 'border-amber-200 bg-amber-50' }} p-4">
                                <p class="text-sm font-semibold {{ $bothConfirmed ? 'text-emerald-900' : 'text-amber-900' }}">{{ $bothConfirmed ? 'Penyerahan dikonfirmasi kedua pihak' : 'Konfirmasi penyerahan barang' }}</p>
                                <div class="mt-2 grid gap-2 text-xs {{ $bothConfirmed ? 'text-emerald-800' : 'text-amber-800' }} sm:grid-cols-2">
                                    <p>Pelapor: {{ $klaim->pelapor_confirmed_at ? 'Sudah konfirmasi' : 'Belum konfirmasi' }}</p>
                                    <p>Pengaju: {{ $klaim->pengaju_confirmed_at ? 'Sudah konfirmasi' : 'Belum konfirmasi' }}</p>
                                </div>
                                @if (($isClaimant || $isReporter) && ! $myConfirmation)
                                    <form method="POST" action="{{ route('siswa.klaim.handover', $klaim) }}" class="mt-4" onsubmit="return confirm('Konfirmasi hanya jika barang benar-benar sudah diserahkan dan diterima. Lanjutkan?')">
                                        @csrf
                                        <x-ui.button type="submit" variant="secondary">Konfirmasi barang sudah diserahkan</x-ui.button>
                                    </form>
                                @elseif ($myConfirmation)
                                    <p class="mt-3 text-xs font-medium text-slate-600">Konfirmasi dari akunmu tercatat pada {{ $myConfirmation->format('d/m/Y H:i') }}.</p>
                                @endif
                                @if ($isReporter && $bothConfirmed && $klaim->laporan->status === 'published')
                                    <form method="POST" action="{{ route('siswa.laporan.complete', $klaim->laporan) }}" class="mt-4 border-t border-emerald-200 pt-4" onsubmit="return confirm('Selesaikan postingan ini? Postingan akan berhenti tampil sebagai barang aktif, tetapi riwayat klaim tetap disimpan.')">
                                        @csrf
                                        <x-ui.button type="submit">Selesaikan postingan</x-ui.button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </article>
                @endforeach
                @if (count($klaims->items()) === 0)
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                        <h2 class="text-lg font-semibold text-slate-900">Belum ada riwayat klaim</h2>
                        <p class="mt-1 text-sm text-slate-500">Klaim yang kamu ajukan atau laporanmu yang diklaim akan muncul di sini.</p>
                        <x-ui.button :href="route('siswa.barang.ditemukan')" variant="secondary" class="mt-5">Jelajahi barang ditemukan</x-ui.button>
                    </div>
                @endif
            </div>
            @if ($klaims->hasPages())
                <div class="mt-8">{{ $klaims->links() }}</div>
            @endif
    </section>
</x-layouts.student>
