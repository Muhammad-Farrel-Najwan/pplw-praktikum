@extends('layouts.dashboard')

@section('title', 'Booking Saya')
@section('heading', 'Booking Saya')

@section('content')
    <div class="mb-5 flex flex-wrap items-center gap-2">
        <a href="{{ route('bookings.index') }}" class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $status === '' ? 'bg-ink-900 text-white' : 'bg-white text-ink-600 ring-1 ring-ink-200 hover:bg-ink-100' }}">Semua</a>
        @foreach ($statuses as $bookingStatus)
            <a href="{{ route('bookings.index', ['status' => $bookingStatus->value]) }}" class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $status === $bookingStatus->value ? 'bg-ink-900 text-white' : 'bg-white text-ink-600 ring-1 ring-ink-200 hover:bg-ink-100' }}">{{ $bookingStatus->label() }}</a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse ($bookings as $booking)
            <a href="{{ route('bookings.show', $booking) }}" class="card block transition hover:border-brand-300 hover:shadow-md">
                <div class="card-body">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-brand-50 text-center">
                                <span class="text-[10px] font-semibold uppercase text-brand-600">{{ $booking->start_at->translatedFormat('M') }}</span>
                                <span class="text-lg font-black leading-none text-brand-700">{{ $booking->start_at->format('d') }}</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-bold text-ink-900">{{ $booking->field->venue->name }}</p>
                                    <span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                                </div>
                                <p class="mt-0.5 text-sm text-ink-500">{{ $booking->field->name }} · {{ $booking->field->sport->name }}</p>
                                <p class="mt-1 text-xs text-ink-400">{{ $booking->start_at->translatedFormat('l, d F Y') }} · {{ $booking->start_at->format('H:i') }}–{{ $booking->end_at->format('H:i') }} · {{ $booking->duration_hours }} jam</p>
                                <p class="mt-1 text-xs font-medium text-ink-500">Kode: {{ $booking->code }}</p>
                            </div>
                        </div>
                        <div class="shrink-0 text-left sm:text-right">
                            <p class="text-lg font-black text-ink-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            <p class="text-xs text-ink-400">
                                @if ($booking->isOffline())
                                    Offline
                                @else
                                    {{ $booking->payment_type?->label() ?? '-' }} · Dibayar Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <x-empty-state title="Belum ada booking" description="Cari lapangan favoritmu dan mulai booking sekarang.">
                <a href="{{ route('venues.index') }}" class="btn-primary">Cari lapangan</a>
            </x-empty-state>
        @endforelse
    </div>

    <div class="mt-8">{{ $bookings->links() }}</div>
@endsection
