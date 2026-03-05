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
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body
    class="bg-[#0f172a] text-slate-200 min-h-screen flex flex-col items-center justify-center p-6 overflow-hidden relative">
    <!-- Language Switcher Top Right -->
    <div class="absolute top-6 right-6 z-20">
        <div class="relative group">
            <button
                class="glass px-4 py-2 rounded-xl text-[10px] font-black text-white flex items-center gap-2 hover:bg-white/5 transition-all">
                {{ strtoupper(app()->getLocale()) }}
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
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
    </div>
    <!-- Abstract blobs -->
    <div
        class="absolute top-0 -left-4 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
    </div>
    <div
        class="absolute top-0 -right-4 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
    </div>
    <div
        class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000">
    </div>

    <div class="w-full max-w-md z-10">
        <div
            class="glass p-10 md:p-14 rounded-[3.5rem] shadow-2xl border border-white/5 relative overflow-hidden group">
            <div
                class="absolute -top-24 -right-24 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-all duration-1000">
            </div>
            <div class="text-center mb-10">
                <h1
                    class="text-3xl font-black bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent mb-2">
                    {{ config('project.project_name') }}
                </h1>
                <p class="text-slate-400 text-sm font-medium tracking-tight opacity-70 italic">
                    {{ __('messages.login_title') }}</p>
            </div>

            <form action="{{ $loginUrl }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label
                            class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 px-2">{{ __('messages.email') }}</label>
                        <input type="email" name="email" required
                            class="w-full bg-[#1e293b]/50 border border-slate-700/50 rounded-2xl px-6 py-4 text-white placeholder-slate-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-lg"
                            placeholder="name@example.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1 uppercase font-black tracking-widest px-2">
                                {{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2 px-2">{{ __('messages.password') }}</label>
                        <input type="password" name="password" required
                            class="w-full bg-[#1e293b]/50 border border-slate-700/50 rounded-2xl px-6 py-4 text-white placeholder-slate-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-lg"
                            placeholder="••••••••">
                    </div>
                    <div class="flex items-center justify-between">
                        <label
                            class="flex items-center text-[10px] font-black text-slate-500 uppercase tracking-widest cursor-pointer group">
                            <input type="checkbox" name="remember"
                                class="mr-3 w-5 h-5 rounded-lg border-slate-700 bg-slate-800 text-blue-500 focus:ring-blue-500/20 transition-all">
                            {{ __('messages.remember_me') }}
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-[10px] font-black text-blue-400 hover:text-blue-300 transition-colors uppercase tracking-widest">{{ __('messages.forgot_password') }}</a>
                        @endif
                    </div>
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-black py-5 rounded-[2rem] transition-all shadow-[0_15px_30px_rgba(59,130,246,0.3)] hover:shadow-blue-500/40 active:scale-[0.98] uppercase tracking-[0.4em] text-xs">
                        {{ __('messages.login') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
