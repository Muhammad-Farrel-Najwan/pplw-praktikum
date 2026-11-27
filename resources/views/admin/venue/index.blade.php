@extends('layouts.dashboard')

@section('heading', 'Venue')
@section('title', 'Kelola Venue')

@section('content')
    <x-page-header title="Venue" description="Aktifkan atau nonaktifkan tayang venue." />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Venue</th><th>Pemilik</th><th>Lokasi</th><th>Lapangan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($venue as $item)
                    <tr>
                        <td class="font-semibold text-ink-900">{{ $item->nama }}<span class="block text-xs text-ink-400">{{ $item->alamat }}</span></td>
                        <td>{{ $item->pemilik?->nama ?? '-' }}</td>
                        <td>{{ $item->kecamatan?->nama }}, {{ $item->kecamatan?->kota?->nama }}</td>
                        <td>{{ $item->lapangan->count() }}</td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.venue.show', $item) }}" class="text-xs font-semibold text-brand-600">Lihat lapangan</a>
                                <form method="POST" action="{{ route('admin.venue.toggle', $item) }}">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-ink-600">{{ $item->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-sm text-ink-500">Belum ada venue.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $venue->links() }}</div>
@endsection
