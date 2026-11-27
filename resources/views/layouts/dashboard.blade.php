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
                @php($role = auth()->user()->role)

                @if ($role === \App\Enums\UserRole::Admin)
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-500">Administrasi</p>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'sidebar-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.venues.index') }}" class="sidebar-link {{ request()->routeIs('admin.venues.*') ? 'sidebar-link-active' : '' }}">Venue & Persetujuan</a>
                    <a href="{{ route('admin.change-requests.index') }}" class="sidebar-link {{ request()->routeIs('admin.change-requests.*') ? 'sidebar-link-active' : '' }}">Permintaan Perubahan</a>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'sidebar-link-active' : '' }}">Pengguna</a>
                    <a href="{{ route('admin.bookings.index') }}" class="sidebar-link {{ request()->routeIs('admin.bookings.*') ? 'sidebar-link-active' : '' }}">Booking</a>
                    <a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'sidebar-link-active' : '' }}">Pembayaran</a>
                    <a href="{{ route('admin.refunds.index') }}" class="sidebar-link {{ request()->routeIs('admin.refunds.*') ? 'sidebar-link-active' : '' }}">Refund</a>
                    <a href="{{ route('admin.payouts.index') }}" class="sidebar-link {{ request()->routeIs('admin.payouts.*') ? 'sidebar-link-active' : '' }}">Payout Owner</a>
                    <a href="{{ route('admin.sports.index') }}" class="sidebar-link {{ request()->routeIs('admin.sports.*') ? 'sidebar-link-active' : '' }}">Kategori Olahraga</a>
                    <a href="{{ route('admin.facilities.index') }}" class="sidebar-link {{ request()->routeIs('admin.facilities.*') ? 'sidebar-link-active' : '' }}">Fasilitas</a>
                    <a href="{{ route('admin.audit-logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.audit-logs.*') ? 'sidebar-link-active' : '' }}">Audit Log</a>
                @elseif ($role === \App\Enums\UserRole::Owner)
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-500">Pemilik</p>
                    <a href="{{ route('owner.dashboard') }}" class="sidebar-link {{ request()->routeIs('owner.dashboard') ? 'sidebar-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('owner.venues.index') }}" class="sidebar-link {{ request()->routeIs('owner.venues.*') || request()->routeIs('owner.fields.*') ? 'sidebar-link-active' : '' }}">Venue & Lapangan</a>
                    <a href="{{ route('owner.bookings.index') }}" class="sidebar-link {{ request()->routeIs('owner.bookings.*') ? 'sidebar-link-active' : '' }}">Booking</a>
                    <a href="{{ route('owner.calendar.index') }}" class="sidebar-link {{ request()->routeIs('owner.calendar.*') ? 'sidebar-link-active' : '' }}">Kalender Jadwal</a>
                    <a href="{{ route('owner.reviews.index') }}" class="sidebar-link {{ request()->routeIs('owner.reviews.*') ? 'sidebar-link-active' : '' }}">Review</a>
                    <a href="{{ route('owner.earnings.index') }}" class="sidebar-link {{ request()->routeIs('owner.earnings.*') ? 'sidebar-link-active' : '' }}">Pendapatan</a>
                @else
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-500">Akun Saya</p>
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('bookings.index') }}" class="sidebar-link {{ request()->routeIs('bookings.*') ? 'sidebar-link-active' : '' }}">Booking Saya</a>
                    <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'sidebar-link-active' : '' }}">Profil & Verifikasi</a>
                @endif

                <p class="px-3 pt-5 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-500">Umum</p>
                <a href="{{ route('venues.index') }}" class="sidebar-link">Cari Lapangan</a>
                <a href="{{ route('terms') }}" class="sidebar-link">Syarat & Ketentuan</a>
            </nav>

            <div class="absolute inset-x-4 bottom-5 rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-ink-400">{{ auth()->user()->email }}</p>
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
                    <p class="text-xs font-medium uppercase tracking-wider text-ink-400">{{ $role->label() }}</p>
                    <h1 class="truncate text-base font-semibold text-ink-900">@yield('heading', 'Dashboard')</h1>
                </div>
                <div class="ml-auto flex items-center gap-3">
                    <a href="{{ route('notifications.index') }}" class="relative rounded-lg p-2 text-ink-500 transition hover:bg-ink-100 hover:text-ink-800" aria-label="Notifikasi">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/></svg>
                        @if (auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-rose-500"></span>
                        @endif
                    </a>
                    <span class="hidden rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 sm:inline-flex">{{ now()->translatedFormat('d M Y') }}</span>
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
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

        const openSidebar = () => {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        };

        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        };

        document.querySelectorAll('[data-sidebar-open]').forEach((button) => button.addEventListener('click', openSidebar));
        document.querySelectorAll('[data-sidebar-close]').forEach((button) => button.addEventListener('click', closeSidebar));
    </script>
    @stack('scripts')
</body>
</html>
