<x-admin-layout title="{{ __('messages.dashboard') }}">
    <div class="max-w-4xl space-y-12">
        <!-- Minimalist Welcome -->
        <div class="space-y-4">
            <h2 class="text-5xl font-black text-white tracking-tighter leading-tight">
                Welcome back,<br>
                <span class="text-violet-500">{{ Auth::guard('admin')->user()->first_name }}
                    {{ Auth::guard('admin')->user()->last_name }}</span>
            </h2>
            <p class="text-slate-400 text-lg font-medium tracking-tight opacity-70">
                The system is operational. All nodes are active and within nominal parameters.
            </p>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <a href="{{ route('admin.profile') }}"
                class="group bg-white/[0.03] border border-white/5 p-10 rounded-[2.5rem] hover:bg-violet-600/10 hover:border-violet-600/30 transition-all duration-500">
                <div
                    class="w-16 h-16 bg-violet-600/10 rounded-2xl flex items-center justify-center text-violet-400 mb-8 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-black text-white uppercase tracking-widest mb-2">My Profile</h3>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Update credentials</p>
            </a>

            <div
                class="group bg-white/[0.03] border border-white/5 p-10 rounded-[2.5rem] hover:bg-white/10 transition-all duration-500">
                <div class="w-16 h-16 bg-slate-800 rounded-2xl flex items-center justify-center text-slate-400 mb-8">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-black text-white uppercase tracking-widest mb-2">User Engine</h3>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Manage populations</p>
            </div>
        </div>

        <div class="pt-8">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-10 py-4 bg-white/5 hover:bg-red-500/10 text-slate-400 hover:text-red-400 font-black rounded-2xl border border-white/10 transition-all uppercase tracking-widest text-[10px]">
                    Terminate Session
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>
