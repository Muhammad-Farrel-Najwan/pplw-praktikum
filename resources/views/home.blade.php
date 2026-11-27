@extends('layouts.app')

@section('title', 'BookArena — Booking Lapangan Olahraga')

@section('content')
    <section class="relative overflow-hidden bg-ink-950">
        <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 15% 20%, #10b981 0, transparent 35%), radial-gradient(circle at 85% 10%, #0ea5e9 0, transparent 30%), radial-gradient(circle at 50% 90%, #f59e0b 0, transparent 30%);"></div>
        <div class="relative mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-brand-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                    Jadwal real-time · Refund transparan
                </span>
                <h1 class="mt-5 text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Main tanpa drama.<br>
                    <span class="text-brand-400">Booking lapangan</span> jadi gampang.
                </h1>
                <p class="mt-5 max-w-2xl text-base text-ink-300 sm:text-lg">
                    Temukan futsal, badminton, basket, dan lapangan favoritmu. Cek slot kosong, bayar DP atau penuh, lalu datang dan main.
                </p>
            </div>

            <form method="GET" action="{{ route('venues.index') }}" class="mt-10 rounded-3xl border border-white/10 bg-white p-4 shadow-2xl sm:p-5">
                <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-6">
                    <div class="lg:col-span-2">
                        <label class="form-label" for="q">Cari venue</label>
                        <input id="q" name="q" type="text" value="{{ request('q') }}" class="form-input" placeholder="Nama venue atau alamat">
                    </div>
                    <div>
                        <label class="form-label" for="province_id">Provinsi</label>
                        <select id="province_id" name="province_id" class="form-input" data-province-select>
                            <option value="">Semua provinsi</option>
                            @foreach ($provinces as $province)
                                <option value="{{ $province->id }}" @selected((int) request('province_id') === $province->id)>{{ $province->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="city_id">Kota/Kabupaten</label>
                        <select id="city_id" name="city_id" class="form-input" data-city-select>
                            <option value="">Semua kota</option>
                            @foreach ($provinces as $province)
                                @foreach ($province->cities as $city)
                                    <option value="{{ $city->id }}" data-province-id="{{ $province->id }}" @selected((int) request('city_id') === $city->id)>{{ $city->name }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="sport_id">Olahraga</label>
                        <select id="sport_id" name="sport_id" class="form-input">
                            <option value="">Semua olahraga</option>
                            @foreach ($sports as $sport)
                                <option value="{{ $sport->id }}" @selected((int) request('sport_id') === $sport->id)>{{ $sport->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="date">Tanggal</label>
                        <input id="date" name="date" type="date" value="{{ request('date') }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays(30)->toDateString() }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label" for="start_time">Jam mulai</label>
                        <select id="start_time" name="start_time" class="form-input">
                            <option value="">Pilih jam</option>
                            @for ($hour = 8; $hour <= 21; $hour++)
                                <option value="{{ str_pad((string) $hour, 2, '0', STR_PAD_LEFT) }}:00" @selected(request('start_time') === str_pad((string) $hour, 2, '0', STR_PAD_LEFT).':00')>{{ str_pad((string) $hour, 2, '0', STR_PAD_LEFT) }}:00</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="max_price">Harga maks/jam</label>
                        <select id="max_price" name="max_price" class="form-input">
                            <option value="">Semua harga</option>
                            @foreach ([50000, 100000, 150000, 200000, 300000] as $price)
                                <option value="{{ $price }}" @selected((int) request('max_price') === $price)>{{ 'Rp '.number_format($price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end lg:col-span-1">
                        <button type="submit" class="btn-primary w-full">Cari lapangan</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="border-b border-ink-200 bg-white">
        <div class="mx-auto grid w-full max-w-7xl grid-cols-2 gap-6 px-4 py-8 sm:px-6 md:grid-cols-4 lg:px-8">
            <div>
                <p class="text-2xl font-bold text-ink-900">{{ number_format($venueCount, 0, ',', '.') }}</p>
                <p class="text-sm text-ink-500">Venue tayang</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-ink-900">{{ number_format($fieldCount, 0, ',', '.') }}</p>
                <p class="text-sm text-ink-500">Lapangan aktif</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-ink-900">{{ number_format($bookingCount, 0, ',', '.') }}</p>
                <p class="text-sm text-ink-500">Booking diproses</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-ink-900">30 hari</p>
                <p class="text-sm text-ink-500">Jendela pemesanan</p>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Pilih olahragamu</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-ink-900 sm:text-3xl">Lapangan untuk setiap permainan</h2>
            </div>
            <a href="{{ route('venues.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Lihat semua lapangan →</a>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            @foreach ($sports as $sport)
                <a href="{{ route('venues.index', ['sport_id' => $sport->id]) }}" class="inline-flex items-center gap-2 rounded-full border border-ink-200 bg-white px-4 py-2 text-sm font-semibold text-ink-700 shadow-sm transition hover:border-brand-300 hover:text-brand-700">
                    <span class="grid h-6 w-6 place-items-center rounded-full bg-brand-50 text-[10px] font-bold text-brand-700">{{ mb_substr($sport->name, 0, 1) }}</span>
                    {{ $sport->name }}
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
                <a href="{{ route('venues.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Jelajahi semua →</a>
            </div>

            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($venues as $venue)
                    <a href="{{ route('venues.show', $venue) }}" class="group overflow-hidden rounded-2xl border border-ink-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                        <div class="relative aspect-[16/10] overflow-hidden bg-ink-100">
                            @if ($venue->primaryPhotoUrl())
                                <img src="{{ $venue->primaryPhotoUrl() }}" alt="{{ $venue->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="grid h-full place-items-center bg-gradient-to-br from-brand-600 to-ink-900 text-2xl font-bold text-white">{{ $venue->name }}</div>
                            @endif
                            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-ink-800 backdrop-blur">{{ $venue->city->name }}</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="line-clamp-1 font-bold text-ink-900">{{ $venue->name }}</h3>
                                <div class="flex shrink-0 items-center gap-1 text-xs font-semibold text-amber-600">
                                    <span>★</span>
                                    <span>{{ $venue->reviews_count > 0 ? number_format((float) $venue->reviews_avg_rating, 1) : 'Baru' }}</span>
                                </div>
                            </div>
                            <p class="mt-1 line-clamp-1 text-sm text-ink-500">{{ $venue->address }}</p>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($venue->activeFields->pluck('sport.name')->unique()->take(3) as $sportName)
                                    <span class="badge bg-ink-100 text-ink-600">{{ $sportName }}</span>
                                @endforeach
                            </div>
                            <div class="mt-4 flex items-center justify-between border-t border-ink-100 pt-3">
                                <div>
                                    <p class="text-xs text-ink-400">Mulai dari</p>
                                    <p class="font-bold text-ink-900">Rp {{ number_format($venue->activeFields->min('price_per_hour') ?? 0, 0, ',', '.') }}<span class="text-xs font-normal text-ink-400">/jam</span></p>
                                </div>
                                <span class="text-sm font-semibold text-brand-600">Pesan →</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3">
                        <x-empty-state title="Belum ada venue tayang" description="Venue akan muncul di sini setelah disetujui Admin." />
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
                <p class="mt-1 text-sm text-ink-500">Filter berdasarkan lokasi, olahraga, tanggal, dan jam. Ketersediaan diperiksa real-time.</p>
            </div>
            <div class="card card-body">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-50 text-lg font-bold text-amber-700">2</span>
                <h3 class="mt-4 font-bold text-ink-900">Bayar DP atau penuh</h3>
                <p class="mt-1 text-sm text-ink-500">Slot ditahan 5 menit. Pilih DP 50% atau bayar penuh melalui metode pembayaran yang aman.</p>
            </div>
            <div class="card card-body">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-sky-50 text-lg font-bold text-sky-700">3</span>
                <h3 class="mt-4 font-bold text-ink-900">Datang & main</h3>
                <p class="mt-1 text-sm text-ink-500">Booking langsung terkonfirmasi setelah pembayaran terverifikasi. Refund otomatis sesuai kebijakan.</p>
            </div>
        </div>
    </section>

    <section class="bg-ink-950 py-14">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Punya lapangan? Gabung jadi pemilik.</h2>
                <p class="mt-2 max-w-xl text-sm text-ink-300">Kelola venue, lapangan, jadwal, booking offline, dan pendapatan dalam satu dashboard.</p>
            </div>
            <a href="{{ route('register', ['role' => 'owner']) }}" class="btn-primary shrink-0">Daftar sebagai pemilik</a>
        </div>
    </section>
@endsection
