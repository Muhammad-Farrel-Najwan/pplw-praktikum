@extends('layouts.dashboard')

@section('heading', 'Edit Venue')
@section('title', 'Edit Venue '.$venue->nama)

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Edit venue" description="Perbarui data venue.">
            <a href="{{ route('owner.venue.index') }}" class="btn-secondary">Kembali</a>
        </x-page-header>

        <div class="card card-body">
            <form method="POST" action="{{ route('owner.venue.update', $venue) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="form-label" for="kecamatan_id">Kecamatan</label>
                    <select id="kecamatan_id" name="kecamatan_id" class="form-input" required>
                        @foreach ($kecamatan as $item)
                            <option value="{{ $item->id }}" @selected(old('kecamatan_id', $venue->kecamatan_id) == $item->id)>{{ $item->nama }} — {{ $item->kota?->nama }}</option>
                        @endforeach
                    </select>
                    @error('kecamatan_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="nama">Nama venue</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $venue->nama) }}" class="form-input" required>
                    @error('nama') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="alamat">Alamat</label>
                    <input id="alamat" name="alamat" type="text" value="{{ old('alamat', $venue->alamat) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-input">{{ old('deskripsi', $venue->deskripsi) }}</textarea>
                </div>
                <div>
                    <label class="form-label">Foto venue saat ini</label>
                    @if ($venue->foto->isNotEmpty())
                        <div class="flex flex-wrap gap-2">
                            @foreach ($venue->foto as $foto)
                                <img src="{{ $foto->url() }}" alt="Foto {{ $venue->nama }}" class="h-20 w-28 rounded-xl border border-ink-200 object-cover">
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-ink-500">Belum ada foto.</p>
                    @endif
                    <p class="mt-2 text-xs text-ink-400">Pilih foto baru untuk mengganti seluruh foto di atas.</p>
                </div>
                <div>
                    <label class="form-label">Foto baru (opsional)</label>
                    <div id="daftar-foto" class="space-y-2">
                        <div class="foto-row flex items-center gap-2">
                            <input type="file" name="foto[]" accept="image/*" class="form-input">
                            <button type="button" class="btn-ghost shrink-0" data-hapus-foto>Hapus</button>
                        </div>
                    </div>
                    <button type="button" id="tambah-foto" class="btn-secondary mt-2">+ Tambah foto</button>
                    @error('foto') <p class="form-error">{{ $message }}</p> @enderror
                    @error('foto.*') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-input" required>
                        <option value="aktif" @selected(old('status', $venue->status) === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $venue->status) === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Simpan perubahan</button>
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

    document.querySelector('form').addEventListener('submit', () => {
        daftar.querySelectorAll('input[type=file]').forEach((input) => {
            if (input.files.length === 0) input.closest('.foto-row').remove();
        });
    });
});
</script>
@endpush
