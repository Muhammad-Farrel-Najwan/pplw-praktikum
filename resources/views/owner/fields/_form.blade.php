@props(['field', 'sports', 'facilities'])

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="name" class="form-label">Nama lapangan</label>
        <input id="name" name="name" type="text" value="{{ old('name', $field->name) }}" required class="form-input" placeholder="Contoh: Lapangan A">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="sport_id" class="form-label">Kategori olahraga</label>
        <select id="sport_id" name="sport_id" required class="form-input">
            <option value="">Pilih olahraga</option>
            @foreach ($sports as $sport)
                <option value="{{ $sport->id }}" @selected(old('sport_id', $field->sport_id) == $sport->id)>{{ $sport->name }}</option>
            @endforeach
        </select>
        @error('sport_id') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="price_per_hour" class="form-label">Harga per jam (Rp)</label>
        <input id="price_per_hour" name="price_per_hour" type="number" min="1000" step="1000" value="{{ old('price_per_hour', $field->price_per_hour) }}" required class="form-input" placeholder="100000">
        @error('price_per_hour') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="form-input" placeholder="Kondisi lapangan, jenis rumput, dll.">{{ old('description', $field->description) }}</textarea>
        @error('description') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <p class="form-label">Fasilitas</p>
        <div class="grid gap-2 sm:grid-cols-3">
            @foreach ($facilities as $facility)
                <label class="flex items-center gap-2 rounded-lg border border-ink-200 px-3 py-2 text-sm">
                    <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" @checked(in_array($facility->id, old('facilities', $field->exists ? $field->facilities->pluck('id')->all() : []))) class="rounded border-ink-300 text-brand-600">
                    {{ $facility->name }}
                </label>
            @endforeach
        </div>
        @error('facilities') <p class="form-error">{{ $message }}</p> @enderror
    </div>
</div>
