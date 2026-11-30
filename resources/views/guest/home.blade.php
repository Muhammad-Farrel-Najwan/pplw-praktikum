@extends('layouts.public')

@section('title', 'LocArena — Booking Lapangan Olahraga')

@section('content')
    <section class="relative overflow-hidden bg-ink-950">
        <div class="absolute inset-0 opacity-30"
            style="background-image: radial-gradient(circle at 15% 20%, #10b981 0, transparent 35%), radial-gradient(circle at 85% 10%, #0ea5e9 0, transparent 30%);">
        </div>
        <div class="relative mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <h1
                    class="mt-5 text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl font-title">
                    Main tanpa drama.<br>
                    <span class="text-brand-400">Booking lapangan</span> jadi gampang.
                </h1>
                <p class="mt-5 max-w-2xl text-base text-ink-300 sm:text-lg">
                    Temukan futsal, badminton, basket, dan lapangan favoritmu. Pilih jam, bayar lunas, lalu datang dan main.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('venue.index') }}" class="btn-primary">Cari lapangan</a>
                    <a href="{{ route('terms') }}" class="btn border border-white/20 text-white hover:bg-white/10">Baca
                        syarat & ketentuan</a>
                </div>
            </div>

            <form method="GET" action="{{ route('venue.index') }}"
                class="mt-10 rounded-3xl border border-white/10 bg-white p-4 shadow-2xl sm:p-5">
                <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label class="form-label" for="provinsi_id">Provinsi</label>
                        <select id="provinsi_id" name="provinsi_id" class="form-input" data-province-select>
                            <option value="">Semua provinsi</option>
                            @foreach ($provinsi as $item)
                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="jenis_lapangan_id">Jenis lapangan</label>
                        <select id="jenis_lapangan_id" name="jenis_lapangan_id" class="form-input">
                            <option value="">Semua jenis</option>
                            @foreach ($jenis as $item)
                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="harga_max">Harga maks/jam</label>
                        <select id="harga_max" name="harga_max" class="form-input">
                            <option value="">Semua harga</option>
                            @foreach ([50000, 100000, 150000, 200000, 300000] as $harga)
                                <option value="{{ $harga }}">{{ 'Rp ' . number_format($harga, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn-primary w-full">Cari lapangan</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header: Judul Kiri & Navigasi Panah Kanan (Light Mode) --}}
            <div class="mb-10 flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight text-ink-900 sm:text-4xl">
                        Pilih Jenis Lapangan
                    </h2>
                    <p class="mt-1.5 text-sm text-ink-500 sm:text-base">
                        Temukan venue sesuai cabang olahraga favoritmu.
                    </p>
                </div>

                <div class="flex items-center rounded-xl border border-ink-200 bg-white shadow-xs">
                    <button type="button" id="sport-prev" aria-label="Sebelumnya"
                        class="px-4 py-2.5 text-ink-600 transition hover:text-brand-600 disabled:opacity-30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m0 0l6 6m-6-6l6-6" />
                        </svg>
                    </button>

                    <span class="h-6 w-px bg-ink-200"></span>

                    <button type="button" id="sport-next" aria-label="Berikutnya"
                        class="px-4 py-2.5 text-ink-600 transition hover:text-brand-600 disabled:opacity-30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Slider Kartu Miring (3 Kolom) --}}
            <div id="sport-track"
                class="flex gap-5 overflow-x-auto scroll-smooth scrollbar-none [&::-webkit-scrollbar]:hidden">
                @foreach ($jenis as $items)
                    <a href="{{ route('venue.index', ['jenis_lapangan_id' => $items->id]) }}"
                        class="group relative aspect-16/10 w-[85%] shrink-0 overflow-hidden bg-ink-100 sm:w-[48%] lg:w-[calc(33.333%-0.85rem)]">
                        {{-- BACKGROUND FOTO --}}
                        <img src="{{ asset('assets/images/' . \Illuminate\Support\Str::slug($items->nama) . '.webp') }}"
                            alt="{{ $items->nama }}" loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">

                        {{-- OVERLAY TIPIS --}}
                        <div
                            class="absolute inset-0 bg-linear-to-t from-ink-950/75 via-ink-950/35 to-ink-950/15 transition-opacity duration-300 group-hover:opacity-90">
                        </div>

                        {{-- NAMA JENIS & TOMBOL HOVER --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center font-title">
                            <span class="text-2xl font-black uppercase tracking-wider text-white drop-shadow-sm/50 sm:text-3xl">
                                {{ $items->nama }}
                            </span>

                            <div
                                class="grid grid-rows-[0fr] opacity-0 transition-all duration-300 group-hover:grid-rows-[1fr] group-hover:opacity-100">
                                <div class="overflow-hidden ">
                                    <span
                                        class="mt-1 inline-flex items-center gap-1 rounded-full bg-brand-600 px-6 py-1 text-xs font-semibold tracking-wide text-white shadow-sm">
                                        <span>Cari Venue</span>
                                        <x-icons name="arrow-tr" class="size-4 text-white" />
                                    </span>

                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

        </div>
    </section>

    <section class="bg-white py-14">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Venue pilihan</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink-900 sm:text-3xl">Siap dipesan minggu ini</h2>
                </div>
                <a href="{{ route('venue.index') }}"
                    class="text-sm font-semibold text-brand-600 hover:text-brand-700">Jelajahi semua →</a>
            </div>
            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($venues as $venue)
                    <x-venue-card :venue="$venue" />
                @empty
                    <div class="sm:col-span-2 lg:col-span-3">
                        <x-empty-state title="Belum ada venue"
                            description="Venue akan muncul di sini setelah ditambahkan pemilik." />
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-3">
            <div class="card card-body">
                <span
                    class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-50 text-lg font-bold text-brand-700">1</span>
                <h3 class="mt-4 font-bold text-ink-900">Cari & pilih slot</h3>
                <p class="mt-1 text-sm text-ink-500">Filter lokasi dan jenis lapangan. Ketersediaan jam dicek langsung.</p>
            </div>
            <div class="card card-body">
                <span
                    class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-50 text-lg font-bold text-amber-700">2</span>
                <h3 class="mt-4 font-bold text-ink-900">Bayar lunas</h3>
                <p class="mt-1 text-sm text-ink-500">Slot ditahan selama 15 menit. Satu klik untuk membayar penuh.</p>
            </div>
            <div class="card card-body">
                <span
                    class="grid h-11 w-11 place-items-center rounded-2xl bg-sky-50 text-lg font-bold text-sky-700">3</span>
                <h3 class="mt-4 font-bold text-ink-900">Datang & main</h3>
                <p class="mt-1 text-sm text-ink-500">Transaksi langsung lunas setelah pembayaran dicatat.</p>
            </div>
        </div>
    </section>

    <section class="bg-ink-950 py-14">
        <div
            class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Punya lapangan? Gabung jadi pemilik.</h2>
                <p class="mt-2 max-w-xl text-sm text-ink-300">Kelola venue, lapangan, jam operasional, dan booking manual
                    dalam satu dashboard.</p>
            </div>
            <a href="{{ route('register', ['role' => 'pemilik']) }}" class="btn-primary shrink-0">Daftar sebagai pemilik</a>
        </div>
    </section>
@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const track = document.getElementById('sport-track');
            const prevBtn = document.getElementById('sport-prev');
            const nextBtn = document.getElementById('sport-next');
            if (!track || !prevBtn || !nextBtn) return;

            // Jarak geser pas 1 kartu + gap-5 (20px)
            const getStep = () => {
                const card = track.querySelector('a');
                return card ? card.offsetWidth + 20 : 320;
            };

            // Redupkan tombol panah kalau sudah mentok kiri/kanan
            const updateButtons = () => {
                prevBtn.disabled = track.scrollLeft <= 2;
                nextBtn.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
            };

            prevBtn.addEventListener('click', () => {
                track.scrollBy({ left: -getStep(), behavior: 'smooth' });
            });

            nextBtn.addEventListener('click', () => {
                track.scrollBy({ left: getStep(), behavior: 'smooth' });
            });

            track.addEventListener('scroll', updateButtons, { passive: true });
            window.addEventListener('resize', updateButtons);
            updateButtons();
        });
    </script>
@endpush
