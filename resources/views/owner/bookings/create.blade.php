@extends('layouts.dashboard')

@section('title', 'Booking Offline')
@section('heading', 'Buat Booking Offline')

@section('content')
    <div class="mx-auto max-w-2xl">
        <form method="POST" action="{{ route('owner.bookings.store') }}" class="card card-body space-y-5">
            @csrf

            <div class="rounded-xl bg-ink-50 px-4 py-3 text-sm text-ink-600">
                Booking offline langsung berstatus Confirmed, tanpa pembayaran, komisi, refund, atau review. Slot langsung tidak tersedia bagi pengguna.
            </div>

            <div>
                <label for="field_id" class="form-label">Lapangan</label>
                <select id="field_id" name="field_id" required class="form-input">
                    <option value="">Pilih lapangan</option>
                    @foreach ($venues as $venue)
                        <optgroup label="{{ $venue->name }}">
                            @foreach ($venue->activeFields as $field)
                                <option value="{{ $field->id }}" @selected(old('field_id') == $field->id)>{{ $field->name }} — {{ $field->sport->name }} (Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam)</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('field_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="customer_name" class="form-label">Nama pelanggan</label>
                    <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" required class="form-input" placeholder="Nama walk-in / pelanggan">
                    @error('customer_name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="customer_phone" class="form-label">Nomor telepon (opsional)</label>
                    <input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone') }}" class="form-input" placeholder="08xxxxxxxxxx">
                    @error('customer_phone') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="start_at" class="form-label">Tanggal</label>
                    <input id="start_at" name="start_at" type="date" value="{{ old('start_at') }}" required min="{{ now()->toDateString() }}" max="{{ now()->addDays(30)->toDateString() }}" class="form-input">
                    @error('start_at') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="start_time" class="form-label">Jam mulai</label>
                    <input id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" required step="3600" class="form-input">
                    @error('start_time') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="duration_hours" class="form-label">Durasi (jam)</label>
                    <select id="duration_hours" name="duration_hours" required class="form-input">
                        @for ($hour = 1; $hour <= 12; $hour++)
                            <option value="{{ $hour }}" @selected((int) old('duration_hours', 1) === $hour)>{{ $hour }} jam</option>
                        @endfor
                    </select>
                    @error('duration_hours') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="notes" class="form-label">Catatan (opsional)</label>
                    <input id="notes" name="notes" type="text" value="{{ old('notes') }}" class="form-input" placeholder="Contoh: bayar di tempat">
                    @error('notes') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-ink-100 pt-4">
                <a href="{{ route('owner.bookings.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Buat booking</button>
            </div>
        </form>
    </div>
@endsection
