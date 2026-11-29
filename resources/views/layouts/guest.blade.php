<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <title>@yield('title', 'LocArena')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-gradient-to-br from-ink-950 via-ink-900 to-brand-950 p-4">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <img src="{{ asset('logo.svg') }}" alt="LocArena" class="h-12 w-auto">
                <span class="text-2xl font-bold tracking-tight text-white">Loc<span class="text-brand-400">Arena</span></span>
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
            &copy; {{ date('Y') }} LocArena. <a href="{{ route('terms') }}" class="underline hover:text-white">Syarat & Ketentuan</a>
        </p>
    </div>
</body>
</html>
