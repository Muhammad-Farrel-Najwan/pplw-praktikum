@extends('layouts.dashboard')

@section('heading', 'Rating')
@section('title', 'Rating Venue Saya')

@section('content')
    <x-page-header title="Rating" description="Ulasan dari transaksi yang sudah selesai." />

    <form method="GET" action="{{ route('owner.rating.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="form-label" for="venue_id">Venue</label>
            <select id="venue_id" name="venue_id" class="form-input w-64">
                <option value="">Semua venue</option>
                @foreach ($venues as $item)
                    <option value="{{ $item->id }}" @selected($filters['venue_id'] === $item->id)>{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-secondary">Filter</button>
        @if ($filters['venue_id'])
            <a href="{{ route('owner.rating.index') }}" class="btn-ghost">Reset</a>
        @endif
    </form>

    <div class="card card-body mb-5">
        <p class="text-xs text-ink-400">Rata-rata rating</p>
        <div class="mt-1 flex flex-wrap items-end gap-2">
            @if ($ratingRata !== null)
                <p class="text-2xl font-bold text-amber-600">★ {{ $ratingRata }}</p>
                <p class="pb-0.5 text-sm text-ink-500">{{ $jumlahRating }} rating</p>
            @else
                <p class="text-sm font-semibold text-ink-500">Belum ada rating.</p>
            @endif
        </div>
        <p class="mt-1 text-sm font-semibold text-ink-800">{{ $venueTerpilih?->nama ?? 'Semua venue' }}</p>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Venue / Lapangan</th><th>User</th><th>Nilai</th><th>Komentar</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse ($rating as $item)
                    <tr>
                        <td>{{ $item->lapangan->venue->nama }}<span class="block text-xs text-ink-400">{{ $item->lapangan->nama }}</span></td>
                        <td>{{ $item->users?->nama ?? '-' }}</td>
                        <td class="font-semibold text-amber-600">★ {{ $item->nilai }}</td>
                        <td class="max-w-md whitespace-normal">{{ $item->komentar ?: '-' }}</td>
                        <td>{{ $item->created_at->translatedFormat('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-sm text-ink-500">Belum ada rating.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $rating->links() }}</div>
@endsection
