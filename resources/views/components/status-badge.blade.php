@props(['status'])

@php
    $labels = [
        'pending' => 'Menunggu verifikasi',
        'published' => 'Dipublikasikan',
        'verified' => 'Terverifikasi',
        'resolved' => 'Selesai',
        'completed' => 'Postingan selesai',
        'rejected' => 'Ditolak',
    ];
    $styles = [
        'pending' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'published' => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
        'verified' => 'bg-blue-50 text-blue-800 ring-blue-200',
        'resolved' => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
        'completed' => 'bg-slate-100 text-slate-700 ring-slate-300',
        'rejected' => 'bg-rose-50 text-rose-800 ring-rose-200',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset', $styles[$status] ?? 'bg-slate-100 text-slate-700 ring-slate-200']) }}>{{ $labels[$status] ?? ucfirst($status) }}</span>
