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
    <header class="border-b border-white/5 bg-[#0f172a]/80 backdrop-blur-xl sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div
                    class="w-10 h-10 bg-violet-600 rounded-xl flex items-center justify-center font-black text-white shadow-lg shadow-violet-600/20">
                    {{ config('project.project_short_name')[0] }}
                </div>
                <span
                    class="text-white font-black uppercase tracking-widest text-sm">{{ config('project.project_name') }}</span>
            </div>

            <nav class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}"
                    class="text-[10px] font-black uppercase tracking-[0.2em] {{ request()->routeIs('dashboard') ? 'text-violet-400' : 'text-slate-400 hover:text-white transition-colors' }}">Dashboard</a>
                <a href="{{ route('profile') }}"
                    class="text-[10px] font-black uppercase tracking-[0.2em] {{ request()->routeIs('profile') ? 'text-violet-400' : 'text-slate-400 hover:text-white transition-colors' }}">Profile</a>

                <div class="h-6 w-px bg-white/5"></div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="text-[10px] font-black uppercase tracking-[0.2em] text-red-400/70 hover:text-red-400 transition-colors">Logout</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">
        {{ $slot }}
    </main>
</body>

</html>
