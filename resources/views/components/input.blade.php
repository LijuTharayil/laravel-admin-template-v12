@props(['label' => null, 'name' => '', 'type' => 'text', 'value' => '', 'placeholder' => '', 'required' => false])

<div class="space-y-2">
    @if ($label)
        <label for="{{ $name }}"
            class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.25em] ml-1">
            {{ $label }}
        </label>
    @endif
    <div class="relative group/inp">
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
            value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" {{ $required ? 'required' : '' }}
            {{ $attributes->merge(['class' => 'w-full bg-white/[0.02] border-2 border-white/5 rounded-2xl px-6 py-4 text-white focus:border-violet-500/30 focus:ring-4 focus:ring-violet-500/5 transition-all outline-none font-bold text-lg shadow-inner placeholder-slate-700']) }}>
        @error($name)
            <p class="text-red-500 text-[9px] font-black uppercase tracking-widest mt-2 px-2">{{ $message }}</p>
        @enderror
    </div>
</div>
