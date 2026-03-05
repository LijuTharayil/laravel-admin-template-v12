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
    <!-- Background Gradient -->
    <div class="fixed inset-0 z-[-1] bg-gradient-to-br from-[#0f172a] via-[#1e1b4b] to-[#2e1065] opacity-50"></div>
    <div class="absolute inset-0 z-[-1] overflow-hidden pointer-events-none">
        <div
            class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-violet-600/20 rounded-full blur-[120px] animate-pulse">
        </div>
        <div
            class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-indigo-600/10 rounded-full blur-[100px] animate-pulse">
        </div>
    </div>

    <div class="min-h-screen flex flex-col items-center justify-center p-6 relative">
        <!-- Language Switcher -->
        <div class="absolute top-8 right-8 z-50">
            <div class="relative group">
                <button
                    class="bg-white/5 border border-white/10 backdrop-blur-xl px-4 py-2 rounded-2xl text-[10px] font-black tracking-widest text-white flex items-center gap-2 hover:bg-white/10 transition-all uppercase">
                    {{ app()->getLocale() }}
                    <svg class="w-4 h-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div
                    class="absolute right-0 mt-3 w-40 bg-[#1e293b]/95 backdrop-blur-2xl rounded-2xl shadow-2xl border border-white/5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden py-2">
                    @foreach (config('project.languages') as $code => $name)
                        <a href="{{ route('lang.switch', $code) }}"
                            class="block px-6 py-3 text-[10px] font-black uppercase tracking-widest hover:bg-white/5 transition-colors {{ app()->getLocale() == $code ? 'text-violet-400' : 'text-slate-400' }}">
                            {{ $name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <main class="w-full">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="absolute bottom-10 left-0 right-0 text-center">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] opacity-50">
                &copy; {{ date('Y') }} {{ config('project.project_name') }} • Powered by
                {{ config('project.company_name') }}
            </p>
        </footer>
    </div>
</body>

</html>
