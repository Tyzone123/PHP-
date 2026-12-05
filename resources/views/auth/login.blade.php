<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in — {{ config('app.name', 'MyBlog') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-indigo-500 selection:text-white">

    <!-- Top Navigation Bar -->
    <header class="w-full border-b border-slate-800/80 bg-slate-950/70 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-16 flex justify-between items-center">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-500/30">
                    M
                </div>
                <span class="text-lg font-bold tracking-tight text-white">MyBlog</span>
            </a>

            @if (Route::has('register'))
                <nav class="flex items-center gap-4">
                    <span class="hidden sm:inline text-sm text-slate-400">New here?</span>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-medium transition shadow-md shadow-indigo-600/20">
                        Register
                    </a>
                </nav>
            @endif
        </div>
    </header>

    <!-- Main Login Section -->
    <main class="relative isolate px-6 py-16 my-auto">
        <!-- Subtle Background Glow -->
        <div class="absolute inset-x-0 -top-20 -z-10 transform-gpu overflow-hidden blur-3xl pointer-events-none">
            <div class="relative left-1/2 aspect-[1155/678] w-[36rem] -translate-x-1/2 bg-gradient-to-tr from-indigo-500 to-purple-600 opacity-20"></div>
        </div>

        <div style="max-width: 480px; width: 100%;" class="mx-auto">
            <div class="p-8 sm:p-10 rounded-2xl bg-slate-900/80 backdrop-blur-sm border border-slate-800 shadow-2xl">
                
                <!-- Card Header -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-extrabold tracking-tight text-white">
                        Welcome <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-violet-400">Back</span>
                    </h1>
                    <p class="text-sm text-slate-400 mt-2">
                        Sign in to your MyBlog account to continue
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4 text-emerald-400 text-sm" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300 mb-2">
                            {{ __('Email') }}
                        </label>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus 
                               autocomplete="username"
                               placeholder="you@example.com"
                               class="w-full px-4 py-3 rounded-xl bg-slate-950/70 border border-slate-800 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-400" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-sm font-medium text-slate-300">
                                {{ __('Password') }}
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-medium text-indigo-400 hover:text-indigo-300 transition">
                                    {{ __('Forgot password?') }}
                                </a>
                            @endif
                        </div>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               required 
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full px-4 py-3 rounded-xl bg-slate-950/70 border border-slate-800 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-400" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input id="remember_me" 
                               type="checkbox" 
                               name="remember"
                               class="w-4 h-4 rounded bg-slate-950 border-slate-700 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-900">
                        <label for="remember_me" class="ms-2 text-sm text-slate-400 select-none">
                            {{ __('Remember me') }}
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-xl shadow-lg shadow-indigo-600/30 transition duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-slate-900">
                            {{ __('Log in') }}
                        </button>
                    </div>
                </form>

                <!-- Bottom Register Link -->
                @if (Route::has('register'))
                    <p class="mt-7 text-center text-sm text-slate-400">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="font-medium text-indigo-400 hover:text-indigo-300 transition">
                            Create one
                        </a>
                    </p>
                @endif
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 py-6 text-center text-sm text-slate-500">
        Developed by Thomas Bandoy &bull; {{ date('Y') }}
    </footer>

</body>
</html>
