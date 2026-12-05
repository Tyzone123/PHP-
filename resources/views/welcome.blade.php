<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome To MyBlog</title>
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-indigo-500 selection:text-white">

    <!-- Top Navigation Bar -->
    <header class="w-full border-b border-slate-800/80 bg-slate-950/70 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-16 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2.5">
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

    <!-- Hero Section -->
    <main class="relative isolate px-6 py-20 my-auto">
        <!-- Subtle Background Glow -->
        <div class="absolute inset-x-0 -top-20 -z-10 transform-gpu overflow-hidden blur-3xl pointer-events-none">
            <div class="relative left-1/2 aspect-[1155/678] w-[36rem] -translate-x-1/2 bg-gradient-to-tr from-indigo-500 to-purple-600 opacity-20"></div>
        </div>

        <div class="max-w-3xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-medium bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 mb-8">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Laravel v{{ Illuminate\Foundation\Application::VERSION }} &bull; PHP v{{ PHP_VERSION }}
            </div>

            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-white mb-6 leading-tight">
                Build &amp; Test Ideas on
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-violet-400">
                    MyBlog
                </span>
            </h1>

            <p class="text-lg text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                Welcome to My Blog, Where I Test My Laravel Site.
            </p>

            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="px-6 py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-indigo-600/30 transition">
                    Create an Account
                </a>
                <a href="{{ route('login') }}" class="px-6 py-3.5 bg-slate-900 hover:bg-slate-800 text-slate-200 font-semibold rounded-xl border border-slate-700 transition">
                    Sign In
                </a>
            </div>

            <!-- Feature Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-16 text-left">
                <div class="p-5 rounded-2xl bg-slate-900/60 border border-slate-800">
                    <h3 class="font-semibold text-white mb-1">Environment Ready</h3>
                    <p class="text-sm text-slate-400">Configured env variables and clean Laravel 13 architecture.</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900/60 border border-slate-800">
                    <h3 class="font-semibold text-white mb-1">Database Connected</h3>
                    <p class="text-sm text-slate-400">Migrated schemas ready for storing users and application data.</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-900/60 border border-slate-800">
                    <h3 class="font-semibold text-white mb-1">Auth Scaffolding</h3>
                    <p class="text-sm text-slate-400">Working registration, login, and protected dashboard routes.</p>
                </div>
            </div>

            <!-- Recent Posts Feed -->
            <div class="mt-20 text-left">
                <div class="flex items-center justify-between border-b border-slate-800 pb-4 mb-6">
                    <h2 class="text-2xl font-bold text-white">Latest Posts</h2>
                    <span class="text-xs font-medium text-indigo-400 bg-indigo-500/10 px-3 py-1 rounded-full border border-indigo-500/20">
                        Community Feed
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse($posts as $post)
                        <article class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-slate-700 transition">
                            <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-indigo-400">
                                        {{ $post->user->name ?? 'Unknown User' }}
                                    </span>
                                    <span>&bull;</span>
                                    <time>{{ $post->created_at?->format('M d, Y') ?? 'Just now' }}</time>
                                </div>
                                <span class="font-mono text-slate-500">
                                    POST #{{ $post->id }}
                                </span>
                            </div>

                            <p class="text-slate-200 leading-relaxed">
                                {{ $post->description }}
                            </p>
                        </article>
                    @empty
                        <div class="p-8 rounded-2xl bg-slate-900/40 border border-slate-800/80 text-center">
                            <p class="text-slate-400">No posts published yet. Sign in to create the first one!</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Links -->
                <div class="mt-8">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 py-6 text-center text-sm text-slate-500">
        Developed by Thomas Bandoy &bull; {{ date('Y') }}
    </footer>

</body>
</html>
