<x-guest-layout>
    <x-slot:title>Verify Email — {{ config('app.name', 'MyBlog') }}</x-slot:title>

    <!-- Card Header -->
    <div class="text-center mb-8">
        <div class="mx-auto w-12 h-12 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
            Verify your <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-violet-400">email</span>
        </h1>
        <p class="text-sm text-slate-400 mt-2 leading-relaxed">
            {{ __('Thanks for signing up! Please verify your email address by clicking on the link we just emailed to you.') }}
        </p>
    </div>

    <!-- Verification Sent Alert -->
    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs text-center leading-relaxed">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <!-- Resend Verification Form -->
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf

        <button type="submit"
            class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-semibold text-sm rounded-xl shadow-lg shadow-indigo-600/25 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-slate-900 cursor-pointer">
            {{ __('Resend Verification Email') }}
        </button>
    </form>

    <!-- Logout Action -->
    <div class="mt-8 pt-6 border-t border-slate-800/80 text-center">
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf

            <button type="submit" class="text-sm font-medium text-slate-400 hover:text-rose-400 transition cursor-pointer focus:outline-none">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
