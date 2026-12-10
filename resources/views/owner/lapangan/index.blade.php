@extends('layouts.dashboard')

@section('heading', 'Lapangan Saya')
@section('title', 'Lapangan Saya')

@section('content')
    <x-page-header title="Lapangan saya" description="Kelola lapangan dan harga per jam.">
        <a href="{{ route('owner.lapangan.create') }}" class="btn-primary">+ Tambah lapangan</a>
    </x-page-header>

    <form method="GET" action="{{ route('owner.lapangan.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="form-label" for="q">Cari lapangan</label>
            <input id="q" name="q" type="search" value="{{ $q }}" class="form-input w-64" placeholder="Nama lapangan atau venue">
        </div>
        <div>
            <label class="form-label" for="venue_id">Venue</label>
            <select id="venue_id" name="venue_id" class="form-input w-64">
                <option value="">Semua venue</option>
                @foreach ($venue as $item)
                    <option value="{{ $item->id }}" @selected($venueId === $item->id)>{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-secondary">Filter</button>
        @if ($q !== '' || $venueId !== null)
            <a href="{{ route('owner.lapangan.index') }}" class="py-2 text-sm font-semibold text-ink-500">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Venue</th><th>Jenis</th><th>Harga/jam</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($lapangan as $item)
                    <tr>
                        <td class="font-semibold text-ink-900">{{ $item->nama }}</td>
                        <td>{{ $item->venue->nama }}</td>
                        <td>{{ $item->jenis?->nama }}</td>
                        <td>Rp {{ number_format($item->harga_per_jam, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td class="flex items-center gap-2">
                            <a href="{{ route('owner.lapangan.edit', $item) }}" class="font-semibold text-brand-600">Edit</a>
                            <form method="POST" action="{{ route('owner.lapangan.destroy', $item) }}" data-confirm="Hapus lapangan ini?">
                                @csrf @method('DELETE')
                                <button type="submit" class="font-semibold text-rose-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-sm text-ink-500">Belum ada lapangan{{ $q !== '' ? ' yang cocok dengan "'.$q.'"' : '' }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $lapangan->links() }}</div>
@endsection
