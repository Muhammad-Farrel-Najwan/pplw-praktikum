@extends('layouts.dashboard')

@section('title', 'Dashboard Owner')
@section('heading', 'Dashboard Pemilik')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-ink-900">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="mt-1 text-sm text-ink-500">Pantau venue, jadwal, dan pendapatan Anda.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('owner.bookings.create') }}" class="btn-secondary">Booking offline</a>
            <a href="{{ route('owner.venues.create') }}" class="btn-primary">Tambah venue</a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Venue" :value="number_format($stats['venues'], 0, ',', '.')" hint="Total venue Anda" tone="brand" />
        <x-stat-card label="Lapangan aktif" :value="number_format($stats['fields'], 0, ',', '.')" hint="Siap dipesan" tone="sky" />
        <x-stat-card label="Booking hari ini" :value="number_format($stats['today'], 0, ',', '.')" hint="Online + offline" tone="amber" />
        <x-stat-card label="Saldo tersedia" :value="'Rp '.number_format($stats['balance'], 0, ',', '.')" hint="Setelah komisi & payout" tone="violet" />
    </div>

    @if ($pendingVenues > 0 || $pendingSettlements > 0)
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @if ($pendingVenues > 0)
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    <strong>{{ $pendingVenues }}</strong> venue menunggu persetujuan Admin.
                    <a href="{{ route('owner.venues.index') }}" class="font-semibold underline">Lihat</a>
                </div>
            @endif
            @if ($pendingSettlements > 0)
                <div class="rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
                    <strong>{{ $pendingSettlements }}</strong> booking DP belum dilunasi.
                    <a href="{{ route('owner.bookings.index', ['status' => 'confirmed']) }}" class="font-semibold underline">Lihat</a>
                </div>
            @endif
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h3 class="font-bold text-ink-900">Jadwal hari ini</h3>
                <span class="text-xs text-ink-400">{{ now()->translatedFormat('d M Y') }}</span>
            </div>
            <div class="table-wrap rounded-none border-0 shadow-none">
                <table class="table">
                    <thead>
                        <tr><th>Jam</th><th>Lapangan</th><th>Pelanggan</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($todayBookings as $booking)
                            <tr>
                                <td class="font-semibold text-ink-900">{{ $booking->start_at->format('H:i') }}–{{ $booking->end_at->format('H:i') }}</td>
                                <td>
                                    <p class="font-medium text-ink-900">{{ $booking->field->name }}</p>
                                    <p class="text-xs text-ink-500">{{ $booking->field->venue->name }}</p>
                                </td>
                                <td>{{ $booking->customer_name }}</td>
                                <td><span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-sm text-ink-500">Tidak ada booking hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h3 class="font-bold text-ink-900">Booking mendatang</h3>
                <a href="{{ route('owner.bookings.index') }}" class="text-xs font-semibold text-brand-600">Lihat semua</a>
            </div>
            <div class="divide-y divide-ink-100">
                @forelse ($upcoming as $booking)
                    <a href="{{ route('owner.bookings.show', $booking) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-ink-50">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-ink-900">{{ $booking->field->venue->name }} · {{ $booking->field->name }}</p>
                            <p class="text-xs text-ink-500">{{ $booking->start_at->translatedFormat('d M Y H:i') }} · {{ $booking->customer_name }}</p>
                        </div>
                        <span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-ink-500">Belum ada booking mendatang.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
