@extends('layouts.app')

@section('content')
    <x-navbar variant="guest" />

    <div class="flex min-h-screen flex-col pt-16">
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
                        <img src="{{ asset('logo.svg') }}" alt="LocArena" class="h-8 w-auto">
                        <span class="text-lg font-bold font-bricolage-grotesque text-ink-900">Loc<span class="text-brand-600">Arena</span></span>
                    </div>
                    <p class="mt-3 max-w-xs text-sm text-ink-500">Platform booking lapangan olahraga yang mudah dan transparan.</p>
                </div>
                <div class="text-sm">
                    <p class="font-semibold text-ink-900">Jelajahi</p>
                    <div class="mt-3 flex flex-col gap-2 text-ink-500">
                        <a href="{{ route('venue.index') }}" class="hover:text-brand-600">Cari Lapangan</a>
                        <a href="{{ route('terms') }}" class="hover:text-brand-600">Syarat & Ketentuan</a>
                    </div>
                </div>
                <div class="text-sm">
                    <p class="font-semibold text-ink-900">Bantuan</p>
                    <div class="mt-3 flex flex-col gap-2 text-ink-500">
                        <span>Email: halo@locarena.test</span>
                        <span>Jam operasional: 08.00–22.00 WIB</span>
                    </div>
                </div>
            </div>
            <div class="border-t border-ink-100 py-4 text-center text-xs text-ink-400">
                © {{ date('Y') }} LocArena. Seluruh hak cipta dilindungi.
            </div>
        </footer>
    </div>
@endsection
