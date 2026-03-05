<x-guest-layout title="Admin Portal • {{ config('project.project_name') }}">
    <div class="max-w-md mx-auto">
        <div class="text-center mb-12">
            <div
                class="px-4 py-1 bg-violet-500/10 text-violet-400 text-[8px] font-black rounded-lg border border-violet-500/20 uppercase tracking-[0.4em] w-fit mx-auto mb-6">
                Restricted Area
            </div>
            <h2 class="text-4xl font-black text-white uppercase tracking-tighter">{{ config('project.project_name') }}
                <span class="text-violet-500">Admin</span></h2>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.3em] mt-2">Initialize Session</p>
        </div>

        <div
            class="bg-white/[0.02] border border-white/10 backdrop-blur-3xl p-10 rounded-[3rem] shadow-2xl relative overflow-hidden group">
            <div
                class="absolute -top-10 -right-10 w-40 h-40 bg-violet-600/5 rounded-full blur-3xl group-hover:bg-violet-600/10 transition-all duration-1000">
            </div>

            <form action="{{ route('admin.login') }}" method="POST" class="space-y-8 relative z-10">
                @csrf
                <div class="space-y-3">
                    <label class="text-[9px] font-black text-slate-500 uppercase tracking-[0.4em] ml-2">Operator
                        ID</label>
                    <input type="email" name="email" required
                        class="w-full bg-white/[0.03] border-2 border-white/5 rounded-2xl px-6 py-4 text-white focus:border-violet-600/40 transition-all outline-none font-bold text-lg"
                        placeholder="admin@system.local">
                    @error('email')
                        <p class="text-red-400 text-xs mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-3">
                    <label class="text-[9px] font-black text-slate-500 uppercase tracking-[0.4em] ml-2">Key
                        Phrase</label>
                    <input type="password" name="password" required
                        class="w-full bg-white/[0.03] border-2 border-white/5 rounded-2xl px-6 py-4 text-white focus:border-violet-600/40 transition-all outline-none font-bold text-lg"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center gap-3 px-2">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-5 h-5 rounded-lg border-2 border-white/10 bg-white/5 checked:bg-violet-600 transition-all appearance-none cursor-pointer">
                    <label for="remember"
                        class="text-[9px] font-black text-slate-500 uppercase tracking-[0.4em] cursor-pointer hover:text-slate-300">Persist
                        Session</label>
                </div>

                <button type="submit"
                    class="w-full py-5 bg-white text-slate-950 hover:bg-violet-600 hover:text-white font-black rounded-2xl shadow-2xl transition-all transform active:scale-95 uppercase tracking-[0.3em] text-[10px]">
                    Authorize Access
                </button>
            </form>
        </div>

        <p class="mt-8 text-center text-[8px] font-black text-slate-700 uppercase tracking-[0.5em]">
            SYSTEM SECURED BY {{ config('project.company_name') }}
        </p>
    </div>
</x-guest-layout>
