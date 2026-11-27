@extends('layouts.dashboard')

@section('heading', 'Rating')
@section('title', 'Rating Venue Saya')

@section('content')
    <x-page-header title="Rating" description="Ulasan dari transaksi yang sudah selesai." />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Venue / Lapangan</th><th>Pengguna</th><th>Nilai</th><th>Komentar</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse ($rating as $item)
                    <tr>
                        <td>{{ $item->lapangan->venue->nama }}<span class="block text-xs text-ink-400">{{ $item->lapangan->nama }}</span></td>
                        <td>{{ $item->pengguna?->nama ?? '-' }}</td>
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
