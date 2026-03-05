<x-user-layout title="{{ __('messages.dashboard') }}">
    <div class="max-w-4xl mx-auto space-y-12 py-12">
        <!-- Minimalist Welcome -->
        <div class="text-center space-y-6">
            <h2 class="text-6xl font-black text-white tracking-tighter leading-tight">
                Welcome back,<br>
                <span class="text-violet-500">{{ Auth::guard('web')->user()->first_name }}</span>
            </h2>
            <p class="text-slate-400 text-xl font-medium tracking-tight opacity-70 max-w-2xl mx-auto">
                Your personal workspace is ready. Access your tools and manage your identity from the command hub below.
            </p>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8">
            <a href="{{ route('profile') }}"
                class="group bg-white/[0.03] border border-white/5 p-12 rounded-[3rem] hover:bg-violet-600/10 hover:border-violet-600/30 transition-all duration-500 flex flex-col items-center text-center">
                <div
                    class="w-20 h-20 bg-violet-600/10 rounded-3xl flex items-center justify-center text-violet-400 mb-8 group-hover:rotate-6 transition-transform">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-black text-white uppercase tracking-widest mb-2">My Profile</h3>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.3em]">Identity & Security</p>
            </a>

            <div
                class="group bg-white/[0.03] border border-white/5 p-12 rounded-[3rem] hover:bg-white/10 transition-all duration-500 flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-slate-800 rounded-3xl flex items-center justify-center text-slate-400 mb-8">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-black text-white uppercase tracking-widest mb-2">Platform Hub</h3>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.3em]">View activity logs</p>
            </div>
        </div>

        <div class="text-center pt-8">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-600 hover:text-red-400 transition-colors">
                    Terminate Session
                </button>
            </form>
        </div>
    </div>
</x-user-layout>
