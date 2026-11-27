@extends('layouts.dashboard')

@section('title', 'Venue')
@section('heading', 'Venue & Persetujuan')

@section('content')
    <form method="GET" class="card card-body mb-5 grid gap-3 sm:grid-cols-4">
        <div class="sm:col-span-2">
            <label class="form-label" for="q">Cari</label>
            <input id="q" name="q" type="text" value="{{ $search }}" class="form-input" placeholder="Nama venue atau owner">
        </div>
        <div>
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-input">
                <option value="">Semua</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected($status === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('admin.venues.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Venue</th><th>Owner</th><th>Kota</th><th>Status</th><th>Lapangan</th><th>Booking</th><th></th></tr></thead>
            <tbody>
                @forelse ($venues as $venue)
                    <tr>
                        <td>
                            <p class="font-semibold text-ink-900">{{ $venue->name }}</p>
                            <p class="text-xs text-ink-500">{{ $venue->slug }}</p>
                        </td>
                        <td>{{ $venue->owner->name }}</td>
                        <td>{{ $venue->city->name }}</td>
                        <td><span class="badge {{ $venue->status->badgeClasses() }}">{{ $venue->status->label() }}</span></td>
                        <td>{{ $venue->fields_count }}</td>
                        <td>{{ $venue->bookings_count }}</td>
                        <td><a href="{{ route('admin.venues.show', $venue) }}" class="text-xs font-semibold text-brand-600">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-sm text-ink-500">Tidak ada venue.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">{{ $venues->links() }}</div>
@endsection
