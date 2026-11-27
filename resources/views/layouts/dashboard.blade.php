<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — BookArena</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink-100">
    @php
        $peran = auth()->user()->namaPeran();
        $nama = auth()->user()->nama;
    @endphp
    <div class="flex min-h-screen">
        <aside id="dashboard-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full bg-ink-950 px-4 py-5 transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-500 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 7l14 10M19 7L5 17"/></svg>
                    </span>
                    <span class="text-lg font-bold text-white">Book<span class="text-brand-400">Arena</span></span>
                </a>
                <button type="button" class="rounded-lg p-2 text-ink-300 hover:bg-white/10 lg:hidden" data-sidebar-close aria-label="Tutup menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <nav class="mt-8 space-y-1">
                @if ($peran === 'admin')
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-500">Administrasi</p>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'sidebar-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.pengguna.index') }}" class="sidebar-link {{ request()->routeIs('admin.pengguna.*') ? 'sidebar-link-active' : '' }}">Pengguna</a>
                    <a href="{{ route('admin.venue.index') }}" class="sidebar-link {{ request()->routeIs('admin.venue.*') ? 'sidebar-link-active' : '' }}">Venue</a>
                    <a href="{{ route('admin.wilayah.index') }}" class="sidebar-link {{ request()->routeIs('admin.wilayah.*') ? 'sidebar-link-active' : '' }}">Wilayah</a>
                    <a href="{{ route('admin.jenis.index') }}" class="sidebar-link {{ request()->routeIs('admin.jenis.*') ? 'sidebar-link-active' : '' }}">Jenis Lapangan</a>
                    <a href="{{ route('admin.transaksi.index') }}" class="sidebar-link {{ request()->routeIs('admin.transaksi.*') ? 'sidebar-link-active' : '' }}">Transaksi</a>
                    <a href="{{ route('admin.pembayaran.index') }}" class="sidebar-link {{ request()->routeIs('admin.pembayaran.*') ? 'sidebar-link-active' : '' }}">Pembayaran</a>
                    <a href="{{ route('admin.rating.index') }}" class="sidebar-link {{ request()->routeIs('admin.rating.*') ? 'sidebar-link-active' : '' }}">Rating</a>
                @elseif ($peran === 'pemilik')
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-500">Pemilik</p>
                    <a href="{{ route('owner.dashboard') }}" class="sidebar-link {{ request()->routeIs('owner.dashboard') ? 'sidebar-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('owner.venue.index') }}" class="sidebar-link {{ request()->routeIs('owner.venue.*') ? 'sidebar-link-active' : '' }}">Venue</a>
                    <a href="{{ route('owner.lapangan.index') }}" class="sidebar-link {{ request()->routeIs('owner.lapangan.*') ? 'sidebar-link-active' : '' }}">Lapangan</a>
                    <a href="{{ route('owner.jadwal.index') }}" class="sidebar-link {{ request()->routeIs('owner.jadwal.*') ? 'sidebar-link-active' : '' }}">Jam Operasional</a>
                    <a href="{{ route('owner.transaksi.index') }}" class="sidebar-link {{ request()->routeIs('owner.transaksi.*') ? 'sidebar-link-active' : '' }}">Transaksi & Booking Manual</a>
                    <a href="{{ route('owner.rating.index') }}" class="sidebar-link {{ request()->routeIs('owner.rating.*') ? 'sidebar-link-active' : '' }}">Rating</a>
                @else
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-500">Akun Saya</p>
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('transaksi.index') }}" class="sidebar-link {{ request()->routeIs('transaksi.*') ? 'sidebar-link-active' : '' }}">Transaksi Saya</a>
                    <a href="{{ route('profil.edit') }}" class="sidebar-link {{ request()->routeIs('profil.*') ? 'sidebar-link-active' : '' }}">Profil</a>
                @endif

                @if ($peran === 'user')
                    <p class="px-3 pt-5 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-500">Umum</p>
                    <a href="{{ route('venue.index') }}" class="sidebar-link">Cari Lapangan</a>
                    <a href="{{ route('terms') }}" class="sidebar-link">Syarat & Ketentuan</a>
                @endif
            </nav>

            <div class="absolute inset-x-4 bottom-5 rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="truncate text-sm font-semibold text-white">{{ $nama }}</p>
                <p class="truncate text-xs text-ink-400">{{ auth()->user()->email }}</p>
                <p class="mt-1 text-[11px] uppercase tracking-wide text-brand-300">{{ $peran }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full rounded-xl bg-white/10 px-3 py-2 text-xs font-semibold text-white hover:bg-white/20">Keluar</button>
                </form>
            </div>
        </aside>

        <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-ink-950/50 lg:hidden" data-sidebar-close></div>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-ink-200 bg-white/90 px-4 backdrop-blur sm:px-6">
                <button type="button" class="rounded-lg p-2 text-ink-600 hover:bg-ink-100 lg:hidden" data-sidebar-open aria-label="Buka menu">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <p class="text-xs font-medium uppercase tracking-wider text-ink-400">{{ $peran }}</p>
                    <h1 class="truncate text-base font-semibold text-ink-900">@yield('heading', 'Dashboard')</h1>
                </div>
                <div class="ml-auto flex items-center gap-3">
                    <a href="{{ route('profil.edit') }}" class="hidden rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 sm:inline-flex">{{ $nama }}</a>
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">{{ mb_substr($nama, 0, 1) }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('status'))
                    <x-alert type="success" :message="session('status')" class="mb-5" />
                @endif
                @if (session('error'))
                    <x-alert type="error" :message="session('error')" class="mb-5" />
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('dashboard-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const openSidebar = () => { sidebar.classList.remove('-translate-x-full'); backdrop.classList.remove('hidden'); };
        const closeSidebar = () => { sidebar.classList.add('-translate-x-full'); backdrop.classList.add('hidden'); };
        document.querySelectorAll('[data-sidebar-open]').forEach((b) => b.addEventListener('click', openSidebar));
        document.querySelectorAll('[data-sidebar-close]').forEach((b) => b.addEventListener('click', closeSidebar));
    </script>
    @stack('scripts')
</body>
</html>
