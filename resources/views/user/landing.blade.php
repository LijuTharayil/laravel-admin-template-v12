<x-guest-layout title="Welcome to {{ config('project.project_name') }}">
    <div class="max-w-4xl mx-auto text-center space-y-12">
        <!-- Logo & Branding -->
        <div class="flex flex-col items-center gap-6">
            <div
                class="w-24 h-24 bg-violet-600 rounded-[2.5rem] flex items-center justify-center font-black text-white text-4xl shadow-2xl shadow-violet-600/40 rotate-6 hover:rotate-0 transition-transform duration-500">
                {{ config('project.project_short_name')[0] }}
            </div>
            <div>
                <h1 class="text-6xl md:text-8xl font-black text-white tracking-tighter leading-tight drop-shadow-2xl">
                    {{ config('project.project_name') }}
                </h1>
                <p class="text-slate-400 text-xl font-medium tracking-tight mt-6 max-w-2xl mx-auto">
                    Welcome to the next generation of administrative intelligence. Experience the future of minimalist
                    design and high-performance management.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap justify-center gap-6 pt-8">
            <a href="{{ route('login') }}"
                class="px-12 py-5 bg-violet-600 hover:bg-violet-500 text-white font-black rounded-2xl shadow-[0_20px_40px_rgba(124,58,237,0.3)] transition-all transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest text-sm">
                Get Started
            </a>
            <a href="#about"
                class="px-12 py-5 bg-white/5 hover:bg-white/10 text-white font-black rounded-2xl border border-white/10 transition-all uppercase tracking-widest text-sm">
                Learn More
            </a>
        </div>
    </div>
</x-guest-layout>
