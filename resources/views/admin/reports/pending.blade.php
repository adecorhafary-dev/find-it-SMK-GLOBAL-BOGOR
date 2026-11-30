<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi laporan · FindIt</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('admin.laporan.pending') }}" class="flex items-center gap-3 text-lg font-bold tracking-tight text-slate-950">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-900 text-white">F</span>
                FindIt <span class="text-sm font-medium text-slate-500">· Verifikasi laporan</span>
            </a>
            <a href="{{ route('admin.klaim.pending') }}" class="mr-auto ml-4 text-sm font-medium text-blue-800 hover:text-blue-950">Verifikasi klaim</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Keluar</button>
            </form>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div role="status" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">{{ session('success') }}</div>
        @endif
        <div class="mb-7">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Area admin</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Laporan menunggu verifikasi</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Setujui agar laporan dipublikasikan, atau tolak dengan catatan yang jelas.</p>
        </div>

        @if ($laporans->count() > 0)
            <div class="space-y-5">
                @foreach ($laporans as $laporan)
                    <article class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[180px_minmax(0,1fr)] md:p-5">
                        <div class="aspect-[4/3] overflow-hidden rounded-xl bg-slate-100">
                            @if ($laporan->foto)
                                <img src="{{ asset('storage/'.$laporan->foto) }}" alt="Foto {{ $laporan->barang->nama_barang }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-slate-400">Tidak ada foto</div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-xl font-semibold text-slate-950">{{ $laporan->barang->nama_barang }}</h2>
                                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-800">{{ $laporan->jenis_laporan === 'hilang' ? 'Barang hilang' : 'Barang ditemukan' }}</span>
                            </div>
                            <p class="mt-1 text-sm text-slate-500">{{ $laporan->barang->kategori }}@if ($laporan->barang->merk) · {{ $laporan->barang->merk }}@endif</p>
                            <p class="mt-3 text-sm leading-6 text-slate-700">{{ $laporan->barang->deskripsi }}</p>
                            <dl class="mt-3 grid gap-2 text-sm text-slate-600 sm:grid-cols-2">
                                <div><dt class="inline font-semibold text-slate-800">Lokasi:</dt> <dd class="inline">{{ $laporan->lokasi }}</dd></div>
                                <div><dt class="inline font-semibold text-slate-800">Kejadian:</dt> <dd class="inline">{{ $laporan->tanggal_kejadian->format('d/m/Y') }}</dd></div>
                                <div><dt class="inline font-semibold text-slate-800">Pelapor:</dt> <dd class="inline">{{ $laporan->pelapor->nama }} ({{ $laporan->pelapor->email }})</dd></div>
                                <div><dt class="inline font-semibold text-slate-800">Dikirim:</dt> <dd class="inline">{{ $laporan->tanggal_laporan->format('d/m/Y') }}</dd></div>
                            </dl>
                            <div class="mt-5 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
                                <form method="POST" action="{{ route('admin.laporan.verifikasi', $laporan) }}" class="contents">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <div>
                                        <label for="catatan-{{ $laporan->id }}" class="mb-1.5 block text-xs font-semibold text-slate-600">Catatan penolakan</label>
                                        <textarea id="catatan-{{ $laporan->id }}" name="catatan_admin" rows="2" maxlength="2000" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:border-rose-400 focus:ring-4 focus:ring-rose-500/10" placeholder="Jelaskan alasan penolakan secara singkat"></textarea>
                                    </div>
                                    <button type="submit" class="rounded-xl border border-rose-200 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">Tolak laporan</button>
                                </form>
                            </div>
                            @error('catatan_admin') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                            <form method="POST" action="{{ route('admin.laporan.verifikasi', $laporan) }}" class="mt-3 flex justify-end">
                                @csrf
                                <input type="hidden" name="status" value="published">
                                <button type="submit" class="rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">Setujui &amp; publikasikan</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $laporans->links() }}</div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <h2 class="text-lg font-semibold text-slate-900">Tidak ada laporan tertunda</h2>
                <p class="mt-1 text-sm text-slate-500">Laporan baru dari siswa akan muncul di halaman ini.</p>
            </div>
        @endif
    </main>
</body>
</html>
