<x-guest-layout title="{{ __('messages.login') }} • {{ config('project.project_name') }}">
    <div class="max-w-md mx-auto">
        <div class="text-center mb-12">
            <div
                class="w-20 h-20 bg-violet-600 rounded-3xl flex items-center justify-center font-black text-white text-2xl shadow-xl shadow-violet-600/30 mx-auto mb-6">
                {{ config('project.project_short_name')[0] }}
            </div>
            <h2 class="text-4xl font-black text-white uppercase tracking-tighter">{{ config('project.project_name') }}
            </h2>
            <p class="text-slate-500 text-xs font-black uppercase tracking-widest mt-2">{{ __('messages.login') }}</p>
        </div>

        <div class="bg-white/[0.03] border border-white/10 backdrop-blur-3xl p-10 rounded-[2.5rem] shadow-2xl">
            <form action="{{ route('login') }}" method="POST" class="space-y-8">
                @csrf
                <div class="space-y-3">
                    <label
                        class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] ml-2">{{ __('messages.email') }}</label>
                    <input type="email" name="email" required
                        class="w-full bg-white/[0.05] border-2 border-white/5 rounded-2xl px-6 py-4 text-white focus:border-violet-500/50 transition-all outline-none font-bold text-lg"
                        placeholder="name@company.com">
                    @error('email')
                        <p class="text-red-400 text-xs mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-3">
                    <label
                        class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] ml-2">{{ __('messages.password') }}</label>
                    <input type="password" name="password" required
                        class="w-full bg-white/[0.05] border-2 border-white/5 rounded-2xl px-6 py-4 text-white focus:border-violet-500/50 transition-all outline-none font-bold text-lg"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between px-2">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" name="remember"
                            class="w-5 h-5 rounded-lg border-2 border-white/10 bg-white/5 checked:bg-violet-600 transition-all appearance-none cursor-pointer">
                        <span
                            class="text-[10px] font-black text-slate-500 uppercase tracking-widest group-hover:text-slate-300 transition-colors">Remember
                            Me</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full py-5 bg-violet-600 hover:bg-violet-500 text-white font-black rounded-2xl shadow-xl shadow-violet-600/20 transition-all transform active:scale-[0.98] uppercase tracking-[0.2em] text-xs">
                    {{ __('messages.login') }}
                </button>
            </form>
        </div>

        <p class="mt-8 text-center text-[10px] font-black text-slate-600 uppercase tracking-widest">
            Don't have an account? <a href="#" class="text-violet-400 hover:text-violet-300">Request Access</a>
        </p>
    </div>
</x-guest-layout>
