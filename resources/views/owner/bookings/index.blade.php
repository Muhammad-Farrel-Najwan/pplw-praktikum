@extends('layouts.dashboard')

@section('title', 'Booking Venue')
@section('heading', 'Booking Venue')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-ink-500">Pantau booking online dan offline pada venue Anda.</p>
        <a href="{{ route('owner.bookings.create') }}" class="btn-primary">Buat booking offline</a>
    </div>

    <form method="GET" class="card card-body mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-input">
                <option value="">Semua</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected($filters['status'] === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="source">Sumber</label>
            <select id="source" name="source" class="form-input">
                <option value="">Semua</option>
                @foreach ($sources as $sourceOption)
                    <option value="{{ $sourceOption->value }}" @selected($filters['source'] === $sourceOption->value)>{{ $sourceOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="venue_id">Venue</label>
            <select id="venue_id" name="venue_id" class="form-input">
                <option value="">Semua</option>
                @foreach ($venues as $venueOption)
                    <option value="{{ $venueOption->id }}" @selected($filters['venue_id'] === $venueOption->id)>{{ $venueOption->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="date">Tanggal</label>
            <input id="date" name="date" type="date" value="{{ $filters['date'] }}" class="form-input">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('owner.bookings.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Kode</th><th>Jadwal</th><th>Venue / Lapangan</th><th>Pelanggan</th><th>Sumber</th><th>Status</th><th>Dibayar</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="font-mono text-xs">{{ $booking->code }}</td>
                        <td>{{ $booking->start_at->translatedFormat('d M Y H:i') }}–{{ $booking->end_at->format('H:i') }}</td>
                        <td>
                            <p class="font-medium text-ink-900">{{ $booking->field->venue->name }}</p>
                            <p class="text-xs text-ink-500">{{ $booking->field->name }}</p>
                        </td>
                        <td>
                            <p>{{ $booking->customer_name }}</p>
                            <p class="text-xs text-ink-500">{{ $booking->customer_phone ?? '-' }}</p>
                        </td>
                        <td><span class="badge bg-ink-100 text-ink-600">{{ $booking->source->label() }}</span></td>
                        <td><span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span></td>
                        <td>Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</td>
                        <td><a href="{{ route('owner.bookings.show', $booking) }}" class="text-xs font-semibold text-brand-600">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-10 text-center text-sm text-ink-500">Belum ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">{{ $bookings->links() }}</div>
@endsection
