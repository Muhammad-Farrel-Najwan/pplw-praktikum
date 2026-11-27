@extends('layouts.dashboard')

@section('heading', 'Pembayaran')
@section('title', 'Semua Pembayaran')

@section('content')
    <x-page-header title="Pembayaran" description="Seluruh pembayaran lunas yang tercatat." />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Transaksi</th><th>Venue</th><th>Customer</th><th>Metode</th><th>Jumlah</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse ($pembayaran as $item)
                    <tr>
                        <td class="font-semibold text-ink-900">{{ $item->transaksi->kode }}</td>
                        <td>{{ $item->transaksi->lapangan->venue->nama }}</td>
                        <td>{{ $item->transaksi->nama_customer }}</td>
                        <td class="capitalize">{{ $item->metode }}</td>
                        <td class="font-semibold">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $item->dibayar_pada?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-sm text-ink-500">Belum ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $pembayaran->links() }}</div>
@endsection
