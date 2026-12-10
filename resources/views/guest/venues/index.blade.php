@extends('layouts.public')

@section('title', 'Cari Lapangan — LocArena')

@section('content')
    <div class="border-b border-ink-200 bg-white">
        <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold tracking-tight text-ink-900 sm:text-3xl">Cari lapangan olahraga</h1>
            <p class="mt-1 text-sm text-ink-500">Temukan venue aktif dengan lapangan yang siap dipesan.</p>

            <form method="GET" action="{{ route('venue.index') }}" class="mt-6 grid gap-3 md:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label class="form-label" for="provinsi_id">Provinsi</label>
                    <select id="provinsi_id" name="provinsi_id" class="form-input" data-province-select>
                        <option value="">Semua</option>
                        @foreach ($provinsi as $item)
                            <option value="{{ $item->id }}" @selected($filters['provinsi_id'] === $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="kota_id">Kota</label>
                    <select id="kota_id" name="kota_id" class="form-input" data-city-select>
                        <option value="">Semua</option>
                        @foreach ($kota as $item)
                            <option value="{{ $item->id }}" data-province-id="{{ $item->provinsi_id }}" @selected($filters['kota_id'] === $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="kecamatan_id">Kecamatan</label>
                    <select id="kecamatan_id" name="kecamatan_id" class="form-input"
                            data-district-select @disabled($kecamatan->isEmpty())>
                        <option value="">{{ $kecamatan->isEmpty() ? 'Pilih kota dulu' : 'Semua' }}</option>
                        @foreach ($kecamatan as $item)
                            <option value="{{ $item->id }}" @selected($filters['kecamatan_id'] === $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="jenis_lapangan_id">Jenis lapangan</label>
                    <select id="jenis_lapangan_id" name="jenis_lapangan_id" class="form-input">
                        <option value="">Semua</option>
                        @foreach ($jenis as $item)
                            <option value="{{ $item->id }}" @selected($filters['jenis_lapangan_id'] === $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="harga_max">Harga maks/jam</label>
                    <select id="harga_max" name="harga_max" class="form-input">
                        <option value="">Semua</option>
                        @foreach ([50000, 100000, 150000, 200000, 300000] as $harga)
                            <option value="{{ $harga }}" @selected($filters['harga_max'] === $harga)>{{ 'Rp '.number_format($harga, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2 md:col-span-2 lg:col-span-5">
                    <button type="submit" class="btn-primary flex-1">Terapkan filter</button>
                    <a href="{{ route('venue.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <p class="text-sm text-ink-500">Menampilkan <strong class="text-ink-900">{{ $venues->total() }}</strong> venue</p>
        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($venues as $venue)
                <x-venue-card :venue="$venue" />
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-empty-state title="Tidak ada venue yang cocok" description="Coba ubah filter lokasi, jenis, atau harga.">
                        <a href="{{ route('venue.index') }}" class="btn-secondary">Reset filter</a>
                    </x-empty-state>
                </div>
            @endforelse
        </div>
        <div class="mt-8">{{ $venues->links() }}</div>
    </div>
@endsection
