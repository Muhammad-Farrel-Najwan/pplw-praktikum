@extends('layouts.dashboard')

@section('title', 'Pendapatan')
@section('heading', 'Pendapatan & Payout')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Pendapatan kotor" :value="'Rp '.number_format($summary['gross'], 0, ',', '.')" hint="Booking online selesai" tone="brand" />
        <x-stat-card label="Komisi platform" :value="'Rp '.number_format($summary['commission'], 0, ',', '.')" :hint="'Komisi '.$commissionPercent.'%'" tone="amber" />
        <x-stat-card label="Total payout" :value="'Rp '.number_format($summary['payouts'], 0, ',', '.')" hint="Payout manual Admin" tone="sky" />
        <x-stat-card label="Saldo tersedia" :value="'Rp '.number_format($summary['balance'], 0, ',', '.')" hint="Net setelah komisi & payout" tone="violet" />
    </div>

    <div class="mt-6 card">
        <div class="border-b border-ink-100 px-5 py-4">
            <h3 class="font-bold text-ink-900">Riwayat pendapatan</h3>
            <p class="mt-1 text-xs text-ink-500">Hanya booking online berstatus Completed. Booking offline tidak dikenai komisi dan tidak masuk saldo.</p>
        </div>
        <div class="table-wrap rounded-none border-0 shadow-none">
            <table class="table">
                <thead>
                    <tr><th>Booking</th><th>Venue</th><th>Selesai</th><th>Kotor</th><th>Komisi</th><th>Net</th></tr>
                </thead>
                <tbody>
                    @forelse ($history as $row)
                        <tr>
                            <td class="font-mono text-xs">{{ $row['booking']->code }}</td>
                            <td>
                                <p class="font-medium text-ink-900">{{ $row['booking']->field->venue->name }}</p>
                                <p class="text-xs text-ink-500">{{ $row['booking']->field->name }}</p>
                            </td>
                            <td>{{ $row['booking']->completed_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                            <td>Rp {{ number_format($row['gross'], 0, ',', '.') }}</td>
                            <td class="text-rose-600">- Rp {{ number_format($row['commission'], 0, ',', '.') }}</td>
                            <td class="font-semibold text-emerald-700">Rp {{ number_format($row['net'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-sm text-ink-500">Belum ada pendapatan dari booking yang selesai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 card">
        <div class="border-b border-ink-100 px-5 py-4">
            <h3 class="font-bold text-ink-900">Riwayat payout</h3>
        </div>
        <div class="table-wrap rounded-none border-0 shadow-none">
            <table class="table">
                <thead><tr><th>Tanggal</th><th>Referensi</th><th>Nominal</th><th>Catatan</th></tr></thead>
                <tbody>
                    @forelse ($payouts as $payout)
                        <tr>
                            <td>{{ $payout->paid_at->translatedFormat('d M Y') }}</td>
                            <td class="font-mono text-xs">{{ $payout->reference }}</td>
                            <td class="font-semibold text-ink-900">Rp {{ number_format($payout->amount, 0, ',', '.') }}</td>
                            <td class="text-xs text-ink-500">{{ $payout->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-sm text-ink-500">Belum ada payout.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
