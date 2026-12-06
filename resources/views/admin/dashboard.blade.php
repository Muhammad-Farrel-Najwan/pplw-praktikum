@extends('layouts.dashboard')

@section('heading', 'Dashboard Admin')
@section('title', 'Dashboard Admin')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Users" :value="$statistik['users']" tone="brand" />
        <x-stat-card label="Venue" :value="$statistik['venue']" tone="sky" />
        <x-stat-card label="Transaksi" :value="$statistik['transaksi']" tone="amber" />
        <x-stat-card label="Total pembayaran (selesai)" :value="'Rp '.number_format($statistik['pendapatan'], 0, ',', '.')" tone="violet" />
    </div>

    <h2 class="mt-8 text-lg font-bold text-ink-900">Transaksi terbaru</h2>
    <div class="mt-4 table-wrap">
        <table class="table">
            <thead><tr><th>Kode</th><th>Dibuat</th><th>Customer</th><th>Venue</th><th>Jadwal</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($transaksiTerbaru as $item)
                    <tr>
                        <td class="font-semibold text-ink-900">{{ $item->kode }}</td>
                        <td>{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td>{{ $item->nama_customer }}</td>
                        <td>{{ $item->lapangan->venue->nama }}</td>
                        <td>{{ $item->tanggal_main->translatedFormat('d M Y') }}</td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td><a href="{{ route('admin.transaksi.show', $item) }}" class="font-semibold text-brand-600">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-10 text-center text-sm text-ink-500">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
