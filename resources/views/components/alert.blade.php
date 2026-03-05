@props(['variant' => 'primary', 'title' => null])

@php
    $variants = [
        'primary' => 'bg-indigo-600/20 border-indigo-500/30 text-indigo-200',
        'success' => 'bg-green-600/20 border-green-500/30 text-green-200',
        'danger' => 'bg-red-600/20 border-red-500/30 text-red-200',
        'warning' => 'bg-yellow-600/20 border-yellow-500/30 text-yellow-200',
    ];

    $baseClass = 'p-6 rounded-3xl border flex items-start gap-4 ';
    $selectedVariant = $variants[$variant] ?? $variants['primary'];
@endphp

<div {{ $attributes->merge(['class' => $baseClass . $selectedVariant]) }}>
    <div class="shrink-0 pt-1">
        @if ($variant === 'success')
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        @elseif($variant === 'danger')
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        @else
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        @endif
    </div>
    <div>
        @if ($title)
            <h4 class="text-xs font-black uppercase tracking-widest mb-1">{{ $title }}</h4>
        @endif
        <div class="text-sm font-bold opacity-80 tracking-tight leading-relaxed">
            {{ $slot }}
        </div>
    </div>
</div>
