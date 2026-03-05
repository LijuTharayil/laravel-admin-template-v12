<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('project.project_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .glass-dark {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .text-gradient {
            background: linear-gradient(to right, #60a5fa, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>

<body
    class="bg-[#0f0a07] text-slate-200 min-h-screen overflow-x-hidden selection:bg-orange-500/30 selection:text-orange-200">
    <!-- Atmospheric Background Decoration -->
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none">
        <div
            class="absolute top-[-10%] right-[-10%] w-[50%] h-[50%] bg-orange-600/20 rounded-full blur-[120px] animate-pulse">
        </div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-600/10 rounded-full blur-[100px] animate-pulse"
            style="animation-delay: 2s;"></div>
        <div class="absolute top-[20%] left-[10%] w-[30%] h-[30%] bg-purple-600/10 rounded-full blur-[100px] animate-pulse"
            style="animation-delay: 4s;"></div>
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-[0.03]">
        </div>
    </div>

    <div class="flex min-h-screen">
        <!-- Sleek Vertical Pill Sidebar -->
        <aside class="fixed left-6 top-1/2 -translate-y-1/2 z-50 hidden md:block">
            <div
                class="glass py-8 px-4 rounded-[3rem] flex flex-col items-center gap-6 shadow-[0_20px_50px_rgba(0,0,0,0.5)] border-white/10 backdrop-blur-3xl">
                <div class="mb-4">
                    <div
                        class="w-12 h-12 bg-gradient-to-tr from-orange-600 to-orange-400 rounded-2xl flex items-center justify-center shadow-[0_0_20px_rgba(249,115,22,0.4)] transform rotate-12">
                        <span class="text-white font-black text-xl">{{ config('project.project_short_name')[0] }}</span>
                    </div>
                </div>

                <nav class="flex flex-col gap-4">
                    <a href="{{ route($prefix . 'dashboard') }}"
                        class="relative group w-12 h-12 flex items-center justify-center rounded-2xl transition-all duration-300 {{ request()->routeIs($prefix . 'dashboard') ? 'bg-orange-500/20 text-orange-400 shadow-[inset_0_0_15px_rgba(249,115,22,0.2)]' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        <span
                            class="absolute left-16 px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl opacity-0 translate-x-[-10px] group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 whitespace-nowrap shadow-2xl pointer-events-none border border-white/10">Dashboard</span>
                    </a>

                    <a href="{{ route($prefix . 'profile') }}"
                        class="relative group w-12 h-12 flex items-center justify-center rounded-2xl transition-all duration-300 {{ request()->routeIs($prefix . 'profile') ? 'bg-orange-500/20 text-orange-400 shadow-[inset_0_0_15px_rgba(249,115,22,0.2)]' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span
                            class="absolute left-16 px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl opacity-0 translate-x-[-10px] group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 whitespace-nowrap shadow-2xl pointer-events-none border border-white/10">Profile</span>
                    </a>

                    <div class="h-px w-8 bg-white/5 my-2"></div>

                    <form action="{{ route($logoutRoute) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="relative group w-12 h-12 flex items-center justify-center rounded-2xl text-slate-500 hover:text-red-400 hover:bg-red-500/10 transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            <span
                                class="absolute left-16 px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl opacity-0 translate-x-[-10px] group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 whitespace-nowrap shadow-2xl pointer-events-none border border-white/10">Sign
                                Out</span>
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 transition-all duration-500 md:pl-32 pr-6 py-6 overflow-x-hidden">
            <!-- Header -->
            <header class="flex items-center justify-between mb-10 px-4">
                <div>
                    <h2 class="text-[10px] font-black uppercase tracking-[0.4em] text-orange-500 mb-1 opacity-80">
                        {{ $header ?? 'Dashboard' }}</h2>
                    <h1 class="text-3xl font-black text-white tracking-tighter">{{ __('messages.dashboard') }} <span
                            class="text-white/60">Overview</span></h1>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Notifications -->
                    <button
                        class="relative group w-12 h-12 glass flex items-center justify-center rounded-2xl hover:bg-white/5 transition-all">
                        <span class="absolute top-3 right-3 w-2 h-2 bg-orange-500 rounded-full animate-ping"></span>
                        <span class="absolute top-3 right-3 w-2 h-2 bg-orange-500 rounded-full"></span>
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                            </path>
                        </svg>
                    </button>

                    <!-- Language Switcher -->
                    <div class="relative group">
                        <button
                            class="glass px-4 py-2 rounded-xl text-[10px] font-black text-white flex items-center gap-2 hover:bg-white/5 transition-all">
                            {{ strtoupper(app()->getLocale()) }}
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div
                            class="absolute right-0 mt-2 w-32 glass rounded-xl shadow-2xl border border-white/10 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[60] overflow-hidden">
                            @foreach (config('project.languages') as $code => $name)
                                <a href="{{ route('lang.switch', $code) }}"
                                    class="block px-4 py-2 text-[10px] font-black text-white hover:bg-white/10 transition-colors {{ app()->getLocale() == $code ? 'text-orange-400 bg-white/5' : '' }}">
                                    {{ $name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Profile Dropdown/Info -->
                    <div class="glass flex items-center gap-4 pl-6 pr-2 py-2 rounded-[2rem] border-white/10">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-black text-white leading-none mb-1">
                                {{ Auth::guard($guard)->user()->first_name }}
                                {{ Auth::guard($guard)->user()->last_name }}</p>
                            <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest leading-none">
                                {{ Auth::guard($guard)->user()->user_type ?? Auth::guard($guard)->user()->admin_type }}
                            </p>
                        </div>
                        <img src="{{ Auth::guard($guard)->user()->image ? asset('storage/profile_images/' . Auth::guard($guard)->user()->image) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::guard($guard)->user()->first_name) . '&background=f97316&color=fff' }}"
                            class="w-10 h-10 rounded-2xl object-cover shadow-2xl border border-white/10" alt="Profile">
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="animate-fade-in min-h-[calc(100vh-200px)]">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <footer class="mt-20 py-8 border-t border-white/5 text-center">
                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-[0.3em]">
                    &copy; {{ date('Y') }} {{ config('project.project_name') }}
                </p>
                <p class="text-[9px] font-bold text-slate-700 uppercase tracking-[0.2em] mt-2">
                    Powered by {{ config('project.company_name') }}
                </p>
            </footer>
        </main>
    </div>
</body>

</html>
