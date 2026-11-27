@extends('layouts.dashboard')

@section('heading', 'Dashboard')
@section('title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total transaksi" :value="$statistik['total']" tone="brand" />
        <x-stat-card label="Belum bayar" :value="$statistik['pending']" tone="amber" />
        <x-stat-card label="Lunas" :value="$statistik['lunas']" tone="sky" />
        <x-stat-card label="Selesai" :value="$statistik['selesai']" tone="violet" />
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-ink-900">Transaksi terbaru</h2>
        <div class="flex gap-2">
            <a href="{{ route('venue.index') }}" class="btn-secondary">Cari lapangan</a>
            <a href="{{ route('transaksi.index') }}" class="btn-primary">Lihat semua transaksi</a>
        </div>
    </div>

    <div class="mt-4 table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksi as $item)
                    <tr>
                        <td class="font-semibold text-ink-900">{{ $item->kode }}</td>
                        <td>{{ $item->lapangan->nama }}<span class="block text-xs text-ink-400">{{ $item->lapangan->venue->nama }}</span></td>
                        <td>{{ $item->tanggal_main->translatedFormat('d M Y') }}<span class="block text-xs text-ink-400">{{ $item->jam_mulai }} – {{ $item->jam_selesai }}</span></td>
                        <td class="font-semibold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td><a href="{{ route('transaksi.show', $item) }}" class="font-semibold text-brand-600 hover:underline">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-sm text-ink-500">Belum ada transaksi. <a href="{{ route('venue.index') }}" class="font-semibold text-brand-600">Cari lapangan</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
