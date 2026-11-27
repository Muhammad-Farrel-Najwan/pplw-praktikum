@extends('layouts.dashboard')

@section('title', 'Tambah Venue')
@section('heading', 'Tambah Venue')

@section('content')
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('owner.venues.store') }}" enctype="multipart/form-data" class="card card-body space-y-5">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="form-label">Nama venue</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required class="form-input" placeholder="Contoh: Arena Futsal Kemang">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="province_id" class="form-label">Provinsi</label>
                    <select id="province_id" class="form-input" data-province-select>
                        <option value="">Pilih provinsi</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province->id }}">{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="city_id" class="form-label">Kota/Kabupaten</label>
                    <select id="city_id" name="city_id" required class="form-input" data-city-select>
                        <option value="">Pilih kota</option>
                        @foreach ($provinces as $province)
                            @foreach ($province->cities as $city)
                                <option value="{{ $city->id }}" data-province-id="{{ $province->id }}" @selected(old('city_id') == $city->id)>{{ $city->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('city_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="form-label">Alamat lengkap</label>
                    <textarea id="address" name="address" rows="2" required class="form-input" placeholder="Jalan, nomor, kelurahan, kecamatan">{{ old('address') }}</textarea>
                    @error('address') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="latitude" class="form-label">Latitude (opsional)</label>
                    <input id="latitude" name="latitude" type="text" value="{{ old('latitude') }}" class="form-input" placeholder="-6.2607000">
                    @error('latitude') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="longitude" class="form-label">Longitude (opsional)</label>
                    <input id="longitude" name="longitude" type="text" value="{{ old('longitude') }}" class="form-input" placeholder="106.8130000">
                    @error('longitude') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="form-input" placeholder="Ceritakan keunggulan venue Anda...">{{ old('description') }}</textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="photos" class="form-label">Foto venue (maks. 10, 2 MB/foto)</label>
                    <input id="photos" name="photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="form-input">
                    @error('photos') <p class="form-error">{{ $message }}</p> @enderror
                    @error('photos.*') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-ink-100 pt-4">
                <a href="{{ route('owner.venues.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan venue</button>
            </div>
        </form>
    </div>
@endsection
