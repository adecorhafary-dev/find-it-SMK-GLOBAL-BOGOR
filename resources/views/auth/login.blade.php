@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="mx-auto max-w-md">
    <p class="text-sm font-semibold text-emerald-700">Selamat datang kembali</p>
    <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Masuk ke FindIt</h2>
    <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan email akun sekolahmu untuk melanjutkan.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="nama@sekolah.sch.id">
            @error('email') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="Masukkan password">
            @error('password') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
            Ingat saya di perangkat ini
        </label>
        <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-blue-900 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-950/15 transition hover:bg-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-700/20">Masuk</button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-emerald-800 hover:text-emerald-950">Daftar sebagai siswa</a></p>
</div>
@endsection
