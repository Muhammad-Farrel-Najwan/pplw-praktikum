@extends('layouts.dashboard')

@section('heading', 'Tambah Lapangan')
@section('title', 'Tambah Lapangan')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Tambah lapangan" description="Harga dan jadwal mengikuti lapangan.">
            <a href="{{ route('owner.lapangan.index') }}" class="btn-secondary">Kembali</a>
        </x-page-header>

        <div class="card card-body">
            <form method="POST" action="{{ route('owner.lapangan.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label" for="venue_id">Venue</label>
                    <select id="venue_id" name="venue_id" class="form-input" required>
                        <option value="">Pilih venue</option>
                        @foreach ($venue as $item)
                            <option value="{{ $item->id }}" @selected(old('venue_id') == $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                    @error('venue_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="jenis_lapangan_id">Jenis lapangan</label>
                    <select id="jenis_lapangan_id" name="jenis_lapangan_id" class="form-input" required>
                        <option value="">Pilih jenis</option>
                        @foreach ($jenis as $item)
                            <option value="{{ $item->id }}" @selected(old('jenis_lapangan_id') == $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                    @error('jenis_lapangan_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="nama">Nama lapangan</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" class="form-input" required>
                    @error('nama') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="harga_per_jam">Harga per jam (Rp)</label>
                    <input id="harga_per_jam" name="harga_per_jam" type="number" min="0" value="{{ old('harga_per_jam') }}" class="form-input" required>
                    @error('harga_per_jam') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="foto">Foto lapangan (opsional)</label>
                    <input id="foto" name="foto" type="file" accept="image/*" class="form-input">
                    @error('foto') <p class="form-error">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-ink-400">Maksimal 2 MB (JPG, PNG, atau WebP).</p>
                </div>
                <div>
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-input" required>
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Simpan lapangan</button>
            </form>
        </div>
    </div>
@endsection
