@extends('layouts.dashboard')

@section('heading', 'Dashboard Pemilik')
@section('title', 'Dashboard Pemilik')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Venue" :value="$statistik['venue']" tone="brand" />
        <x-stat-card label="Lapangan" :value="$statistik['lapangan']" tone="sky" />
        <x-stat-card label="Transaksi" :value="$statistik['transaksi']" tone="amber" />
        <x-stat-card label="Pendapatan" :value="'Rp '.number_format($statistik['pendapatan'], 0, ',', '.')" tone="violet" />
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('owner.venue.index') }}" class="btn-secondary">Kelola venue</a>
        <a href="{{ route('owner.lapangan.index') }}" class="btn-secondary">Kelola lapangan</a>
        <a href="{{ route('owner.jadwal.index') }}" class="btn-secondary">Atur jam operasional</a>
        <a href="{{ route('owner.transaksi.create') }}" class="btn-primary">+ Booking manual</a>
    </div>

    <h2 class="mt-8 text-lg font-bold text-ink-900">Transaksi terbaru</h2>
    <div class="mt-4 table-wrap">
        <table class="table">
            <thead><tr><th>Kode</th><th>Lapangan</th><th>Customer</th><th>Jadwal</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($transaksiTerbaru as $item)
                    <tr>
                        <td class="font-semibold text-ink-900">{{ $item->kode }}</td>
                        <td>{{ $item->lapangan->nama }}<span class="block text-xs text-ink-400">{{ $item->lapangan->venue->nama }}</span></td>
                        <td>{{ $item->nama_customer }}</td>
                        <td>{{ $item->tanggal_main->translatedFormat('d M Y') }}<span class="block text-xs text-ink-400">{{ $item->jam_mulai }}</span></td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td><a href="{{ route('owner.transaksi.show', $item) }}" class="font-semibold text-brand-600">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-10 text-center text-sm text-ink-500">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
