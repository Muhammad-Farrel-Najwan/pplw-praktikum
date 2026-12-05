@extends('layouts.public')

@section('title', 'Rating '.$venue->nama.' — LocArena')

@section('content')
    <div class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('venue.show', $venue) }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">← Kembali ke detail venue</a>

        <div class="card mt-4 card-body">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-ink-900">Rating &amp; ulasan</h1>
                    <p class="mt-1 text-base font-semibold text-ink-800">{{ $venue->nama }}</p>
                    <p class="text-sm text-ink-500">{{ $venue->alamat }}</p>
                    <p class="text-sm text-ink-500">
                        {{ $venue->kecamatan?->nama }}, {{ $venue->kecamatan?->kota?->nama }}, {{ $venue->kecamatan?->kota?->provinsi?->nama }}
                    </p>
                    @if ($lapanganTerpilih)
                        <p class="mt-2 text-xs text-ink-400">Lapangan: <span class="font-semibold text-ink-700">{{ $lapanganTerpilih->nama }}</span></p>
                    @endif
                </div>
                <div class="text-right">
                    @if ($ratingRata !== null)
                        <p class="text-3xl font-bold text-amber-600">★ {{ $ratingRata }}</p>
                        <p class="text-xs text-ink-500">{{ $jumlahRating }} rating</p>
                    @else
                        <p class="text-sm font-semibold text-ink-500">Belum ada rating</p>
                    @endif
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('venue.rating', $venue) }}" class="my-5 flex flex-wrap items-end gap-3">
            <div class="min-w-0 flex-1">
                <label class="form-label" for="lapangan_id">Filter lapangan</label>
                <select id="lapangan_id" name="lapangan_id" class="form-input">
                    <option value="">Semua lapangan</option>
                    @foreach ($venue->lapangan as $item)
                        <option value="{{ $item->id }}" @selected($filters['lapangan_id'] === $item->id)>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-secondary">Filter</button>
            @if ($filters['lapangan_id'])
                <a href="{{ route('venue.rating', $venue) }}" class="btn-ghost">Reset</a>
            @endif
        </form>

        <div class="card mt-5 card-body">
            @forelse ($rating as $item)
                <div class="{{ $loop->first ? '' : 'mt-4 border-t border-ink-100 pt-4' }}">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-base font-bold text-ink-900">{{ $item->users?->nama ?? 'User' }}</p>
                            <p class="text-sm text-ink-500">{{ $item->lapangan?->nama ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-amber-600">★ {{ $item->nilai }}/5</p>
                            <p class="mt-0.5 text-xs text-ink-400">{{ $item->created_at?->translatedFormat('d M Y') }}</p>
                        </div>
                    </div>
                    @if ($item->komentar)
                        <p class="mt-2 text-sm text-ink-600">{{ $item->komentar }}</p>
                    @else
                        <p class="mt-2 text-sm italic text-ink-400">Tanpa komentar.</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-ink-500">
                    {{ $lapanganTerpilih ? 'Belum ada rating untuk lapangan ini.' : 'Belum ada rating untuk venue ini.' }}
                </p>
            @endforelse
        </div>
    </div>
@endsection
