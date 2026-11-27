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
            <p class="mt-1 text-sm text-ink-500">Dibuat {{ $booking->created_at->translatedFormat('d M Y H:i') }}</p>
        </div>
        <a href="{{ route('bookings.index') }}" class="btn-secondary">Kembali</a>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="card-body">
                    <h3 class="font-bold text-ink-900">Informasi lapangan</h3>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-ink-400">Venue</p>
                            <p class="mt-1 font-semibold text-ink-900">{{ $booking->field->venue->name }}</p>
                            <p class="text-sm text-ink-500">{{ $booking->field->venue->address }}</p>
                            <p class="text-sm text-ink-500">{{ $booking->field->venue->city->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-ink-400">Lapangan</p>
                            <p class="mt-1 font-semibold text-ink-900">{{ $booking->field->name }}</p>
                            <p class="text-sm text-ink-500">{{ $booking->field->sport->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-ink-400">Tanggal</p>
                            <p class="mt-1 font-semibold text-ink-900">{{ $booking->start_at->translatedFormat('l, d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-ink-400">Waktu</p>
                            <p class="mt-1 font-semibold text-ink-900">{{ $booking->start_at->format('H:i') }}–{{ $booking->end_at->format('H:i') }} ({{ $booking->duration_hours }} jam)</p>
                        </div>
                    </div>

                    @if ($booking->isOffline())
                        <div class="mt-4 rounded-xl bg-ink-50 px-4 py-3 text-sm text-ink-600">
                            Booking offline dibuat oleh pemilik venue. Nama pelanggan: <strong>{{ $booking->customer_name }}</strong>.
                            @if ($booking->notes) Catatan: {{ $booking->notes }} @endif
                        </div>
                    @endif

                    @if ($booking->cancellation_reason)
                        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            <p class="font-semibold">Booking dibatalkan</p>
                            <p class="mt-1">{{ $booking->cancellation_reason }}</p>
                            <p class="mt-1 text-xs">Oleh: {{ $booking->cancelled_by?->label() ?? '-' }} · {{ $booking->cancelled_at?->translatedFormat('d M Y H:i') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                    <h3 class="font-bold text-ink-900">Riwayat pembayaran</h3>
                </div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Tipe</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($booking->payments as $payment)
                                <tr>
                                    <td class="font-mono text-xs text-ink-600">{{ $payment->order_id }}</td>
                                    <td>{{ $payment->type->label() }}</td>
                                    <td class="font-semibold text-ink-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td><span class="badge {{ $payment->status->badgeClasses() }}">{{ $payment->status->label() }}</span></td>
                                    <td class="text-xs text-ink-500">{{ $payment->paid_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-6 text-center text-sm text-ink-500">Belum ada pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                    <h3 class="font-bold text-ink-900">Riwayat refund</h3>
                </div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Refund Key</th>
                                <th>Nominal</th>
                                <th>Pemicu</th>
                                <th>Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($booking->refunds as $refund)
                                <tr>
                                    <td class="font-mono text-xs text-ink-600">{{ $refund->refund_key }}</td>
                                    <td class="font-semibold text-ink-900">Rp {{ number_format($refund->amount, 0, ',', '.') }}</td>
                                    <td>{{ $refund->trigger->label() }}</td>
                                    <td><span class="badge {{ $refund->status->badgeClasses() }}">{{ $refund->status->label() }}</span></td>
                                    <td class="text-xs text-ink-500">{{ $refund->processed_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-6 text-center text-sm text-ink-500">Belum ada refund.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($booking->review)
                <div class="card card-body">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="font-bold text-ink-900">Review Anda</h3>
                        <span class="text-sm font-semibold text-amber-600">{{ str_repeat('★', $booking->review->rating) }}{{ str_repeat('☆', 5 - $booking->review->rating) }}</span>
                    </div>
                    <p class="mt-2 text-sm text-ink-600">{{ $booking->review->comment ?? 'Tanpa komentar.' }}</p>
                    @if ($booking->review->owner_reply)
                        <div class="mt-3 rounded-xl bg-ink-50 px-4 py-3">
                            <p class="text-xs font-semibold text-ink-700">Balasan pemilik</p>
                            <p class="mt-1 text-sm text-ink-600">{{ $booking->review->owner_reply }}</p>
                        </div>
                    @endif
                </div>
            @endif

            @if ($canReview)
                <div class="card card-body">
                    <h3 class="font-bold text-ink-900">Beri review</h3>
                    <p class="mt-1 text-sm text-ink-500">Bagikan pengalamanmu setelah menyelesaikan booking ini.</p>
                    <form method="POST" action="{{ route('bookings.review', $booking) }}" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label for="rating" class="form-label">Rating</label>
                            <select id="rating" name="rating" required class="form-input">
                                <option value="">Pilih rating</option>
                                @for ($rating = 5; $rating >= 1; $rating--)
                                    <option value="{{ $rating }}" @selected((int) old('rating') === $rating)>{{ $rating }} bintang</option>
                                @endfor
                            </select>
                            @error('rating') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="comment" class="form-label">Komentar (opsional)</label>
                            <textarea id="comment" name="comment" rows="3" class="form-input" placeholder="Ceritakan pengalamanmu...">{{ old('comment') }}</textarea>
                            @error('comment') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn-primary">Kirim review</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-body">
                    <h3 class="font-bold text-ink-900">Ringkasan pembayaran</h3>
                    <div class="mt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between"><span class="text-ink-500">Harga per jam</span><span class="font-medium text-ink-900">Rp {{ number_format($booking->price_per_hour, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span class="text-ink-500">Durasi</span><span class="font-medium text-ink-900">{{ $booking->duration_hours }} jam</span></div>
                        <div class="flex justify-between border-t border-ink-100 pt-2.5"><span class="font-semibold text-ink-900">Total</span><span class="text-lg font-black text-ink-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span class="text-ink-500">Sudah dibayar</span><span class="font-medium text-emerald-700">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span class="text-ink-500">Sisa</span><span class="font-medium text-rose-700">Rp {{ number_format($booking->settlementAmount(), 0, ',', '.') }}</span></div>
                    </div>

                    @if ($booking->isPendingPayment())
                        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                            Selesaikan pembayaran sebelum <strong>{{ $booking->expires_at?->translatedFormat('H:i') }}</strong> agar slot tidak dilepas.
                        </div>
                    @endif

                    @if ($booking->isConfirmed() && $booking->payment_type === \App\Enums\PaymentType::Dp && ! $booking->isFullyPaid())
                        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                            Sisa DP wajib dilunasi sebelum <strong>{{ $booking->settlementDeadline()->translatedFormat('d M Y H:i') }}</strong>.
                        </div>
                    @endif

                    <div class="mt-5 space-y-2">
                        @if ($canPay)
                            <a href="{{ route('payments.create', $booking) }}" class="btn-primary w-full">Bayar sekarang</a>
                        @endif
                        @if ($canSettle)
                            <form method="POST" action="{{ route('payments.settle', $booking) }}">
                                @csrf
                                <button type="submit" class="btn-primary w-full">Lunasi sisa pembayaran</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            @if ($canCancel)
                <div class="card">
                    <div class="card-body">
                        <h3 class="font-bold text-ink-900">Batalkan booking</h3>
                        <p class="mt-1 text-xs text-ink-500">Refund 100% dalam 30 menit setelah pembayaran, setelah itu dipotong 10%.</p>
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-3 space-y-3" data-confirm="Yakin ingin membatalkan booking ini?">
                            @csrf
                            <textarea name="reason" rows="2" required class="form-input" placeholder="Alasan pembatalan...">{{ old('reason') }}</textarea>
                            @error('reason') <p class="form-error">{{ $message }}</p> @enderror
                            <button type="submit" class="btn-danger w-full">Batalkan booking</button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="rounded-2xl border border-ink-200 bg-white p-4 text-xs text-ink-500">
                <p class="font-semibold text-ink-700">Butuh bantuan?</p>
                <p class="mt-1">Hubungi halo@bookarena.test dengan menyertakan kode booking {{ $booking->code }}.</p>
            </div>
        </div>
    </div>
@endsection
