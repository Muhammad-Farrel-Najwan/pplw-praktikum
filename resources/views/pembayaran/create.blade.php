@extends('layouts.dashboard')

@section('heading', 'Pembayaran')
@section('title', 'Pembayaran '.$transaksi->kode)

@section('content')
    <div class="mx-auto max-w-3xl">
        <x-page-header title="Bayar lunas" description="Pembayaran penuh tanpa DP. Slot akan dilepas jika tidak dibayar tepat waktu.">
            <a href="{{ route('transaksi.show', $transaksi) }}" class="btn-secondary">Kembali</a>
        </x-page-header>

        @if ($transaksi->kedaluwarsa_pada)
            <x-alert-pembayaran type="warning" class="mb-5">
                Selesaikan pembayaran sebelum <strong>{{ $transaksi->kedaluwarsa_pada->translatedFormat('d M Y H:i') }}</strong>.
            </x-alert-pembayaran>
        @endif

        <div class="grid gap-5 md:grid-cols-5">
            <div class="card card-body md:col-span-3">
                <h2 class="text-base font-bold text-ink-900">Metode pembayaran</h2>
                <form method="POST" action="{{ route('pembayaran.bayar', $transaksi) }}" class="mt-4 space-y-4">
                    @csrf
                    @foreach (['klik' => 'Klik (simulasi)','transfer' => 'Transfer bank','qris' => 'QRIS','tunai' => 'Tunai'] as $nilai => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-ink-200 p-3 text-sm has-checked:border-brand-500 has-checked:bg-brand-50">
                            <input type="radio" name="metode" value="{{ $nilai }}" class="text-brand-600 focus:ring-brand-500" @checked(old('metode', 'klik') === $nilai) required>
                            <span class="font-medium text-ink-800">{{ $label }}</span>
                        </label>
                    @endforeach
                    @error('metode') <p class="form-error">{{ $message }}</p> @enderror

                    <button type="submit" class="btn-primary w-full">Bayar Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</button>
                </form>
            </div>

            <div class="card card-body md:col-span-2">
                <h2 class="text-base font-bold text-ink-900">Ringkasan</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-xs text-ink-400">Kode transaksi</dt><dd class="font-semibold text-ink-900">{{ $transaksi->kode }}</dd></div>
                    <div><dt class="text-xs text-ink-400">Venue</dt><dd class="text-ink-800">{{ $transaksi->lapangan->venue->nama }}</dd></div>
                    <div><dt class="text-xs text-ink-400">Lapangan</dt><dd class="text-ink-800">{{ $transaksi->lapangan->nama }}</dd></div>
                    <div><dt class="text-xs text-ink-400">Jadwal</dt><dd class="text-ink-800">{{ $transaksi->tanggal_main->translatedFormat('d M Y') }}<br>{{ $transaksi->jam_mulai }} – {{ $transaksi->jam_selesai }}</dd></div>
                    <div class="border-t border-ink-200 pt-3">
                        <dt class="text-xs text-ink-400">Total pembayaran</dt>
                        <dd class="mt-1 text-2xl font-bold text-brand-700">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
