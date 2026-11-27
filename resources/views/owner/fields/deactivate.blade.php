@extends('layouts.dashboard')

@section('title', 'Nonaktifkan Lapangan')
@section('heading', 'Nonaktifkan Lapangan')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Perhatian</p>
            <p class="mt-1">Menonaktifkan lapangan akan membatalkan seluruh booking aktif pada lapangan ini. Booking online Confirmed mendapat refund 100% tanpa batas H-1. Booking Pending Payment dan booking offline dibatalkan tanpa refund.</p>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 class="font-bold text-ink-900">{{ $venue->name }} · {{ $field->name }}</h3>
                <p class="mt-1 text-sm text-ink-500">{{ $field->sport->name }} · Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam</p>
            </div>
        </div>

        <div class="card">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h3 class="font-bold text-ink-900">Booking aktif terdampak</h3>
                <span class="badge bg-rose-100 text-rose-700">{{ $activeBookings->count() }} booking</span>
            </div>
            <div class="table-wrap rounded-none border-0 shadow-none">
                <table class="table">
                    <thead>
                        <tr><th>Kode</th><th>Jadwal</th><th>Pelanggan</th><th>Status</th><th>Dibayar</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($activeBookings as $booking)
                            <tr>
                                <td class="font-mono text-xs">{{ $booking->code }}</td>
                                <td>{{ $booking->start_at->translatedFormat('d M Y H:i') }}–{{ $booking->end_at->format('H:i') }}</td>
                                <td>{{ $booking->customer_name }}</td>
                                <td><span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span></td>
                                <td>Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-sm text-ink-500">Tidak ada booking aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <form method="POST" action="{{ route('owner.fields.deactivate.confirm', [$venue, $field]) }}" class="card card-body space-y-4">
            @csrf
            <label class="flex items-start gap-2 text-sm text-ink-600">
                <input type="checkbox" name="confirm" value="1" required class="mt-0.5 rounded border-ink-300 text-rose-600">
                <span>Saya memahami bahwa booking aktif akan dibatalkan dan refund 100% diproses untuk booking online Confirmed.</span>
            </label>
            @error('confirm') <p class="form-error">{{ $message }}</p> @enderror

            <div class="flex justify-end gap-2">
                <a href="{{ route('owner.venues.show', $venue) }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-danger">Nonaktifkan lapangan</button>
            </div>
        </form>
    </div>
@endsection
