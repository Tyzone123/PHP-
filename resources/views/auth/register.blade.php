<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — {{ config('app.name', 'MyBlog') }}</title>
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

            @if (Route::has('login'))
                <nav class="flex items-center gap-4">
                    <span class="hidden sm:inline text-sm text-slate-400">Already have an account?</span>
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-medium transition shadow-md shadow-indigo-600/20">
                        Log in
                    </a>
                </nav>
            @endif
        </div>
    </header>

    <!-- Main Register Section -->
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
                        Create <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-violet-400">Account</span>
                    </h1>
                    <p class="text-sm text-slate-400 mt-2">
                        Join MyBlog to start writing and sharing
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-300 mb-2">
                            {{ __('Name') }}
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe"
                            class="w-full px-4 py-3 rounded-xl bg-slate-950/70 border border-slate-800 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs text-rose-400" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300 mb-2">
                            {{ __('Email') }}
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com"
                            class="w-full px-4 py-3 rounded-xl bg-slate-950/70 border border-slate-800 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-400" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-300 mb-2">
                            {{ __('Password') }}
                        </label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                            class="w-full px-4 py-3 rounded-xl bg-slate-950/70 border border-slate-800 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-400" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-2">
                            {{ __('Confirm Password') }}
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                            class="w-full px-4 py-3 rounded-xl bg-slate-950/70 border border-slate-800 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs text-rose-400" />
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-xl shadow-lg shadow-indigo-600/30 transition duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-slate-900">
                            {{ __('Register') }}
                        </button>
                    </div>
                </form>

                <!-- Bottom Login Link -->
                @if (Route::has('login'))
                    <p class="mt-7 text-center text-sm text-slate-400">
                        {{ __('Already registered?') }}
                        <a href="{{ route('login') }}" class="font-medium text-indigo-400 hover:text-indigo-300 transition">
                            Sign in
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
