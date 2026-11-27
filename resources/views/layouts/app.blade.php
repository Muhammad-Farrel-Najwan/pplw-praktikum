<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BookArena — Booking Lapangan Olahraga')</title>
    <meta name="description" content="@yield('meta_description', 'Cari dan pesan lapangan olahraga favoritmu dengan jadwal real-time.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <header class="sticky top-0 z-40 border-b border-ink-200/70 bg-white/85 backdrop-blur-lg">
        <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 7l14 10M19 7L5 17"/>
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-ink-900">Book<span class="text-brand-600">Arena</span></span>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                <a href="{{ route('venues.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:bg-ink-100 hover:text-ink-900">Cari Lapangan</a>
                <a href="{{ route('terms') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:bg-ink-100 hover:text-ink-900">Syarat & Ketentuan</a>
                @guest
                    <a href="{{ route('register') }}?role=owner" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:bg-ink-100 hover:text-ink-900">Untuk Pemilik</a>
                @endguest
            </nav>

            <div class="hidden items-center gap-2 md:flex">
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="btn-secondary">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-ghost">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
                @endauth
            </div>

            <button type="button" class="rounded-lg p-2 text-ink-600 hover:bg-ink-100 md:hidden" data-menu-toggle="public-menu" aria-label="Buka menu">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <div id="public-menu" class="hidden border-t border-ink-200 bg-white px-4 py-4 md:hidden">
            <div class="flex flex-col gap-1">
                <a href="{{ route('venues.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-700 hover:bg-ink-100">Cari Lapangan</a>
                <a href="{{ route('terms') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-700 hover:bg-ink-100">Syarat & Ketentuan</a>
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-700 hover:bg-ink-100">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-700 hover:bg-ink-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-brand-600 px-3 py-2 text-sm font-semibold text-white">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('status'))
            <div class="mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-alert type="success" :message="session('status')" />
            </div>
        @endif

        @if (session('error'))
            <div class="mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-alert type="error" :message="session('error')" />
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-ink-200 bg-white">
        <div class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 7l14 10M19 7L5 17"/></svg>
                    </span>
                    <span class="text-lg font-bold text-ink-900">Book<span class="text-brand-600">Arena</span></span>
                </div>
                <p class="mt-3 max-w-xs text-sm text-ink-500">Platform booking lapangan olahraga yang mudah, aman, dan transparan.</p>
            </div>
            <div class="text-sm">
                <p class="font-semibold text-ink-900">Jelajahi</p>
                <div class="mt-3 flex flex-col gap-2 text-ink-500">
                    <a href="{{ route('venues.index') }}" class="hover:text-brand-600">Cari Lapangan</a>
                    <a href="{{ route('terms') }}" class="hover:text-brand-600">Syarat & Ketentuan</a>
                    <a href="{{ route('register') }}?role=owner" class="hover:text-brand-600">Daftar sebagai Pemilik</a>
                </div>
            </div>
            <div class="text-sm">
                <p class="font-semibold text-ink-900">Bantuan</p>
                <div class="mt-3 flex flex-col gap-2 text-ink-500">
                    <span>Email: halo@bookarena.test</span>
                    <span>Jam operasional: 08.00–22.00 WIB</span>
                </div>
            </div>
        </div>
        <div class="border-t border-ink-100 py-4 text-center text-xs text-ink-400">
            &copy; {{ date('Y') }} BookArena. Seluruh hak cipta dilindungi.
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
