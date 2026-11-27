@extends('layouts.dashboard')

@section('heading', 'Transaksi')
@section('title', 'Semua Transaksi')

@section('content')
    <x-page-header title="Semua transaksi" description="Pantau seluruh transaksi online dan offline." />

    <form method="GET" action="{{ route('admin.transaksi.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-input w-44">
                <option value="">Semua</option>
                @foreach (['pending' => 'Belum Bayar', 'lunas' => 'Lunas', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($filters['status'] === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="sumber">Sumber</label>
            <select id="sumber" name="sumber" class="form-input w-36">
                <option value="">Semua</option>
                <option value="online" @selected($filters['sumber'] === 'online')>Online</option>
                <option value="offline" @selected($filters['sumber'] === 'offline')>Offline</option>
            </select>
        </div>
        <button type="submit" class="btn-secondary">Filter</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Kode</th><th>Dibuat</th><th>Customer</th><th>Venue / Lapangan</th><th>Jadwal</th><th>Total</th><th>Sumber</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($transaksi as $item)
                    <tr>
                        <td class="font-semibold text-ink-900">{{ $item->kode }}</td>
                        <td>{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td>{{ $item->nama_customer }}</td>
                        <td>{{ $item->lapangan->venue->nama }}<span class="block text-xs text-ink-400">{{ $item->lapangan->nama }}</span></td>
                        <td>{{ $item->tanggal_main->translatedFormat('d M Y') }}</td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$item->sumber" /></td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td><a href="{{ route('admin.transaksi.show', $item) }}" class="font-semibold text-brand-600">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="py-10 text-center text-sm text-ink-500">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $transaksi->links() }}</div>
@endsection
