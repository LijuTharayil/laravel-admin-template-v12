@props(['type' => 'submit', 'variant' => 'primary'])

@php
    $variants = [
        'primary' => 'bg-violet-600 hover:bg-violet-500 shadow-violet-600/20',
        'secondary' => 'bg-white/5 hover:bg-white/10 border border-white/10',
        'danger' => 'bg-red-600/20 hover:bg-red-600 text-red-500 hover:text-white border border-red-600/30',
        'accent' => 'bg-violet-800 hover:bg-violet-700 text-white shadow-violet-800/20',
    ];

    $baseClass =
        'px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all transform active:scale-95 flex items-center justify-center gap-3 shadow-xl ';
    $selectedVariant = $variants[$variant] ?? $variants['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $baseClass . $selectedVariant]) }}>
    {{ $slot }}
</button>
