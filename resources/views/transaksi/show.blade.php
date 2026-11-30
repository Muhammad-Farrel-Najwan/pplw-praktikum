@extends('layouts.app')

@section('title', 'Detail Transaksi '.$transaksi->kode)

@section('content')
    <x-profile-layout>
        <x-page-header title="{{ $transaksi->kode }}" description="Status saat ini: {{ $transaksi->labelStatus() }}.">
            <a href="{{ route('transaksi.index') }}" class="btn-secondary">Kembali</a>
            @if ($transaksi->status === 'pending')
                <a href="{{ route('pembayaran.create', $transaksi) }}" class="btn-primary">Bayar lunas</a>
            @endif
        </x-page-header>

        <div class="grid gap-5 xl:grid-cols-3">
            <div class="space-y-5 xl:col-span-2">
                <div class="card card-body">
                    <h2 class="text-base font-bold text-ink-900">Informasi booking</h2>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs text-ink-400">Venue</dt>
                            <dd class="mt-0.5 font-semibold text-ink-900">{{ $transaksi->lapangan->venue->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-400">Lapangan</dt>
                            <dd class="mt-0.5 font-semibold text-ink-900">{{ $transaksi->lapangan->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-400">Tanggal</dt>
                            <dd class="mt-0.5 text-ink-800">{{ $transaksi->tanggal_main->translatedFormat('l, d F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-400">Jam</dt>
                            <dd class="mt-0.5 text-ink-800">{{ $transaksi->jam_mulai }} – {{ $transaksi->jam_selesai }} ({{ $transaksi->durasi_jam }} jam)</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-400">Alamat</dt>
                            <dd class="mt-0.5 text-ink-800">{{ $transaksi->lapangan->venue->alamat }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-400">Sumber</dt>
                            <dd class="mt-0.5 text-ink-800">{{ ucfirst($transaksi->sumber) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="card card-body">
                    <h2 class="text-base font-bold text-ink-900">Rincian per jam</h2>
                    <div class="mt-4 table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi->detail as $detail)
                                    <tr>
                                        <td>{{ $detail->tanggal_main->translatedFormat('d M Y') }}</td>
                                        <td>{{ substr($detail->jam_mulai, 0, 5) }} – {{ substr($detail->jam_selesai, 0, 5) }}</td>
                                        <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-ink-200 pt-4">
                        <span class="font-semibold text-ink-700">Total</span>
                        <span class="text-xl font-bold text-brand-700">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if ($transaksi->rating)
                    <div class="card card-body">
                        <h2 class="text-base font-bold text-ink-900">Rating Anda</h2>
                        <p class="mt-2 text-amber-600">★ {{ $transaksi->rating->nilai }}/5</p>
                        <p class="mt-1 text-sm text-ink-600">{{ $transaksi->rating->komentar }}</p>
                    </div>
                @elseif ($transaksi->status === 'selesai')
                    <div class="card card-body">
                        <h2 class="text-base font-bold text-ink-900">Beri rating</h2>
                        <form method="POST" action="{{ route('rating.store', $transaksi) }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label class="form-label" for="nilai">Nilai (1–5)</label>
                                <select id="nilai" name="nilai" class="form-input" required>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}">{{ $i }} bintang</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="komentar">Komentar (opsional)</label>
                                <textarea id="komentar" name="komentar" rows="3" class="form-input"></textarea>
                            </div>
                            <button type="submit" class="btn-primary">Kirim rating</button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="space-y-5">
                <div class="card card-body">
                    <h2 class="text-base font-bold text-ink-900">Status transaksi</h2>
                    <div class="mt-3"><x-status-badge :status="$transaksi->status" /></div>
                    @if ($transaksi->status === 'pending' && $transaksi->kedaluwarsa_pada)
                        <p class="mt-3 text-xs text-amber-700">Bayar sebelum {{ $transaksi->kedaluwarsa_pada->translatedFormat('d M Y H:i') }} agar slot tetap tersedia.</p>
                    @endif
                    @if ($transaksi->catatan)
                        <p class="mt-3 text-sm text-ink-600">Catatan: {{ $transaksi->catatan }}</p>
                    @endif
                    @if (in_array($transaksi->status, ['pending', 'lunas'], true))
                        <form method="POST" action="{{ route('transaksi.batal', $transaksi) }}" class="mt-4" data-confirm="Batalkan transaksi ini?">
                            @csrf
                            <button type="submit" class="btn-danger w-full">Batalkan transaksi</button>
                        </form>
                    @endif
                </div>

                <div class="card card-body">
                    <h2 class="text-base font-bold text-ink-900">Pembayaran</h2>
                    @forelse ($transaksi->pembayaran as $pembayaran)
                        <div class="mt-3 rounded-xl bg-ink-50 p-3 text-sm">
                            <p><span class="text-ink-500">Metode</span> <span class="float-right font-semibold capitalize">{{ $pembayaran->metode }}</span></p>
                            <p class="mt-1"><span class="text-ink-500">Jumlah</span> <span class="float-right font-semibold">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</span></p>
                            <p class="mt-1"><span class="text-ink-500">Waktu</span> <span class="float-right">{{ $pembayaran->dibayar_pada?->translatedFormat('d M Y H:i') ?? '-' }}</span></p>
                        </div>
                    @empty
                        <p class="mt-3 text-sm text-ink-500">Belum ada pembayaran.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </x-account-layout>
@endsection
