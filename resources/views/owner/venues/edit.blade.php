@extends('layouts.dashboard')

@section('title', 'Edit Venue')
@section('heading', 'Edit Venue')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        @if ($venue->isPublished())
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Venue sudah tayang. Perubahan <strong>nama, alamat, lokasi, dan foto</strong> akan dikirim sebagai permintaan perubahan dan menunggu persetujuan Admin. Data lama tetap tampil sampai disetujui.
            </div>
        @endif

        <form method="POST" action="{{ route('owner.venues.update', $venue) }}" enctype="multipart/form-data" class="card card-body space-y-5">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="form-label">Nama venue</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $venue->name) }}" required class="form-input">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="province_id" class="form-label">Provinsi</label>
                    <select id="province_id" class="form-input" data-province-select>
                        <option value="">Pilih provinsi</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province->id }}" @selected($venue->city->province_id === $province->id)>{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="city_id" class="form-label">Kota/Kabupaten</label>
                    <select id="city_id" name="city_id" required class="form-input" data-city-select>
                        <option value="">Pilih kota</option>
                        @foreach ($provinces as $province)
                            @foreach ($province->cities as $city)
                                <option value="{{ $city->id }}" data-province-id="{{ $province->id }}" @selected(old('city_id', $venue->city_id) == $city->id)>{{ $city->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('city_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="form-label">Alamat lengkap</label>
                    <textarea id="address" name="address" rows="2" required class="form-input">{{ old('address', $venue->address) }}</textarea>
                    @error('address') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="latitude" class="form-label">Latitude</label>
                    <input id="latitude" name="latitude" type="text" value="{{ old('latitude', $venue->latitude) }}" class="form-input">
                    @error('latitude') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="longitude" class="form-label">Longitude</label>
                    <input id="longitude" name="longitude" type="text" value="{{ old('longitude', $venue->longitude) }}" class="form-input">
                    @error('longitude') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="form-input">{{ old('description', $venue->description) }}</textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

            </div>

            <div class="flex items-center justify-end gap-2 border-t border-ink-100 pt-4">
                <a href="{{ route('owner.venues.show', $venue) }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan perubahan</button>
            </div>
        </form>

        <div class="card">
            <div class="card-body">
                <h3 class="font-bold text-ink-900">Foto venue</h3>
                <p class="mt-1 text-sm text-ink-500">Maksimal 10 foto, 2 MB per file.</p>

                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @forelse ($venue->photos as $photo)
                        <div class="group relative overflow-hidden rounded-xl border border-ink-200">
                            <img src="{{ $photo->url() }}" alt="{{ $venue->name }}" class="aspect-square w-full object-cover">
                            @if ($photo->status === 'pending')
                                <span class="absolute left-2 top-2 badge bg-amber-100 text-amber-700">Menunggu</span>
                            @endif
                            <form method="POST" action="{{ route('owner.venues.photos.destroy', [$venue, $photo]) }}" class="absolute right-2 top-2" data-confirm="Hapus foto ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-rose-600 px-2 py-1 text-xs font-semibold text-white">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-ink-500">Belum ada foto.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('owner.venues.photos.store', $venue) }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                    @csrf
                    <div class="flex-1">
                        <label for="photo" class="form-label">Unggah foto</label>
                        <input id="photo" name="photo" type="file" required accept="image/jpeg,image/png,image/webp" class="form-input">
                    </div>
                    <button type="submit" class="btn-secondary">Unggah</button>
                </form>
            </div>
        </div>
    </div>
@endsection
