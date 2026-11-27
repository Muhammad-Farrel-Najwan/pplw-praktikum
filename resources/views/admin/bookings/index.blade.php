@extends('layouts.dashboard')

@section('title', 'Booking')
@section('heading', 'Monitoring Booking')

@section('content')
    <form method="GET" class="card card-body mb-5 grid gap-3 sm:grid-cols-5">
        <div class="sm:col-span-2">
            <label class="form-label" for="q">Cari</label>
            <input id="q" name="q" type="text" value="{{ $filters['q'] }}" class="form-input" placeholder="Kode booking atau nama pelanggan">
        </div>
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
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('admin.bookings.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Kode</th><th>Venue</th><th>Pelanggan</th><th>Jadwal</th><th>Sumber</th><th>Status</th><th>Total</th><th></th></tr></thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="font-mono text-xs">{{ $booking->code }}</td>
                        <td>{{ $booking->field->venue->name }}</td>
                        <td>{{ $booking->customer_name }}</td>
                        <td class="text-xs">{{ $booking->start_at->translatedFormat('d M Y H:i') }}</td>
                        <td><span class="badge bg-ink-100 text-ink-600">{{ $booking->source->label() }}</span></td>
                        <td><span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span></td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td><a href="{{ route('admin.bookings.show', $booking) }}" class="text-xs font-semibold text-brand-600">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-10 text-center text-sm text-ink-500">Tidak ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">{{ $bookings->links() }}</div>
@endsection
