<x-guest-layout title="Admin Hub • {{ config('project.project_name') }}">
    <div class="max-w-4xl mx-auto text-center space-y-12">
        <!-- Logo & Branding -->
        <div class="flex flex-col items-center gap-6">
            <div
                class="px-4 py-1.5 bg-violet-500/10 text-violet-400 text-[10px] font-black rounded-xl border border-violet-500/20 uppercase tracking-[0.4em] mb-4">
                Command Center
            </div>
            <div
                class="w-24 h-24 bg-white/5 border-2 border-white/10 backdrop-blur-3xl rounded-[2.5rem] flex items-center justify-center font-black text-white text-4xl shadow-2xl">
                {{ config('project.project_short_name')[0] }}
            </div>
            <div>
                <h1 class="text-6xl md:text-8xl font-black text-white tracking-tighter leading-tight">
                    Admin <span class="text-violet-500">Hub.</span>
                </h1>
                <p class="text-slate-400 text-xl font-medium tracking-tight mt-6 max-w-2xl mx-auto opacity-70">
                    Secure administrative gateway for {{ config('project.project_name') }}. Monitor, manage, and scale
                    your system parameters with ease.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap justify-center gap-6 pt-8">
            <a href="{{ route('admin.login') }}"
                class="px-12 py-5 bg-white text-slate-950 hover:bg-violet-500 hover:text-white font-black rounded-2xl shadow-2xl transition-all transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest text-sm">
                Admin Secure Login
            </a>
        </div>
    </div>
</x-guest-layout>
