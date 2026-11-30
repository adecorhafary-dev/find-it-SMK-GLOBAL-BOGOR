<x-layouts.student :title="$laporan->barang->nama_barang">
    <nav class="mb-6 text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('dashboard.siswa') }}" class="hover:text-blue-800">Dashboard</a>
        <span class="mx-2 text-slate-300">/</span>
        <a href="{{ route('siswa.barang.index') }}" class="hover:text-blue-800">Semua barang</a>
        <span class="mx-2 text-slate-300">/</span>
        <span class="font-medium text-slate-800">Detail barang</span>
    </nav>

    @php
        $isOwner = auth()->id() === $laporan->user_id;
        $canClaim = ! $isOwner && $laporan->jenis_laporan === 'ditemukan' && $laporan->status === 'published';
    @endphp

    <div class="grid gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(340px,0.85fr)] lg:items-start">
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="relative aspect-[4/3] max-h-[620px] bg-slate-100">
                @if ($fotoUrl)
                    <img src="{{ $fotoUrl }}" alt="Foto {{ $laporan->barang->nama_barang }}" class="h-full w-full object-contain">
                @else
                    <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-blue-50 via-slate-100 to-slate-200 text-blue-900/45">
                        <svg viewBox="0 0 64 64" fill="none" class="h-24 w-24" aria-hidden="true"><rect x="11" y="14" width="42" height="36" rx="8" stroke="currentColor" stroke-width="2.5"/><circle cx="24" cy="27" r="4" stroke="currentColor" stroke-width="2.5"/><path d="m15 44 12-11 8 7 6-5 8 8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                @endif
                <span class="absolute left-4 top-4 rounded-full px-3 py-1.5 text-xs font-bold shadow-sm {{ $laporan->jenis_laporan === 'hilang' ? 'bg-white text-blue-900' : 'bg-emerald-600 text-white' }}">{{ $laporan->jenis_laporan === 'hilang' ? 'Barang dicari' : 'Barang ditemukan' }}</span>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <x-status-badge :status="$laporan->status" />
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">{{ $laporan->barang->kategori }}</span>
            </div>
            <h1 class="mt-4 text-3xl font-semibold tracking-tight text-slate-950">{{ $laporan->barang->nama_barang }}</h1>
            @if ($laporan->barang->merk)
                <p class="mt-1 text-sm text-slate-500">{{ $laporan->barang->merk }}</p>
            @endif
            <p class="mt-5 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $laporan->barang->deskripsi }}</p>

            <dl class="mt-6 grid gap-4 border-t border-slate-100 pt-6 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Lokasi kejadian</dt>
                    <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-slate-800"><svg class="h-4 w-4 shrink-0 text-blue-700" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M16 8.3c0 4.5-6 9-6 9s-6-4.5-6-9a6 6 0 1 1 12 0Z" stroke="currentColor" stroke-width="1.5"/><circle cx="10" cy="8" r="2" stroke="currentColor" stroke-width="1.5"/></svg>{{ $laporan->lokasi }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Tanggal kejadian</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $laporan->tanggal_kejadian->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Tanggal laporan</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $laporan->tanggal_laporan->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Pelapor</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $isOwner ? 'Anda' : 'Siswa SMK Global Indonesia' }}</dd>
                </div>
            </dl>

            <div class="mt-7 border-t border-slate-100 pt-6">
                @if ($isOwner)
                    <div class="rounded-2xl bg-blue-50 p-4 text-sm leading-6 text-blue-950">
                        <p class="font-semibold">Laporan milik Anda</p>
                        @switch($laporan->status)
                            @case('pending')
                                <p class="mt-1 text-blue-900/75">Laporan sedang menunggu verifikasi admin. Belum ada tindakan yang perlu dilakukan.</p>
                                @break
                            @case('published')
                                <p class="mt-1 text-blue-900/75">Laporan sudah disetujui admin dan dipublikasikan untuk siswa lain.</p>
                                @break
                            @case('verified')
                                <p class="mt-1 text-blue-900/75">Laporan sudah terverifikasi.</p>
                                @break
                            @case('resolved')
                                <p class="mt-1 text-blue-900/75">Laporan ini sudah selesai dan tidak menerima tindak lanjut.</p>
                                @break
                            @case('completed')
                                <p class="mt-1 text-blue-900/75">Postingan ini sudah diselesaikan setelah proses penyerahan. Riwayat tetap tersimpan.</p>
                                @break
                            @case('rejected')
                                <p class="mt-1 text-blue-900/75">Laporan tidak disetujui. Periksa catatan admin di bawah untuk informasi lebih lanjut.</p>
                                @if ($laporan->catatan_admin)
                                    <p class="mt-3 rounded-xl bg-white/80 p-3 text-slate-700"><span class="font-semibold">Catatan admin:</span> {{ $laporan->catatan_admin }}</p>
                                @endif
                                @break
                        @endswitch
                    </div>
                @elseif ($canClaim)
                    @if ($klaimSayaPending)
                        <div class="rounded-2xl bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                            Klaimmu untuk barang ini sedang menunggu verifikasi admin. <a href="{{ route('siswa.klaim.index') }}" class="font-semibold underline underline-offset-2">Lihat riwayat klaim</a>.
                        </div>
                    @else
                        <form method="POST" action="{{ route('siswa.klaim.store', $laporan) }}" class="space-y-3">
                            @csrf
                            <label for="keterangan" class="block text-sm font-semibold text-slate-800">Ceritakan bukti kepemilikan</label>
                            <textarea id="keterangan" name="keterangan" rows="4" minlength="20" maxlength="5000" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm leading-6 outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10" placeholder="Jelaskan ciri khusus barang atau bukti yang dapat membantu verifikasi.">{{ old('keterangan') }}</textarea>
                            @error('keterangan') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                            <x-ui.button type="submit" class="w-full">Ajukan klaim <span aria-hidden="true">→</span></x-ui.button>
                            <p class="text-center text-xs leading-5 text-slate-500">Jangan sertakan data sensitif. Admin akan meninjau keteranganmu.</p>
                        </form>
                    @endif
                @elseif ($laporan->jenis_laporan === 'ditemukan' && $laporan->status === 'pending')
                    <p class="rounded-2xl bg-amber-50 p-4 text-sm leading-6 text-amber-900">Pengajuan klaim dapat dilakukan setelah laporan ditemukan diverifikasi.</p>
                @elseif ($laporan->jenis_laporan === 'ditemukan' && $laporan->status === 'resolved')
                    <p class="rounded-2xl bg-slate-100 p-4 text-sm leading-6 text-slate-600">Laporan ini sudah ditutup dan tidak menerima klaim baru.</p>
                @endif
            </div>
        </section>
    </div>
</x-layouts.student>
