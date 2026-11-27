@extends('layouts.dashboard')

@section('title', 'Simulasi Pembayaran')
@section('heading', 'Simulasi Pembayaran')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="card overflow-hidden">
            <div class="bg-gradient-to-r from-brand-600 to-brand-700 px-6 py-6 text-white">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-100">Fake Gateway · Development</p>
                <h2 class="mt-1 text-2xl font-black">Rp {{ number_format($payment->amount, 0, ',', '.') }}</h2>
                <p class="mt-1 text-sm text-brand-100">{{ $payment->type->label() }} · {{ $payment->order_id }}</p>
            </div>
            <div class="card-body">
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-ink-500">Booking</span><span class="font-semibold text-ink-900">{{ $booking->code }}</span></div>
                    <div class="flex justify-between"><span class="text-ink-500">Venue</span><span class="font-semibold text-ink-900">{{ $booking->field->venue->name }}</span></div>
                    <div class="flex justify-between"><span class="text-ink-500">Lapangan</span><span class="font-semibold text-ink-900">{{ $booking->field->name }}</span></div>
                    <div class="flex justify-between"><span class="text-ink-500">Jadwal</span><span class="font-semibold text-ink-900">{{ $booking->start_at->translatedFormat('d M Y H:i') }}</span></div>
                </div>

                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                    Ini halaman simulasi. Klik tombol di bawah untuk menandai pembayaran berhasil dan mengonfirmasi booking.
                </div>

                <form method="POST" action="{{ route('payments.fake.complete', $payment) }}" class="mt-5">
                    @csrf
                    <button type="submit" class="btn-primary w-full">Bayar sekarang (simulasi)</button>
                </form>

                <a href="{{ route('bookings.show', $booking) }}" class="btn-secondary mt-3 w-full">Kembali ke booking</a>
            </div>
        </div>
    </div>
@endsection
