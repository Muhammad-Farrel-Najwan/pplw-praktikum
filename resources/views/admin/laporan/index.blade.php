@extends('layouts.dashboard')

@section('heading', 'Laporan & Rekap')
@section('title', 'Laporan & Rekap')

@section('content')
    <x-page-header
        title="Laporan & rekap"
        description="Rekap pendapatan dari transaksi lunas dan selesai, dihitung dengan Query Builder (join, groupBy, selectRaw)."
    />

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="form-label" for="dari">Dari tanggal main</label>
            <input id="dari" name="dari" type="date" value="{{ $dari->toDateString() }}" class="form-input">
        </div>
        <div>
            <label class="form-label" for="sampai">Sampai tanggal main</label>
            <input id="sampai" name="sampai" type="date" value="{{ $sampai->toDateString() }}" class="form-input">
        </div>
        <button type="submit" class="btn-secondary">Terapkan</button>
    </form>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Transaksi" :value="number_format((int) $ringkasan->jumlah, 0, ',', '.')" tone="brand" />
        <x-stat-card label="Pendapatan" :value="'Rp '.number_format((int) $ringkasan->pendapatan, 0, ',', '.')" tone="sky" />
        <x-stat-card label="Rata-rata / transaksi" :value="'Rp '.number_format((int) $ringkasan->rata_rata, 0, ',', '.')" tone="amber" />
    </div>

    <div class="card mt-6 card-body">
        <h2 class="text-base font-bold text-ink-900">Pendapatan per venue</h2>
        <div class="mt-4 table-wrap">
            <table class="table">
                <thead><tr><th>Venue</th><th>Transaksi</th><th class="text-right">Pendapatan</th></tr></thead>
                <tbody>
                    @forelse ($perVenue as $item)
                        <tr>
                            <td class="font-semibold text-ink-900">{{ $item->venue }}</td>
                            <td>{{ number_format((int) $item->jumlah_transaksi, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format((int) $item->pendapatan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-8 text-center text-sm text-ink-500">Belum ada transaksi lunas/selesai pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid gap-5 lg:grid-cols-2">
        <div class="card mt-6 card-body">
            <h2 class="text-base font-bold text-ink-900">Pendapatan per jenis lapangan</h2>
            <div class="mt-4 table-wrap">
                <table class="table">
                    <thead><tr><th>Jenis</th><th>Transaksi</th><th class="text-right">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($perJenis as $item)
                            <tr>
                                <td class="font-semibold text-ink-900">{{ $item->jenis }}</td>
                                <td>{{ number_format((int) $item->jumlah_transaksi, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format((int) $item->pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-8 text-center text-sm text-ink-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-6 card-body">
            <h2 class="text-base font-bold text-ink-900">Rekap per bulan</h2>
            <div class="mt-4 table-wrap">
                <table class="table">
                    <thead><tr><th>Bulan</th><th>Transaksi</th><th class="text-right">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($perBulan as $item)
                            <tr>
                                <td class="font-semibold text-ink-900">{{ $item->bulan }}</td>
                                <td>{{ number_format((int) $item->jumlah, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format((int) $item->pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-8 text-center text-sm text-ink-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
