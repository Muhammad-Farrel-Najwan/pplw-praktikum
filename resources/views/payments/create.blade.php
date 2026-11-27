@extends('layouts.dashboard')

@section('title', 'Pembayaran')
@section('heading', 'Pembayaran Booking')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="card overflow-hidden">
            <div class="border-b border-ink-100 bg-ink-950 px-5 py-5 text-white">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-300">Selesaikan pembayaran</p>
                <h2 class="mt-1 text-xl font-bold">{{ $booking->field->venue->name }}</h2>
                <p class="mt-1 text-sm text-ink-300">{{ $booking->field->name }} · {{ $booking->start_at->translatedFormat('l, d F Y') }} · {{ $booking->start_at->format('H:i') }}–{{ $booking->end_at->format('H:i') }}</p>
            </div>

            <div class="card-body">
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                    Slot ditahan sampai <strong>{{ $booking->expires_at?->translatedFormat('H:i:s') }}</strong>. Setelah itu booking otomatis kedaluwarsa.
                </div>

                <form method="POST" action="{{ route('payments.store', $booking) }}" class="mt-5 space-y-5">
                    @csrf

                    <div>
                        <p class="form-label">Tipe pembayaran</p>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="cursor-pointer rounded-xl border border-ink-200 p-4 transition hover:border-brand-300">
                                <div class="flex items-start gap-3">
                                    <input type="radio" name="payment_type" value="full" @checked(old('payment_type', 'full') === 'full') class="mt-1 text-brand-600">
                                    <div>
                                        <p class="font-semibold text-ink-900">Bayar penuh 100%</p>
                                        <p class="mt-1 text-xs text-ink-500">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </label>

                            <label class="cursor-pointer rounded-xl border border-ink-200 p-4 transition hover:border-brand-300 {{ $canUseDp ? '' : 'opacity-50' }}">
                                <div class="flex items-start gap-3">
                                    <input type="radio" name="payment_type" value="dp" @checked(old('payment_type') === 'dp') @disabled(! $canUseDp) class="mt-1 text-brand-600">
                                    <div>
                                        <p class="font-semibold text-ink-900">DP 50%</p>
                                        <p class="mt-1 text-xs text-ink-500">Rp {{ number_format($booking->dpAmount(), 0, ',', '.') }} sekarang, sisa Rp {{ number_format($booking->total_price - $booking->dpAmount(), 0, ',', '.') }} sebelum 2 jam main.</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @if (! $canUseDp)
                            <p class="mt-2 text-xs font-medium text-amber-700">DP tidak tersedia karena booking dibuat ≤ 2 jam sebelum jam mulai.</p>
                        @endif
                        @error('payment_type') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <p class="form-label">Metode pembayaran</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($methods as $method)
                                <span class="badge bg-ink-100 text-ink-600">{{ str($method)->replace('_', ' ')->title() }}</span>
                            @endforeach
                        </div>
                        <p class="mt-2 text-xs text-ink-500">Metode yang tersedia adalah metode yang mendukung refund otomatis. Transfer bank/VA tidak ditawarkan.</p>
                    </div>

                    <div class="rounded-xl bg-ink-50 px-4 py-3 text-sm">
                        <div class="flex justify-between"><span class="text-ink-500">Total booking</span><span class="font-semibold text-ink-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
                    </div>

                    <label class="flex items-start gap-2 text-xs text-ink-500">
                        <input type="checkbox" name="terms" value="1" required class="mt-0.5 rounded border-ink-300 text-brand-600">
                        <span>Saya menyetujui <a href="{{ route('terms') }}" target="_blank" class="font-semibold text-brand-600 underline">syarat & ketentuan</a> serta kebijakan pembatalan/refund.</span>
                    </label>
                    @error('terms') <p class="form-error">{{ $message }}</p> @enderror

                    <button type="submit" class="btn-primary w-full">Lanjutkan pembayaran</button>
                </form>

                <div class="mt-5 rounded-xl border border-ink-200 px-4 py-3 text-xs text-ink-500">
                    @if (config('platform.payment.gateway') === 'midtrans')
                        Pembayaran diproses melalui Midtrans Snap. Booking dikonfirmasi setelah notifikasi pembayaran terverifikasi.
                    @else
                        Mode development: gateway pembayaran disimulasikan (FakeGateway). Tidak ada uang sungguhan yang diproses.
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
