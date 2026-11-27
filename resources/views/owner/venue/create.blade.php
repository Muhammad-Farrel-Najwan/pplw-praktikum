@extends('layouts.dashboard')

@section('heading', 'Tambah Venue')
@section('title', 'Tambah Venue')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Tambah venue" description="Isi data venue baru Anda.">
            <a href="{{ route('owner.venue.index') }}" class="btn-secondary">Kembali</a>
        </x-page-header>

        <div class="card card-body">
            <form method="POST" action="{{ route('owner.venue.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label" for="kecamatan_id">Kecamatan</label>
                    <select id="kecamatan_id" name="kecamatan_id" class="form-input" required>
                        <option value="">Pilih kecamatan</option>
                        @foreach ($kecamatan as $item)
                            <option value="{{ $item->id }}" @selected(old('kecamatan_id') == $item->id)>{{ $item->nama }} — {{ $item->kota?->nama }}, {{ $item->kota?->provinsi?->nama }}</option>
                        @endforeach
                    </select>
                    @error('kecamatan_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="nama">Nama venue</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" class="form-input" required>
                    @error('nama') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="alamat">Alamat</label>
                    <input id="alamat" name="alamat" type="text" value="{{ old('alamat') }}" class="form-input" required>
                    @error('alamat') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-input">{{ old('deskripsi') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Foto venue</label>
                    <div id="daftar-foto" class="space-y-2">
                        <div class="foto-row flex items-center gap-2">
                            <input type="file" name="foto[]" accept="image/*" class="form-input" required>
                            <button type="button" class="btn-ghost shrink-0" data-hapus-foto>Hapus</button>
                        </div>
                    </div>
                    <button type="button" id="tambah-foto" class="btn-secondary mt-2">+ Tambah foto</button>
                    @error('foto') <p class="form-error">{{ $message }}</p> @enderror
                    @error('foto.*') <p class="form-error">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-ink-400">Maksimal 2 MB per foto (JPG, PNG, atau WebP).</p>
                </div>
                <div>
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-input" required>
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif (tayang)</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Simpan venue</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const daftar = document.getElementById('daftar-foto');
    const tombol = document.getElementById('tambah-foto');
    if (!daftar || !tombol) return;

    tombol.addEventListener('click', () => {
        const baris = daftar.querySelector('.foto-row').cloneNode(true);
        baris.querySelector('input').value = '';
        daftar.appendChild(baris);
    });

    daftar.addEventListener('click', (event) => {
        if (!event.target.matches('[data-hapus-foto]')) return;
        if (daftar.querySelectorAll('.foto-row').length > 1) {
            event.target.closest('.foto-row').remove();
        }
    });
});
</script>
@endpush
