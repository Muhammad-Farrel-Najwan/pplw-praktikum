@extends('layouts.dashboard')

@section('heading', 'Detail Transaksi')
@section('title', 'Detail Transaksi '.$transaksi->kode)

@section('content')
    <x-page-header title="{{ $transaksi->kode }}" description="Sumber: {{ ucfirst($transaksi->sumber) }} — Customer: {{ $transaksi->nama_customer }}.">
        <a href="{{ route('owner.transaksi.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <div class="grid gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            <div class="card card-body">
                <h2 class="text-base font-bold text-ink-900">Informasi booking</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div><dt class="text-xs text-ink-400">Customer</dt><dd class="font-semibold text-ink-900">{{ $transaksi->nama_customer }}</dd></div>
                    <div><dt class="text-xs text-ink-400">Kontak</dt><dd class="text-ink-800">{{ $transaksi->kontak_customer ?: '-' }}</dd></div>
                    <div><dt class="text-xs text-ink-400">Venue / Lapangan</dt><dd class="text-ink-800">{{ $transaksi->lapangan->venue->nama }} / {{ $transaksi->lapangan->nama }}</dd></div>
                    <div><dt class="text-xs text-ink-400">Jadwal</dt><dd class="text-ink-800">{{ $transaksi->tanggal_main->translatedFormat('d M Y') }}<br>{{ $transaksi->jam_mulai }} – {{ $transaksi->jam_selesai }}</dd></div>
                    <div><dt class="text-xs text-ink-400">Akun user</dt><dd class="text-ink-800">{{ $transaksi->users?->nama ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-ink-400">Catatan</dt><dd class="text-ink-800">{{ $transaksi->catatan ?: '-' }}</dd></div>
                </dl>
            </div>

            <div class="card card-body">
                <h2 class="text-base font-bold text-ink-900">Rincian per jam</h2>
                <div class="mt-4 table-wrap">
                    <table class="table">
                        <thead><tr><th>Tanggal</th><th>Jam</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @foreach ($transaksi->detail as $detail)
                                <tr>
                                    <td>{{ $detail->tanggal_main->translatedFormat('d M Y') }}</td>
                                    <td>{{ substr($detail->jam_mulai, 0, 5) }} – {{ substr($detail->jam_selesai, 0, 5) }}</td>
                                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-4 text-right text-lg font-bold text-brand-700">Total: Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="space-y-5">
            <div class="card card-body">
                <h2 class="text-base font-bold text-ink-900">Status</h2>
                <div class="mt-3"><x-status-badge :status="$transaksi->status" /></div>
                @if ($transaksi->status === 'pending' && $transaksi->sumber === 'offline')
                    <form method="POST" action="{{ route('owner.transaksi.lunas', $transaksi) }}" class="mt-4" data-confirm="Tandai transaksi ini sebagai lunas?">
                        @csrf
                        <button type="submit" class="btn-primary w-full">Tandai Lunas (Tunai)</button>
                    </form>
                @endif
                @if (in_array($transaksi->status, ['pending', 'lunas'], true))
                    <form method="POST" action="{{ route('owner.transaksi.batal', $transaksi) }}" class="mt-4" data-confirm="Batalkan transaksi ini?">
                        @csrf
                        <button type="submit" class="btn-danger w-full">Batalkan transaksi</button>
                    </form>
                @endif
            </div>
            <div class="card card-body">
                <h2 class="text-base font-bold text-ink-900">Pembayaran</h2>
                @forelse ($transaksi->pembayaran as $pembayaran)
                    <p class="mt-3 text-sm capitalize text-ink-700">{{ $pembayaran->metode }} — Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</p>
                    <p class="text-xs text-ink-400">{{ $pembayaran->dibayar_pada?->translatedFormat('d M Y H:i') }}</p>
                @empty
                    <p class="mt-3 text-sm text-ink-500">Belum ada pembayaran.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
