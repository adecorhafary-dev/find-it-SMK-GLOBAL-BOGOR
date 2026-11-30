@props([
    'href' => null,
    'variant' => 'primary',
    'disabled' => false,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-4';
    $variants = [
        'primary' => 'bg-blue-900 text-white shadow-sm shadow-blue-950/15 hover:bg-blue-800 focus:ring-blue-700/20',
        'secondary' => 'border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50 focus:ring-slate-400/15',
        'soft' => 'bg-blue-50 text-blue-800 hover:bg-blue-100 focus:ring-blue-600/10',
        'quiet' => 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:ring-slate-400/15',
    ];
    $classes = $base.' '.($variants[$variant] ?? $variants['primary']);
    if ($disabled) {
        $classes .= ' cursor-not-allowed opacity-50';
    }
@endphp

@if ($href && ! $disabled)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
