@extends('layouts.dashboard')

@section('title', 'Edit Lapangan')
@section('heading', 'Edit Lapangan')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <form method="POST" action="{{ route('owner.fields.update', [$venue, $field]) }}" class="card card-body space-y-5">
            @csrf
            @method('PUT')
            @include('owner.fields._form', ['field' => $field, 'sports' => $sports, 'facilities' => $facilities])

            <div class="flex items-center justify-end gap-2 border-t border-ink-100 pt-4">
                <a href="{{ route('owner.venues.show', $venue) }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan perubahan</button>
            </div>
        </form>

        <div class="card">
            <div class="card-body">
                <h3 class="font-bold text-ink-900">Jam operasional</h3>
                <p class="mt-1 text-sm text-ink-500">Atur jam buka dan tutup untuk setiap hari. Rentang tidak boleh melewati tengah malam.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('owner.fields.operating-hours', [$venue, $field]) }}" class="mt-4 space-y-2">
                    @csrf
                    @method('PUT')
                    @foreach ([0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'] as $day => $dayName)
                        @php($hour = $field->operatingHours->firstWhere('day_of_week', $day))
                        <div class="grid items-center gap-2 rounded-xl border border-ink-200 px-3 py-2 sm:grid-cols-[100px_1fr_1fr_120px]">
                            <p class="text-sm font-semibold text-ink-800">{{ $dayName }}</p>
                            <input type="time" name="hours[{{ $day }}][open_time]" value="{{ old('hours.'.$day.'.open_time', $hour?->open_time ? substr($hour->open_time, 0, 5) : '08:00') }}" class="form-input">
                            <input type="time" name="hours[{{ $day }}][close_time]" value="{{ old('hours.'.$day.'.close_time', $hour?->close_time ? substr($hour->close_time, 0, 5) : '22:00') }}" class="form-input">
                            <label class="flex items-center gap-2 text-xs text-ink-600">
                                <input type="hidden" name="hours[{{ $day }}][is_closed]" value="0">
                                <input type="checkbox" name="hours[{{ $day }}][is_closed]" value="1" @checked($hour?->is_closed) class="rounded border-ink-300 text-brand-600">
                                Tutup
                            </label>
                        </div>
                    @endforeach
                    <div class="flex justify-end">
                        <button type="submit" class="btn-secondary">Simpan jam operasional</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 class="font-bold text-ink-900">Penutupan lapangan</h3>
                <p class="mt-1 text-sm text-ink-500">Penutupan tidak dapat dibuat jika masih ada booking aktif pada rentang tersebut.</p>

                <div class="mt-4 space-y-2">
                    @forelse ($field->closures()->latest('start_at')->get() as $closure)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-ink-200 px-3 py-2 text-sm">
                            <div>
                                <p class="font-medium text-ink-900">{{ $closure->start_at->translatedFormat('d M Y H:i') }} – {{ $closure->end_at->translatedFormat('d M Y H:i') }}</p>
                                @if ($closure->reason) <p class="text-xs text-ink-500">{{ $closure->reason }}</p> @endif
                            </div>
                            <form method="POST" action="{{ route('owner.fields.closures.destroy', [$venue, $field, $closure]) }}" data-confirm="Hapus penutupan ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-ink-500">Belum ada penutupan.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('owner.fields.closures.store', [$venue, $field]) }}" class="mt-4 grid gap-2 sm:grid-cols-4">
                    @csrf
                    <input name="start_at" type="datetime-local" required class="form-input">
                    <input name="end_at" type="datetime-local" required class="form-input">
                    <input name="reason" type="text" class="form-input" placeholder="Alasan (opsional)">
                    <button type="submit" class="btn-secondary">Tambah</button>
                </form>
                @error('start_at') <p class="form-error">{{ $message }}</p> @enderror
                @error('end_at') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 class="font-bold text-ink-900">Foto lapangan</h3>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @forelse ($field->photos as $photo)
                        <div class="relative overflow-hidden rounded-xl border border-ink-200">
                            <img src="{{ $photo->url() }}" alt="{{ $field->name }}" class="aspect-square w-full object-cover">
                            <form method="POST" action="{{ route('owner.fields.photos.destroy', [$venue, $field, $photo]) }}" class="absolute right-1.5 top-1.5" data-confirm="Hapus foto ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-rose-600 px-2 py-1 text-[10px] font-semibold text-white">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="col-span-full text-sm text-ink-500">Belum ada foto.</p>
                    @endforelse
                </div>
                <form method="POST" action="{{ route('owner.fields.photos.store', [$venue, $field]) }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-end">
                    @csrf
                    <input name="photo" type="file" required accept="image/jpeg,image/png,image/webp" class="form-input flex-1">
                    <button type="submit" class="btn-secondary">Unggah foto</button>
                </form>
            </div>
        </div>
    </div>
@endsection
