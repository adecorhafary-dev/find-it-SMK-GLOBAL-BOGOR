<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun FindIt') · {{ config('app.name', 'FindIt') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
        <div class="pointer-events-none absolute -left-24 -top-28 h-80 w-80 rounded-full bg-blue-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-36 -right-20 h-96 w-96 rounded-full bg-amber-200/50 blur-3xl"></div>
        <div class="auth-card-enter relative grid w-full max-w-4xl overflow-hidden rounded-3xl bg-white shadow-2xl shadow-slate-900/10 ring-1 ring-slate-900/5 md:grid-cols-[0.9fr_1.1fr]">
            <section class="hidden flex-col justify-between bg-blue-950 p-8 text-white md:flex lg:p-10">
                <a href="{{ url('/') }}" class="flex items-center gap-3 text-xl font-bold tracking-tight">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-300 text-blue-950">
                        <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true"><path d="M12 3.5 19 6v5.3c0 4.5-2.9 7.7-7 9.2-4.1-1.5-7-4.7-7-9.2V6l7-2.5Z" stroke="currentColor" stroke-width="1.8"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    FindIt
                </a>
                <div class="py-12">
                    <p class="mb-4 text-sm font-semibold uppercase tracking-[0.2em] text-blue-300">SMK Global Indonesia</p>
                    <h1 class="text-4xl font-semibold leading-tight tracking-tight">Barang hilang, kini lebih mudah ditemukan.</h1>
                    <p class="mt-5 max-w-sm leading-7 text-blue-100/75">Satu tempat untuk melaporkan dan mencari barang di lingkungan sekolah.</p>
                </div>
                <p class="text-sm text-blue-100/60">Platform komunitas sekolah · FindIt</p>
            </section>
            <section class="p-6 sm:p-8 lg:p-10">
                <a href="{{ url('/') }}" class="mb-8 inline-flex items-center gap-2 text-lg font-bold tracking-tight text-blue-950 md:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-300 text-blue-950">F</span>
                    FindIt
                </a>
                @yield('content')
            </section>
        </div>
    </main>
    <style>
        @keyframes auth-card-enter {
            from { opacity: 0; transform: translateX(18px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .auth-card-enter {
            animation: auth-card-enter 560ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-card-enter { animation: none; }
        }
    </style>
</body>
</html>
