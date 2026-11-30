@extends('layouts.app')

@section('heading', 'Transaksi Saya')
@section('title', 'Transaksi Saya')

@section('content')
    <x-profile-layout>
        <x-page-header title="Transaksi saya" description="Riwayat booking online Anda.">
            <a href="{{ route('venue.index') }}" class="btn-primary">Buat booking baru</a>
        </x-page-header>

        <form method="GET" action="{{ route('transaksi.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
            <div>
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-input w-48">
                    <option value="">Semua status</option>
                    @foreach (['pending' => 'Belum Bayar', 'lunas' => 'Lunas', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-secondary">Filter</button>
            @if ($status !== '') <a href="{{ route('transaksi.index') }}" class="btn-ghost">Reset</a> @endif
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Venue / Lapangan</th>
                        <th>Jadwal</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td class="font-semibold text-ink-900">{{ $item->kode }}</td>
                            <td>{{ $item->lapangan->venue->nama }}<span
                                    class="block text-xs text-ink-400">{{ $item->lapangan->nama }}</span></td>
                            <td>{{ $item->tanggal_main->translatedFormat('d M Y') }}<span
                                    class="block text-xs text-ink-400">{{ $item->jam_mulai }} – {{ $item->jam_selesai }}</span>
                            </td>
                            <td>{{ $item->durasi_jam }} jam</td>
                            <td class="font-semibold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td><x-status-badge :status="$item->status" /></td>
                            <td class="flex items-center gap-2">
                                <a href="{{ route('transaksi.show', $item) }}"
                                    class="font-semibold text-brand-600 hover:underline">Detail</a>
                                @if ($item->status === 'pending')
                                    <a href="{{ route('pembayaran.create', $item) }}"
                                        class="font-semibold text-amber-600 hover:underline">Bayar</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-sm text-ink-500">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $transaksi->links() }}</div>
    </x-profile-layout>
@endsection
