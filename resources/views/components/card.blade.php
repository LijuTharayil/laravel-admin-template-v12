@props(['title' => null, 'subtitle' => null, 'padding' => 'p-10 md:p-14'])

<div
    {{ $attributes->merge(['class' => "glass $padding rounded-[3.5rem] border border-white/5 relative overflow-hidden group shadow-2xl"]) }}>
    <div
        class="absolute -top-10 -right-10 w-40 h-40 bg-violet-600/5 rounded-full blur-3xl group-hover:bg-violet-600/10 transition-all duration-1000">
    </div>

    @if ($title || $subtitle)
        <div class="mb-12 relative z-10">
            @if ($title)
                <h3 class="text-2xl font-black text-white uppercase tracking-tighter">{{ $title }}</h3>
            @endif
            @if ($subtitle)
                <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.3em] mt-1">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    <div class="relative z-10">
        {{ $slot }}
    </div>
</div>
