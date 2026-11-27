@extends('layouts.dashboard')

@section('heading', 'Jam Operasional')
@section('title', 'Jam Operasional')

@section('content')
    <x-page-header title="Jam operasional venue" description="Jam berlaku untuk semua lapangan di venue tersebut.">
        <form method="GET" action="{{ route('owner.jadwal.index') }}">
            <select name="venue_id" class="form-input w-56" onchange="this.form.submit()">
                @forelse ($venue as $item)
                    <option value="{{ $item->id }}" @selected($venueId === $item->id)>{{ $item->nama }}</option>
                @empty
                    <option value="">Belum ada venue</option>
                @endforelse
            </select>
        </form>
    </x-page-header>

    @if ($venueId === null)
        <x-empty-state title="Belum ada venue" description="Tambahkan venue terlebih dahulu untuk mengatur jam operasional." />
    @else
        <div class="card card-body">
            <form method="POST" action="{{ route('owner.jadwal.update', $venueId) }}" class="space-y-3">
                @csrf @method('PUT')
                @foreach ($hari as $nomor => $namaHari)
                    @php($jadwalHari = $jadwal->get($nomor))
                    <div class="grid items-center gap-3 rounded-xl border border-ink-200 p-3 sm:grid-cols-[1fr_7rem_7rem_7rem]">
                        <div>
                            <p class="font-semibold text-ink-900">{{ $namaHari }}</p>
                            <label class="mt-1 flex items-center gap-2 text-xs text-ink-500">
                                <input type="checkbox" name="tutup[{{ $nomor }}]" value="1" class="text-brand-600" @checked($jadwalHari?->tutup)>
                                Tutup
                            </label>
                        </div>
                        <div>
                            <label class="form-label text-xs" for="buka-{{ $nomor }}">Buka</label>
                            <input id="buka-{{ $nomor }}" type="time" name="jam_buka[{{ $nomor }}]" value="{{ old('jam_buka.'.$nomor, $jadwalHari?->jam_buka ? substr($jadwalHari->jam_buka, 0, 5) : '08:00') }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label text-xs" for="tutup-{{ $nomor }}">Tutup</label>
                            <input id="tutup-{{ $nomor }}" type="time" name="jam_tutup[{{ $nomor }}]" value="{{ old('jam_tutup.'.$nomor, $jadwalHari?->jam_tutup ? substr($jadwalHari->jam_tutup, 0, 5) : '22:00') }}" class="form-input" required>
                        </div>
                        <p class="text-xs text-ink-400">Setiap minggu</p>
                    </div>
                @endforeach
                <button type="submit" class="btn-primary">Simpan jadwal</button>
            </form>
        </div>
    @endif
@endsection
