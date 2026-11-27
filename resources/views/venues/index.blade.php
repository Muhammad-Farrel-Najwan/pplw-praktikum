@extends('layouts.app')

@section('title', 'Cari Lapangan — BookArena')

@section('content')
    <div class="border-b border-ink-200 bg-white">
        <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold tracking-tight text-ink-900 sm:text-3xl">Cari lapangan olahraga</h1>
            <p class="mt-1 text-sm text-ink-500">Temukan venue tayang dengan slot yang tersedia sesuai jadwalmu.</p>

            <form method="GET" action="{{ route('venues.index') }}" class="mt-6 grid gap-3 md:grid-cols-2 lg:grid-cols-6">
                <div class="lg:col-span-2">
                    <label class="form-label" for="q">Kata kunci</label>
                    <input id="q" name="q" type="text" value="{{ $filters['q'] }}" class="form-input" placeholder="Nama venue, alamat, atau kota">
                </div>
                <div>
                    <label class="form-label" for="province_id">Provinsi</label>
                    <select id="province_id" name="province_id" class="form-input" data-province-select>
                        <option value="">Semua</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province->id }}" @selected($filters['province_id'] === $province->id)>{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="city_id">Kota</label>
                    <select id="city_id" name="city_id" class="form-input" data-city-select>
                        <option value="">Semua</option>
                        @foreach ($provinces as $province)
                            @foreach ($province->cities as $city)
                                <option value="{{ $city->id }}" data-province-id="{{ $province->id }}" @selected($filters['city_id'] === $city->id)>{{ $city->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="sport_id">Olahraga</label>
                    <select id="sport_id" name="sport_id" class="form-input">
                        <option value="">Semua</option>
                        @foreach ($sports as $sport)
                            <option value="{{ $sport->id }}" @selected($filters['sport_id'] === $sport->id)>{{ $sport->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="max_price">Harga maks/jam</label>
                    <select id="max_price" name="max_price" class="form-input">
                        <option value="">Semua</option>
                        @foreach ([50000, 100000, 150000, 200000, 300000] as $price)
                            <option value="{{ $price }}" @selected($filters['max_price'] === $price)>{{ 'Rp '.number_format($price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="date">Tanggal</label>
                    <input id="date" name="date" type="date" value="{{ $filters['date'] }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays(30)->toDateString() }}" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="start_time">Jam mulai</label>
                    <select id="start_time" name="start_time" class="form-input">
                        <option value="">Semua</option>
                        @for ($hour = 8; $hour <= 21; $hour++)
                            <option value="{{ str_pad((string) $hour, 2, '0', STR_PAD_LEFT) }}:00" @selected($filters['start_time'] === str_pad((string) $hour, 2, '0', STR_PAD_LEFT).':00')>{{ str_pad((string) $hour, 2, '0', STR_PAD_LEFT) }}:00</option>
                        @endfor
                    </select>
                </div>
                <div class="flex items-end gap-2 lg:col-span-2">
                    <button type="submit" class="btn-primary flex-1">Terapkan filter</button>
                    <a href="{{ route('venues.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm text-ink-500">Menampilkan <strong class="text-ink-900">{{ $venues->total() }}</strong> venue</p>
            <p class="text-xs text-ink-400">Hanya venue tayang & lapangan aktif</p>
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($venues as $venue)
                <x-venue-card :venue="$venue" />
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-empty-state title="Tidak ada venue yang cocok" description="Coba ubah lokasi, olahraga, atau rentang harga.">
                        <a href="{{ route('venues.index') }}" class="btn-secondary">Reset filter</a>
                    </x-empty-state>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $venues->links() }}</div>
    </div>
@endsection
