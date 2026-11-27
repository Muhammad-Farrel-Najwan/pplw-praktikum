@extends('layouts.dashboard')

@section('heading', 'Wilayah')
@section('title', 'Kelola Wilayah')

@section('content')
    <div class="grid gap-5 lg:grid-cols-3">
        <div class="card card-body">
            <h2 class="text-base font-bold text-ink-900">Tambah provinsi</h2>
            <form method="POST" action="{{ route('admin.wilayah.provinsi') }}" class="mt-4 flex gap-2">
                @csrf
                <input type="text" name="nama" class="form-input" placeholder="Nama provinsi" required>
                <button type="submit" class="btn-primary">Tambah</button>
            </form>
        </div>
        <div class="card card-body">
            <h2 class="text-base font-bold text-ink-900">Tambah kota</h2>
            <form method="POST" action="{{ route('admin.wilayah.kota') }}" class="mt-4 space-y-2">
                @csrf
                <select name="provinsi_id" class="form-input" required>
                    <option value="">Pilih provinsi</option>
                    @foreach ($provinsi as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <input type="text" name="nama" class="form-input" placeholder="Nama kota" required>
                    <button type="submit" class="btn-primary">Tambah</button>
                </div>
            </form>
        </div>
        <div class="card card-body">
            <h2 class="text-base font-bold text-ink-900">Tambah kecamatan</h2>
            <form method="POST" action="{{ route('admin.wilayah.kecamatan') }}" class="mt-4 space-y-2">
                @csrf
                <select name="kota_id" class="form-input" required>
                    <option value="">Pilih kota</option>
                    @foreach ($semuaKota as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }} ({{ $item->provinsi?->nama }})</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <input type="text" name="nama" class="form-input" placeholder="Nama kecamatan" required>
                    <button type="submit" class="btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-6 card-body">
        <h2 class="text-base font-bold text-ink-900">Data wilayah</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($provinsi as $item)
                <div class="rounded-xl border border-ink-200 p-3">
                    <p class="font-bold text-ink-900">{{ $item->nama }}</p>
                    @foreach ($item->kota as $kota)
                        <div class="mt-2 pl-3 text-sm text-ink-600">
                            <p class="font-semibold">{{ $kota->nama }}</p>
                            <p class="text-xs text-ink-400">{{ $kota->kecamatan->pluck('nama')->join(', ') ?: '-' }}</p>
                        </div>
                    @endforeach
                </div>
            @empty
                <p class="text-sm text-ink-500">Belum ada data wilayah.</p>
            @endforelse
        </div>
    </div>
@endsection
