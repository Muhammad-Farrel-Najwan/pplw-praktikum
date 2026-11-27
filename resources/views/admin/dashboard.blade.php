@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total venue" :value="number_format($stats['venues'], 0, ',', '.')" :hint="$stats['pending_venues'].' menunggu persetujuan'" tone="brand" />
        <x-stat-card label="Pengguna & Owner" :value="number_format($stats['users'], 0, ',', '.')" hint="Akun non-admin" tone="sky" />
        <x-stat-card label="Booking hari ini" :value="number_format($stats['bookings_today'], 0, ',', '.')" hint="Online + offline" tone="amber" />
        <x-stat-card label="Refund gagal" :value="number_format($stats['failed_refunds'], 0, ',', '.')" hint="Perlu penanganan manual" tone="rose" />
    </div>

    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Pendapatan kotor (Completed)" :value="'Rp '.number_format($stats['revenue'], 0, ',', '.')" hint="Booking online selesai" tone="brand" />
        <x-stat-card label="Komisi platform" :value="'Rp '.number_format($stats['commission'], 0, ',', '.')" :hint="'Komisi '.config('platform.commission_percent').'%'" tone="violet" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h3 class="font-bold text-ink-900">Menunggu persetujuan venue</h3>
                <a href="{{ route('admin.venues.index', ['status' => 'pending_approval']) }}" class="text-xs font-semibold text-brand-600">Lihat semua</a>
            </div>
            <div class="divide-y divide-ink-100">
                @forelse ($pendingVenues as $venue)
                    <a href="{{ route('admin.venues.show', $venue) }}" class="flex items-center justify-between gap-3 px-5 py-4 hover:bg-ink-50">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-ink-900">{{ $venue->name }}</p>
                            <p class="truncate text-xs text-ink-500">{{ $venue->owner->name }} · {{ $venue->city->name }}</p>
                        </div>
                        <span class="badge bg-amber-100 text-amber-700">Review</span>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-ink-500">Tidak ada venue yang menunggu persetujuan.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h3 class="font-bold text-ink-900">Refund gagal</h3>
                <a href="{{ route('admin.refunds.index', ['status' => 'failed']) }}" class="text-xs font-semibold text-brand-600">Lihat semua</a>
            </div>
            <div class="divide-y divide-ink-100">
                @forelse ($failedRefunds as $refund)
                    <div class="flex items-center justify-between gap-3 px-5 py-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink-900">{{ $refund->booking->code }}</p>
                            <p class="truncate text-xs text-ink-500">{{ $refund->booking->field->venue->name }} · Rp {{ number_format($refund->amount, 0, ',', '.') }}</p>
                        </div>
                        <span class="badge bg-rose-100 text-rose-700">Gagal</span>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-ink-500">Tidak ada refund gagal.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-6 card">
        <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
            <h3 class="font-bold text-ink-900">Booking terbaru</h3>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-brand-600">Lihat semua</a>
        </div>
        <div class="table-wrap rounded-none border-0 shadow-none">
            <table class="table">
                <thead><tr><th>Kode</th><th>Venue</th><th>Pelanggan</th><th>Jadwal</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td><a href="{{ route('admin.bookings.show', $booking) }}" class="font-mono text-xs font-semibold text-brand-600">{{ $booking->code }}</a></td>
                            <td>{{ $booking->field->venue->name }}</td>
                            <td>{{ $booking->customer_name }}</td>
                            <td class="text-xs">{{ $booking->start_at->translatedFormat('d M Y H:i') }}</td>
                            <td><span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span></td>
                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-sm text-ink-500">Belum ada booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
