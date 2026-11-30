@php
    $isLanding = request()->routeIs('home');
    $isLoggedIn = session()->has('users_nama') || auth()->check();
@endphp

<div id="navbar-wrapper" @if ($isLanding) data-floating="false" @endif @class([
    'group z-40 transition-all duration-300',
    'fixed inset-x-0 top-0 data-[floating=true]:px-4 data-[floating=true]:pt-3 sm:data-[floating=true]:px-6 lg:data-[floating=true]:px-8' => $isLanding,
    'sticky top-0 border-b border-ink-200/70 bg-white/95 backdrop-blur-lg' => !$isLanding,
])>
    <header @class([
        'relative mx-auto flex h-16 w-full items-center justify-between transition-all duration-300',
        'max-w-7xl px-4 sm:px-6 lg:px-8' => !$isLanding,
        'max-w-full px-6 sm:px-10 lg:px-16 group-data-[floating=true]:max-w-7xl group-data-[floating=true]:rounded-2xl group-data-[floating=true]:border group-data-[floating=true]:border-ink-200/80 group-data-[floating=true]:bg-white/87 group-data-[floating=true]:px-4 sm:group-data-[floating=true]:px-6 lg:group-data-[floating=true]:px-8 group-data-[floating=true]:backdrop-blur-md group-data-[floating=true]:shadow-lg' => $isLanding,
    ])>
        {{-- Layer gradasi exposure (hanya muncul di landing page sebelum floating) --}}
        @if ($isLanding)
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-0 -z-10 bg-slate-950/40 backdrop-blur-md backdrop-brightness-75 mask-[linear-gradient(to_bottom,black_35%,transparent_100%)] group-data-[floating=true]:hidden">
            </div>
        @endif

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('logo.svg') }}" alt="LocArena" class="h-9 w-auto">
            <span @class([
                'text-lg font-bold tracking-tight transition-colors duration-300',
                'text-white group-data-[floating=true]:text-ink-900' => $isLanding,
                'text-ink-900' => !$isLanding,
            ])>Loc
                <span class="text-brand-500">Arena</span>
            </span>
        </a>

        {{-- Menu Tengah --}}
        <nav class="flex items-center gap-1">
            @php
                $linkClass = $isLanding
                    ? 'btn-ghost text-white/85 transition-colors hover:bg-white/10 hover:text-white group-data-[floating=true]:text-ink-600 group-data-[floating=true]:hover:bg-black/5 group-data-[floating=true]:hover:text-ink-900'
                    : 'rounded-lg px-3 py-2 text-sm font-medium text-ink-600 transition-colors hover:bg-ink-100 hover:text-ink-900';
            @endphp
            <a href="{{ route('venue.index') }}" class="{{ $linkClass }}">Cari Lapangan</a>
            <a href="{{ route('terms') }}" class="{{ $linkClass }}">Syarat & Ketentuan</a>
            <a href="{{ route('register') }}?role=pemilik" class="{{ $linkClass }}">Untuk Pemilik</a>
        </nav>

        {{-- Kanan Atas: Tetap Cek Status Login di Semua Halaman --}}
        <div class="flex items-center gap-2.5">
            @if ($isLoggedIn)
                <a href="{{ route('transaksi.index') }}" aria-label="Notifikasi" @class([
                    'relative rounded-xl border p-2.5 transition-colors',
                    'border-white/20 bg-white/10 text-white hover:bg-white/20 group-data-[floating=true]:border-ink-200 group-data-[floating=true]:bg-ink-50 group-data-[floating=true]:text-ink-700 group-data-[floating=true]:hover:bg-ink-100' => $isLanding,
                    'border-ink-200 bg-ink-50 text-ink-700 hover:bg-ink-100' => !$isLanding,
                ])>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span
                        class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                </a>
                @php
                    $namaUser = session('users_nama', auth()->user()?->nama ?? 'U');
                    $inisial = mb_strtoupper(mb_substr(trim($namaUser), 0, 1));
                @endphp

                <a
                    href="{{ route('profil.edit') }}"
                    title="{{ $namaUser }}"
                    aria-label="Profil {{ $namaUser }}"
                    @class([
                        'grid h-10 w-10 shrink-0 place-items-center rounded-full text-sm font-bold transition-colors',
                        'border border-white/25 bg-white/15 text-white hover:bg-white/25 group-data-[floating=true]:border-transparent group-data-[floating=true]:bg-brand-500 group-data-[floating=true]:text-white group-data-[floating=true]:hover:bg-brand-600' => $isLanding,
                        'bg-brand-500 text-white hover:bg-brand-600' => ! $isLanding,
                    ])
                >
                    {{ $inisial }}
                </a>
            @else
                <a href="{{ route('login') }}" @class([
                    'btn-ghost',
                    'text-white hover:bg-white/10 group-data-[floating=true]:text-ink-700 group-data-[floating=true]:hover:bg-black/5' => $isLanding,
                    'text-ink-700' => !$isLanding,
                ])>Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
            @endif
        </div>
    </header>
</div>


@if ($isLanding)
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const wrapper = document.getElementById('navbar-wrapper');
            const hero = document.getElementById('hero-section');
            if (!wrapper) return;

            const setFloating = (state) => {
                wrapper.dataset.floating = state ? 'true' : 'false';
            };

            if (hero) {
                new IntersectionObserver(
                    ([entry]) => setFloating(!entry.isIntersecting && entry.boundingClientRect.top < 0),
                    { threshold: 0 }
                ).observe(hero);
            } else {
                window.addEventListener('scroll', () => setFloating(window.scrollY > 80), { passive: true });
            }
        });
    </script>
@endif
