<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BookArena')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-gradient-to-br from-ink-950 via-ink-900 to-brand-950 p-4">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-500 text-white shadow-lg shadow-brand-500/30">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 7l14 10M19 7L5 17"/></svg>
                </span>
                <span class="text-2xl font-bold tracking-tight text-white">Book<span class="text-brand-400">Arena</span></span>
            </a>
            <p class="mt-2 text-sm text-ink-300">@yield('subtitle', 'Masuk atau daftar untuk mulai booking lapangan.')</p>
        </div>

        <div class="rounded-3xl border border-white/10 bg-white p-6 shadow-2xl sm:p-8">
            @if (session('status'))
                <x-alert type="success" :message="session('status')" class="mb-4" />
            @endif
            @if (session('error'))
                <x-alert type="error" :message="session('error')" class="mb-4" />
            @endif

            @yield('content')
        </div>

        <p class="mt-6 text-center text-xs text-ink-400">
            &copy; {{ date('Y') }} BookArena. <a href="{{ route('terms') }}" class="underline hover:text-white">Syarat & Ketentuan</a>
        </p>
    </div>
</body>
</html>
