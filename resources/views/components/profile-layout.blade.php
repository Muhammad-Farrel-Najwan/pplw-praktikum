@php
    $user = auth()->user();
@endphp

<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Sidebar Menu Akun (Kiri) --}}
        <aside class="lg:col-span-4 xl:col-span-3">
            <div class="card overflow-hidden">
                {{-- Info Singkat User --}}
                <div class="flex items-center gap-3 border-b border-ink-100 p-5">
                    <div class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-brand-100 text-base font-bold text-brand-700">
                        {{ mb_substr($user->nama, 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-ink-900">{{ $user->nama }}</p>
                        <p class="truncate text-xs text-ink-500">{{ $user->email }}</p>
                    </div>
                </div>

                {{-- Menu Navigasi --}}
                <nav class="space-y-1 p-3">
                    <a
                        href="{{ route('profil.edit') }}"
                        @class([
                            'flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                            'bg-brand-50 font-semibold text-brand-700' => request()->routeIs('profil.edit'),
                            'text-ink-600 hover:bg-ink-100 hover:text-ink-900' => ! request()->routeIs('profil.edit'),
                        ])
                    >
                        <x-icons name="user" class="size-4" />
                        <span>Data Pribadi</span>
                    </a>

                    <a
                        href="{{ route('profil.password.edit') }}"
                        @class([
                            'flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                            'bg-brand-50 font-semibold text-brand-700' => request()->routeIs('profil.password.edit'),
                            'text-ink-600 hover:bg-ink-100 hover:text-ink-900' => ! request()->routeIs('profil.password.edit'),
                        ])
                    >
                        <x-icons name="lock" class="size-4" />
                        <span>Ubah Password</span>
                    </a>

                    <a
                        href="{{ route('transaksi.index') }}"
                        @class([
                            'flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                            'bg-brand-50 font-semibold text-brand-700' => request()->routeIs('transaksi.*'),
                            'text-ink-600 hover:bg-ink-100 hover:text-ink-900' => ! request()->routeIs('transaksi.*'),
                        ])
                    >
                        <x-icons name="receipt" class="size-4" />
                        <span>Riwayat Pesanan</span>
                    </a>

                    <div class="my-2 border-t border-ink-100"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-rose-600 transition-colors hover:bg-rose-50">
                            <x-icons name="logout" class="size-4" />
                            <span>Keluar</span>
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        {{-- Konten Utama (Kanan) --}}
        <div class="min-w-0 lg:col-span-8 xl:col-span-9">
            {{ $slot }}
        </div>
    </div>
</div>
