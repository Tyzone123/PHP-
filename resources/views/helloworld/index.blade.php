<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello World — {{ config('app.name', 'MyBlog') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-indigo-500 selection:text-white">

    <!-- Consistent Top Navigation Bar -->
    <header class="w-full border-b border-slate-800/80 bg-slate-950/70 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-16 flex justify-between items-center">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-500/30">
                    M
                </div>
                <span class="text-lg font-bold tracking-tight text-white">MyBlog</span>
            </a>

            @if (Route::has('login'))
                <nav class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-medium transition shadow-md shadow-indigo-600/20">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white transition">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-medium transition shadow-md shadow-indigo-600/20">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative isolate px-6 py-16 my-auto">
        <!-- Subtle Background Glow (Matches welcome.blade) -->
        <div class="absolute inset-x-0 -top-20 -z-10 transform-gpu overflow-hidden blur-3xl pointer-events-none">
            <div class="relative left-1/2 aspect-[1155/678] w-[36rem] -translate-x-1/2 bg-gradient-to-tr from-indigo-500 to-purple-600 opacity-20"></div>
        </div>

        <div class="max-w-2xl mx-auto">
            <div class="p-8 sm:p-10 rounded-2xl bg-slate-900/80 backdrop-blur-sm border border-slate-800 shadow-2xl text-center space-y-6">
                
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-medium bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Laravel v{{ app()->version() }} &bull; Route Active
                </div>

                <!-- Main Heading -->
                <div class="space-y-3">
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white">
                        Hello <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-violet-400">World!</span>
                    </h1>
                    <p class="text-base text-slate-400 leading-relaxed max-w-md mx-auto">
                        Your custom controller, route, and Blade template are up and running smoothly.
                    </p>
                </div>

                <!-- Quick Diagnostic / Route Info Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-left">
                    <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800/80">
                        <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Current Path</span>
                        <p class="text-sm font-mono text-indigo-300 mt-1 truncate">/{{ request()->path() }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800/80">
                        <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Environment</span>
                        <p class="text-sm font-mono text-emerald-400 mt-1">{{ app()->environment() }}</p>
                    </div>
                </div>

                <!-- Navigation Actions -->
                <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition duration-150 shadow-lg shadow-indigo-600/20 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-slate-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                        <span>Back to Home</span>
                    </a>

                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-semibold rounded-xl border border-slate-700 transition duration-150">
                            Go to Dashboard
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </main>

    <!-- Consistent Footer -->
    <footer class="border-t border-slate-800/80 py-6 text-center text-sm text-slate-500">
        Developed by Thomas Bandoy &bull; {{ date('Y') }}
    </footer>

</body>
</html>
