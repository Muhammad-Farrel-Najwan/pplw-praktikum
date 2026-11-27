@extends('layouts.dashboard')

@section('title', 'Detail Booking')
@section('heading', 'Detail Booking')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-xl font-bold tracking-tight text-ink-900">{{ $booking->code }}</h2>
                <span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                <span class="badge bg-ink-100 text-ink-600">{{ $booking->source->label() }}</span>
            </div>
            <p class="mt-1 text-sm text-ink-500">{{ $booking->field->venue->name }} · {{ $booking->field->name }} · Owner {{ $booking->field->venue->owner->name }}</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn-secondary">Kembali</a>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card card-body">
                <h3 class="font-bold text-ink-900">Informasi</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div><p class="text-xs uppercase text-ink-400">Jadwal</p><p class="mt-1 font-semibold text-ink-900">{{ $booking->start_at->translatedFormat('l, d F Y') }}</p><p class="text-sm text-ink-500">{{ $booking->start_at->format('H:i') }}–{{ $booking->end_at->format('H:i') }}</p></div>
                    <div><p class="text-xs uppercase text-ink-400">Pelanggan</p><p class="mt-1 font-semibold text-ink-900">{{ $booking->customer_name }}</p><p class="text-sm text-ink-500">{{ $booking->customer_phone ?? '-' }}</p></div>
                    <div><p class="text-xs uppercase text-ink-400">Akun</p><p class="mt-1 font-semibold text-ink-900">{{ $booking->user?->name ?? 'Offline / tanpa akun' }}</p><p class="text-sm text-ink-500">{{ $booking->user?->email ?? '-' }}</p></div>
                    <div><p class="text-xs uppercase text-ink-400">Pembayaran</p><p class="mt-1 font-semibold text-ink-900">{{ $booking->payment_type?->label() ?? 'Tanpa pembayaran' }}</p><p class="text-sm text-ink-500">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }} / Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p></div>
                </div>
            </div>

            <div class="card">
                <div class="border-b border-ink-100 px-5 py-4"><h3 class="font-bold text-ink-900">Pembayaran</h3></div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead><tr><th>Order ID</th><th>Tipe</th><th>Nominal</th><th>Status</th><th>Waktu</th></tr></thead>
                        <tbody>
                            @forelse ($booking->payments as $payment)
                                <tr>
                                    <td class="font-mono text-xs">{{ $payment->order_id }}</td>
                                    <td>{{ $payment->type->label() }}</td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td><span class="badge {{ $payment->status->badgeClasses() }}">{{ $payment->status->label() }}</span></td>
                                    <td class="text-xs text-ink-500">{{ $payment->paid_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-6 text-center text-sm text-ink-500">Tidak ada pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="border-b border-ink-100 px-5 py-4"><h3 class="font-bold text-ink-900">Refund</h3></div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead><tr><th>Refund Key</th><th>Nominal</th><th>Pemicu</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($booking->refunds as $refund)
                                <tr>
                                    <td class="font-mono text-xs">{{ $refund->refund_key }}</td>
                                    <td>Rp {{ number_format($refund->amount, 0, ',', '.') }}</td>
                                    <td>{{ $refund->trigger->label() }}</td>
                                    <td><span class="badge {{ $refund->status->badgeClasses() }}">{{ $refund->status->label() }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-sm text-ink-500">Tidak ada refund.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            @if (in_array($booking->status, [\App\Enums\BookingStatus::PendingPayment, \App\Enums\BookingStatus::Confirmed], true))
                <div class="card card-body">
                    <h3 class="font-bold text-ink-900">Batalkan booking</h3>
                    <p class="mt-1 text-xs text-ink-500">Pembatalan oleh Admin memberi refund 100% untuk booking online.</p>
                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" class="mt-3 space-y-3" data-confirm="Batalkan booking ini?">
                        @csrf
                        <textarea name="reason" rows="3" required class="form-input" placeholder="Alasan pembatalan..."></textarea>
                        @error('reason') <p class="form-error">{{ $message }}</p> @enderror
                        <button type="submit" class="btn-danger w-full">Batalkan booking</button>
                    </form>
                </div>
            @endif

            @if ($booking->cancellation_reason)
                <div class="card card-body">
                    <h3 class="font-bold text-ink-900">Pembatalan</h3>
                    <p class="mt-2 text-sm text-ink-600">{{ $booking->cancellation_reason }}</p>
                    <p class="mt-1 text-xs text-ink-400">{{ $booking->cancelled_by?->label() }} · {{ $booking->cancelled_at?->translatedFormat('d M Y H:i') }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection
