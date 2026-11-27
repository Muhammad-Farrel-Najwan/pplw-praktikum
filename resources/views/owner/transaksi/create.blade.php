@extends('layouts.dashboard')

@section('heading', 'Booking Manual')
@section('title', 'Booking Manual')

@section('content')
    <div class="mx-auto max-w-3xl">
        <x-page-header title="Booking manual (offline)" description="Buat transaksi untuk customer yang datang langsung tanpa akun.">
            <a href="{{ route('owner.transaksi.index') }}" class="btn-secondary">Kembali</a>
        </x-page-header>

        <div class="card card-body">
            <form method="POST" action="{{ route('owner.transaksi.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label" for="lapangan_id">Lapangan</label>
                    <select id="lapangan_id" name="lapangan_id" class="form-input" required>
                        <option value="">Pilih lapangan</option>
                        @foreach ($venue as $item)
                            <optgroup label="{{ $item->nama }}">
                                @foreach ($item->lapangan as $lapangan)
                                    <option value="{{ $lapangan->id }}" @selected(old('lapangan_id') == $lapangan->id)>{{ $lapangan->nama }} — Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('lapangan_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="form-label" for="nama_customer">Nama customer</label>
                        <input id="nama_customer" name="nama_customer" type="text" value="{{ old('nama_customer') }}" class="form-input" required>
                        @error('nama_customer') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label" for="kontak_customer">Kontak customer</label>
                        <input id="kontak_customer" name="kontak_customer" type="text" value="{{ old('kontak_customer') }}" class="form-input" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="form-label" for="tanggal_main">Tanggal main</label>
                        <input id="tanggal_main" name="tanggal_main" type="date" value="{{ old('tanggal_main', today()->toDateString()) }}" min="{{ today()->toDateString() }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label" for="jam_mulai">Jam mulai</label>
                        <input id="jam_mulai" name="jam_mulai" type="time" value="{{ old('jam_mulai') }}" class="form-input" step="3600" required>
                        @error('jam_mulai') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label" for="durasi_jam">Durasi (jam)</label>
                        <select id="durasi_jam" name="durasi_jam" class="form-input" required>
                            @for ($jam = 1; $jam <= 12; $jam++) <option value="{{ $jam }}" @selected(old('durasi_jam', 1) == $jam)>{{ $jam }} jam</option> @endfor
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label" for="status">Status pembayaran</label>
                    <select id="status" name="status" class="form-input" required>
                        <option value="lunas" @selected(old('status', 'lunas') === 'lunas')>Lunas (bayar tunai sekarang)</option>
                        <option value="pending" @selected(old('status') === 'pending')>Pending (bayar di tempat)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="catatan">Catatan (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="2" class="form-input">{{ old('catatan') }}</textarea>
                </div>
                <button type="submit" class="btn-primary">Simpan booking manual</button>
            </form>
        </div>
    </div>
@endsection
