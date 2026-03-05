@props(['variant' => 'primary'])

@php
    $variants = [
        'primary' => 'bg-violet-500/20 text-violet-400 border-violet-500/30',
        'secondary' => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
        'success' => 'bg-green-500/20 text-green-300 border-green-500/30',
        'danger' => 'bg-red-500/20 text-red-300 border-red-500/30',
        'warning' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500/30',
        'accent' => 'bg-violet-400/20 text-violet-300 border-violet-400/30',
    ];

    $baseClass = 'px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-widest border ';
    $selectedVariant = $variants[$variant] ?? $variants['primary'];
@endphp

<span {{ $attributes->merge(['class' => $baseClass . $selectedVariant]) }}>
    {{ $slot }}
</span>
