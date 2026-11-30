<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi klaim · FindIt</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('admin.klaim.pending') }}" class="flex items-center gap-3 text-lg font-bold tracking-tight text-slate-950">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-900 text-white">F</span>
                FindIt <span class="text-sm font-medium text-slate-500">· Verifikasi klaim</span>
            </a>
            <a href="{{ route('admin.laporan.pending') }}" class="mr-auto ml-4 text-sm font-medium text-blue-800 hover:text-blue-950">Verifikasi laporan</a>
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
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Klaim menunggu verifikasi</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Periksa bukti kepemilikan dan detail laporan sebelum mengambil keputusan.</p>
        </div>

        @if ($klaims->count() > 0)
            <div class="space-y-5">
                @foreach ($klaims as $klaim)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(280px,0.8fr)]">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Klaim #{{ $klaim->id }}</p>
                                <h2 class="mt-1 text-xl font-semibold text-slate-950">{{ $klaim->laporan->barang->nama_barang }}</h2>
                                <p class="mt-1 text-sm text-slate-500">{{ $klaim->laporan->barang->kategori }}@if ($klaim->laporan->barang->merk) · {{ $klaim->laporan->barang->merk }}@endif · {{ $klaim->laporan->lokasi }}</p>
                                <div class="mt-4 rounded-2xl bg-blue-50 p-4">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-900">Bukti / keterangan pengaju</p>
                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-blue-950">{{ $klaim->keterangan }}</p>
                                </div>
                                <dl class="mt-4 grid gap-2 text-sm text-slate-600 sm:grid-cols-2">
                                    <div><dt class="inline font-semibold text-slate-800">Pengaju:</dt> <dd class="inline">{{ $klaim->user->nama }} ({{ $klaim->user->email }})</dd></div>
                                    <div><dt class="inline font-semibold text-slate-800">Pelapor:</dt> <dd class="inline">{{ $klaim->laporan->pelapor->nama }} ({{ $klaim->laporan->pelapor->email }})</dd></div>
                                    <div><dt class="inline font-semibold text-slate-800">Tanggal klaim:</dt> <dd class="inline">{{ $klaim->tanggal_klaim->format('d/m/Y') }}</dd></div>
                                    <div><dt class="inline font-semibold text-slate-800">Tanggal kejadian:</dt> <dd class="inline">{{ $klaim->laporan->tanggal_kejadian->format('d/m/Y') }}</dd></div>
                                </dl>
                            </div>

                            <div class="rounded-2xl border border-slate-200 p-4 sm:p-5">
                                <p class="text-sm font-semibold text-slate-900">Keputusan verifikasi</p>
                                <form method="POST" action="{{ route('admin.klaim.verifikasi', $klaim) }}" class="mt-4 space-y-4">
                                    @csrf
                                    <div>
                                        <label for="catatan-{{ $klaim->id }}" class="mb-2 block text-xs font-semibold text-slate-600">Catatan admin <span class="font-normal">(wajib jika ditolak)</span></label>
                                        <textarea id="catatan-{{ $klaim->id }}" name="catatan_admin" rows="4" maxlength="2000" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm leading-5 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" placeholder="Alasan atau arahan untuk pengaju">{{ old('klaim_id') == $klaim->id ? old('catatan_admin') : '' }}</textarea>
                                    </div>
                                    <div class="grid gap-2 sm:grid-cols-2">
                                        <button type="submit" name="status_klaim" value="rejected" class="rounded-xl border border-rose-200 px-3 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">Tolak klaim</button>
                                        <button type="submit" name="status_klaim" value="approved" class="rounded-xl bg-blue-900 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">Setujui klaim</button>
                                    </div>
                                    @error('catatan_admin') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                                    @error('status_klaim') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                                </form>
                                <p class="mt-3 text-xs leading-5 text-slate-500">Persetujuan klaim bukan konfirmasi penyerahan. Kedua pihak masih harus mengonfirmasi barang diterima.</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $klaims->links() }}</div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <h2 class="text-lg font-semibold text-slate-900">Tidak ada klaim tertunda</h2>
                <p class="mt-1 text-sm text-slate-500">Klaim baru dari siswa akan muncul di halaman ini.</p>
            </div>
        @endif
    </main>
</body>
</html>
