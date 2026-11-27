@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('heading', 'Dashboard Pengguna')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-ink-900">Halo, {{ auth()->user()->name }} 👋</h2>
            <p class="mt-1 text-sm text-ink-500">Berikut ringkasan booking dan aktivitasmu.</p>
        </div>
        <a href="{{ route('venues.index') }}" class="btn-primary">Cari lapangan</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Booking aktif" :value="number_format($stats['upcoming'], 0, ',', '.')" hint="Menunggu bayar / terkonfirmasi" tone="amber" />
        <x-stat-card label="Booking selesai" :value="number_format($stats['completed'], 0, ',', '.')" hint="Sudah pernah main" tone="brand" />
        <x-stat-card label="Total dibayar" :value="'Rp '.number_format($stats['spent'], 0, ',', '.')" hint="Akumulasi pembayaran" tone="sky" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h3 class="font-bold text-ink-900">Booking mendatang</h3>
                <a href="{{ route('bookings.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
            </div>
            <div class="divide-y divide-ink-100">
                @forelse ($upcoming as $booking)
                    <a href="{{ route('bookings.show', $booking) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-ink-50">
                        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand-50 text-center">
                            <span class="text-[10px] font-semibold uppercase text-brand-600">{{ $booking->start_at->translatedFormat('M') }}</span>
                            <span class="text-base font-black leading-none text-brand-700">{{ $booking->start_at->format('d') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-ink-900">{{ $booking->field->venue->name }}</p>
                            <p class="truncate text-xs text-ink-500">{{ $booking->field->name }} · {{ $booking->start_at->format('H:i') }}–{{ $booking->end_at->format('H:i') }}</p>
                        </div>
                        <span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-ink-500">Belum ada booking mendatang.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h3 class="font-bold text-ink-900">Riwayat terakhir</h3>
                <a href="{{ route('bookings.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
            </div>
            <div class="divide-y divide-ink-100">
                @forelse ($history as $booking)
                    <a href="{{ route('bookings.show', $booking) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-ink-50">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-ink-900">{{ $booking->field->venue->name }}</p>
                            <p class="truncate text-xs text-ink-500">{{ $booking->start_at->translatedFormat('d M Y H:i') }} · {{ $booking->field->name }}</p>
                        </div>
                        <span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-ink-500">Belum ada riwayat booking.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
