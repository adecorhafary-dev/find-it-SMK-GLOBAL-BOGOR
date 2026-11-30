@extends('layouts.auth')

@section('title', 'Daftar Siswa')

@section('content')
<div class="mx-auto max-w-md">
    <p class="text-sm font-semibold text-emerald-700">Bergabung dengan komunitas</p>
    <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Buat akun siswa</h2>
    <p class="mt-2 text-sm leading-6 text-slate-500">Daftar untuk melaporkan atau membantu menemukan barang.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="nis" class="mb-2 block text-sm font-medium text-slate-700">NIS</label>
                <input id="nis" name="nis" value="{{ old('nis') }}" required autocomplete="username" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="Nomor induk">
                @error('nis') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="kelas" class="mb-2 block text-sm font-medium text-slate-700">Kelas</label>
                <input id="kelas" name="kelas" value="{{ old('kelas') }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="Contoh: XII RPL 1">
                @error('kelas') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label for="nama" class="mb-2 block text-sm font-medium text-slate-700">Nama lengkap</label>
            <input id="nama" name="nama" value="{{ old('nama') }}" required autocomplete="name" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="Nama sesuai data sekolah">
            @error('nama') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="nama@email.com">
                @error('email') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="no_telp" class="mb-2 block text-sm font-medium text-slate-700">Nomor telepon <span class="font-normal text-slate-400">(opsional)</span></label>
                <input id="no_telp" name="no_telp" type="tel" value="{{ old('no_telp') }}" autocomplete="tel" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="08xx xxxx xxxx">
                @error('no_telp') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="Minimal 8 karakter">
                @error('password') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Konfirmasi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" placeholder="Ulangi password">
            </div>
        </div>
        <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-blue-900 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-950/15 transition hover:bg-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-700/20">Buat akun</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-emerald-800 hover:text-emerald-950">Masuk</a></p>
</div>
@endsection
