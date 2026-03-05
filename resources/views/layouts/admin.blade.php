<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('project.project_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&display=swap"
        rel="stylesheet">
</head>

<body class="bg-[#0f172a] text-slate-200 min-h-screen font-sans selection:bg-violet-500/30">
    <div class="flex">
        <!-- Minimal Sidebar -->
        <aside class="w-72 h-screen sticky top-0 border-r border-white/5 bg-[#0f172a] flex flex-col p-8">
            <div class="flex items-center gap-4 mb-16">
                <div
                    class="w-10 h-10 bg-violet-600 rounded-xl flex items-center justify-center font-black text-white shadow-lg shadow-violet-600/20">
                    {{ config('project.project_short_name')[0] }}
                </div>
                <span
                    class="text-white font-black uppercase tracking-widest text-sm">{{ config('project.project_name') }}</span>
            </div>

            <nav class="flex-1 space-y-4">
                <a href="{{ route('admin.dashboard') }}"
                    class="group flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-violet-600 text-white shadow-xl shadow-violet-600/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <span class="text-xs font-black uppercase tracking-widest">Dashboard</span>
                    <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </a>

                <a href="{{ route('admin.profile') }}"
                    class="group flex items-center justify-between p-4 rounded-2xl transition-all {{ request()->routeIs('admin.profile') ? 'bg-violet-600 text-white shadow-xl shadow-violet-600/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <span class="text-xs font-black uppercase tracking-widest">Profile</span>
                    <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </a>
            </nav>

            <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto">
                @csrf
                <button type="submit"
                    class="w-full text-left p-4 rounded-2xl text-red-400/70 hover:bg-red-500/10 hover:text-red-400 transition-all text-xs font-black uppercase tracking-widest">
                    Logout
                </button>
            </form>
        </aside>

        <main class="flex-1 p-12">
            <header class="mb-12 flex justify-between items-center">
                <h1 class="text-3xl font-black text-white tracking-widest uppercase">{{ $title ?? 'Overview' }}</h1>

                <div class="flex items-center gap-6">
                    <!-- Language Switcher -->
                    <div class="relative group">
                        <button
                            class="bg-white/5 border border-white/10 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-white hover:bg-white/10 transition-all">
                            {{ app()->getLocale() }}
                        </button>
                        <div
                            class="absolute right-0 mt-3 w-40 bg-[#1e293b] rounded-xl shadow-2xl border border-white/5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden py-1">
                            @foreach (config('project.languages') as $code => $name)
                                <a href="{{ route('lang.switch', $code) }}"
                                    class="block px-6 py-2.5 text-[10px] font-black uppercase tracking-widest hover:bg-white/5 transition-colors {{ app()->getLocale() == $code ? 'text-violet-400' : 'text-slate-400' }}">
                                    {{ $name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="h-8 w-px bg-white/5"></div>

                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-[10px] font-black text-white uppercase leading-none">
                                {{ Auth::guard('admin')->user()->first_name }}</p>
                            <p class="text-[8px] font-bold text-slate-500 uppercase tracking-widest leading-none mt-1">
                                Admin</p>
                        </div>
                        <img src="{{ Auth::guard('admin')->user()->image ? asset('storage/profile_images/' . Auth::guard('admin')->user()->image) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::guard('admin')->user()->first_name) . '&background=7c3aed&color=fff' }}"
                            class="w-10 h-10 rounded-xl object-cover border border-white/10" alt="">
                    </div>
                </div>
            </header>

            {{ $slot }}
        </main>
    </div>
</body>

</html>
