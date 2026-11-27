@extends('layouts.public-guest')

@section('title', 'BookArena — Booking Lapangan Olahraga')

@section('content')
    <section class="relative overflow-hidden bg-ink-950">
        <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 15% 20%, #10b981 0, transparent 35%), radial-gradient(circle at 85% 10%, #0ea5e9 0, transparent 30%);"></div>
        <div class="relative mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-brand-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                    Cek jadwal real-time · Bayar penuh tanpa ribet
                </span>
                <h1 class="mt-5 text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Main tanpa drama.<br>
                    <span class="text-brand-400">Booking lapangan</span> jadi gampang.
                </h1>
                <p class="mt-5 max-w-2xl text-base text-ink-300 sm:text-lg">
                    Temukan futsal, badminton, basket, dan lapangan favoritmu. Pilih jam, bayar lunas, lalu datang dan main.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('venue.index') }}" class="btn-primary">Cari lapangan</a>
                    <a href="{{ route('terms') }}" class="btn border border-white/20 text-white hover:bg-white/10">Baca syarat & ketentuan</a>
                </div>
            </div>

            <form method="GET" action="{{ route('venue.index') }}" class="mt-10 rounded-3xl border border-white/10 bg-white p-4 shadow-2xl sm:p-5">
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
                                <option value="{{ $harga }}">{{ 'Rp '.number_format($harga, 0, ',', '.') }}</option>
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

    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Pilih olahragamu</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink-900 sm:text-3xl">Lapangan untuk setiap permainan</h2>
            </div>
            <a href="{{ route('venue.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Lihat semua lapangan →</a>
        </div>
        <div class="mt-6 flex flex-wrap gap-2">
            @foreach ($jenis as $item)
                <a href="{{ route('venue.index', ['jenis_lapangan_id' => $item->id]) }}" class="inline-flex items-center gap-2 rounded-full border border-ink-200 bg-white px-4 py-2 text-sm font-semibold text-ink-700 shadow-sm transition hover:border-brand-300 hover:text-brand-700">
                    <span class="grid h-6 w-6 place-items-center rounded-full bg-brand-50 text-[10px] font-bold text-brand-700">{{ mb_substr($item->nama, 0, 1) }}</span>
                    {{ $item->nama }}
                </a>
            @endforeach
        </div>
    </section>

    <section class="bg-white py-14">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Venue pilihan</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink-900 sm:text-3xl">Siap dipesan minggu ini</h2>
                </div>
                <a href="{{ route('venue.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Jelajahi semua →</a>
            </div>
            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($venues as $venue)
                    <x-venue-card :venue="$venue" />
                @empty
                    <div class="sm:col-span-2 lg:col-span-3">
                        <x-empty-state title="Belum ada venue" description="Venue akan muncul di sini setelah ditambahkan pemilik." />
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-3">
            <div class="card card-body">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-50 text-lg font-bold text-brand-700">1</span>
                <h3 class="mt-4 font-bold text-ink-900">Cari & pilih slot</h3>
                <p class="mt-1 text-sm text-ink-500">Filter lokasi dan jenis lapangan. Ketersediaan jam dicek langsung.</p>
            </div>
            <div class="card card-body">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-50 text-lg font-bold text-amber-700">2</span>
                <h3 class="mt-4 font-bold text-ink-900">Bayar lunas</h3>
                <p class="mt-1 text-sm text-ink-500">Slot ditahan selama 15 menit. Satu klik untuk membayar penuh.</p>
            </div>
            <div class="card card-body">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-sky-50 text-lg font-bold text-sky-700">3</span>
                <h3 class="mt-4 font-bold text-ink-900">Datang & main</h3>
                <p class="mt-1 text-sm text-ink-500">Transaksi langsung lunas setelah pembayaran dicatat.</p>
            </div>
        </div>
    </section>

    <section class="bg-ink-950 py-14">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Punya lapangan? Gabung jadi pemilik.</h2>
                <p class="mt-2 max-w-xl text-sm text-ink-300">Kelola venue, lapangan, jam operasional, dan booking manual dalam satu dashboard.</p>
            </div>
            <a href="{{ route('register', ['role' => 'pemilik']) }}" class="btn-primary shrink-0">Daftar sebagai pemilik</a>
        </div>
    </section>
@endsection
