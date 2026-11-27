@extends('layouts.dashboard')

@section('title', 'Pembayaran')
@section('heading', 'Monitoring Pembayaran')

@section('content')
    <form method="GET" class="card card-body mb-5 grid gap-3 sm:grid-cols-5">
        <div class="sm:col-span-2">
            <label class="form-label" for="q">Cari</label>
            <input id="q" name="q" type="text" value="{{ $filters['q'] }}" class="form-input" placeholder="Order ID atau kode booking">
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
            <label class="form-label" for="type">Tipe</label>
            <select id="type" name="type" class="form-input">
                <option value="">Semua</option>
                @foreach ($types as $typeOption)
                    <option value="{{ $typeOption->value }}" @selected($filters['type'] === $typeOption->value)>{{ $typeOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('admin.payments.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Order ID</th><th>Booking</th><th>Venue</th><th>Tipe</th><th>Nominal</th><th>Status</th><th>Dibayar</th></tr></thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td class="font-mono text-xs">{{ $payment->order_id }}</td>
                        <td><a href="{{ route('admin.bookings.show', $payment->booking) }}" class="font-mono text-xs font-semibold text-brand-600">{{ $payment->booking->code }}</a></td>
                        <td>{{ $payment->booking->field->venue->name }}</td>
                        <td>{{ $payment->type->label() }}</td>
                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $payment->status->badgeClasses() }}">{{ $payment->status->label() }}</span></td>
                        <td class="text-xs text-ink-500">{{ $payment->paid_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-sm text-ink-500">Tidak ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">{{ $payments->links() }}</div>
@endsection
