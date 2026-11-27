@extends('layouts.dashboard')

@section('heading', 'Edit Lapangan')
@section('title', 'Edit Lapangan '.$lapangan->nama)

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Edit lapangan" description="Perbarui data lapangan.">
            <a href="{{ route('owner.lapangan.index') }}" class="btn-secondary">Kembali</a>
        </x-page-header>

        <div class="card card-body">
            <form method="POST" action="{{ route('owner.lapangan.update', $lapangan) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="form-label" for="venue_id">Venue</label>
                    <select id="venue_id" name="venue_id" class="form-input" required>
                        @foreach ($venue as $item)
                            <option value="{{ $item->id }}" @selected(old('venue_id', $lapangan->venue_id) == $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="jenis_lapangan_id">Jenis lapangan</label>
                    <select id="jenis_lapangan_id" name="jenis_lapangan_id" class="form-input" required>
                        @foreach ($jenis as $item)
                            <option value="{{ $item->id }}" @selected(old('jenis_lapangan_id', $lapangan->jenis_lapangan_id) == $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="nama">Nama lapangan</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $lapangan->nama) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label" for="harga_per_jam">Harga per jam (Rp)</label>
                    <input id="harga_per_jam" name="harga_per_jam" type="number" min="0" value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Foto lapangan saat ini</label>
                    @if ($lapangan->fotoUrl())
                        <img src="{{ $lapangan->fotoUrl() }}" alt="{{ $lapangan->nama }}" class="h-24 w-32 rounded-xl border border-ink-200 object-cover">
                    @else
                        <p class="text-sm text-ink-500">Belum ada foto.</p>
                    @endif
                    <label class="form-label mt-3" for="foto">Ganti foto (opsional)</label>
                    <input id="foto" name="foto" type="file" accept="image/*" class="form-input">
                    @error('foto') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-input" required>
                        <option value="aktif" @selected(old('status', $lapangan->status) === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $lapangan->status) === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Simpan perubahan</button>
            </form>
        </div>
    </div>
@endsection
