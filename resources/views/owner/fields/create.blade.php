@extends('layouts.dashboard')

@section('title', 'Tambah Lapangan')
@section('heading', 'Tambah Lapangan')

@section('content')
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('owner.fields.store', $venue) }}" enctype="multipart/form-data" class="card card-body space-y-5">
            @csrf
            <div class="rounded-xl bg-ink-50 px-4 py-3 text-sm text-ink-600">
                Venue: <strong class="text-ink-900">{{ $venue->name }}</strong>. Jam operasional default 08:00–22:00 setiap hari dan dapat diubah setelah lapangan dibuat.
            </div>

            @include('owner.fields._form', ['field' => new \App\Models\Field(), 'sports' => $sports, 'facilities' => $facilities])

            <div>
                <label for="photos" class="form-label">Foto lapangan (maks. 5)</label>
                <input id="photos" name="photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="form-input">
                @error('photos') <p class="form-error">{{ $message }}</p> @enderror
                @error('photos.*') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-ink-100 pt-4">
                <a href="{{ route('owner.venues.show', $venue) }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan lapangan</button>
            </div>
        </form>
    </div>
@endsection
