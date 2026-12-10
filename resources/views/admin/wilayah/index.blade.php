@extends('layouts.dashboard')

@section('heading', 'Wilayah')
@section('title', 'Kelola Wilayah')

@section('content')
    <x-page-header title="Master wilayah" description="Referensi provinsi, kota/kabupaten, dan kecamatan untuk venue." />

    <form method="GET" action="{{ route('admin.wilayah.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="form-label" for="q">Cari wilayah</label>
            <input id="q" name="q" type="search" value="{{ $q }}" class="form-input w-72" placeholder="Nama provinsi, kota, atau kecamatan">
        </div>
        <button type="submit" class="btn-secondary">Cari</button>
        @if ($q !== '')
            <a href="{{ route('admin.wilayah.index') }}" class="py-2 text-sm font-semibold text-ink-500">Reset</a>
        @endif
    </form>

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
                    @foreach ($semuaProvinsi as $item)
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
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-ink-900">Provinsi</h2>
            <p class="text-xs text-ink-400">{{ $provinsi->total() }} provinsi</p>
        </div>
        <div class="mt-4 table-wrap">
            <table class="table">
                <thead><tr><th>Nama</th><th>Kota/Kabupaten</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($provinsi as $item)
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('admin.wilayah.provinsi.update', $item) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="nama" value="{{ $item->nama }}" class="form-input py-1 text-sm" required>
                                    <button type="submit" class="text-xs font-semibold text-brand-600">Simpan</button>
                                </form>
                            </td>
                            <td class="text-sm text-ink-500">{{ $item->kota_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.wilayah.provinsi.destroy', $item) }}" data-confirm="Hapus provinsi ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-8 text-center text-sm text-ink-500">Tidak ada provinsi{{ $q !== '' ? ' yang cocok dengan "'.$q.'"' : '' }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $provinsi->links() }}</div>
    </div>

    <div class="card mt-6 card-body">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-ink-900">Kota / Kabupaten</h2>
            <p class="text-xs text-ink-400">{{ $kota->total() }} kota/kabupaten</p>
        </div>
        <div class="mt-4 table-wrap">
            <table class="table">
                <thead><tr><th>Nama</th><th>Provinsi</th><th>Kecamatan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($kota as $item)
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('admin.wilayah.kota.update', $item) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="nama" value="{{ $item->nama }}" class="form-input py-1 text-sm" required>
                                    <button type="submit" class="text-xs font-semibold text-brand-600">Simpan</button>
                                </form>
                            </td>
                            <td class="text-sm text-ink-500">{{ $item->provinsi?->nama ?? '-' }}</td>
                            <td class="text-sm text-ink-500">{{ $item->kecamatan_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.wilayah.kota.destroy', $item) }}" data-confirm="Hapus kota ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-sm text-ink-500">Tidak ada kota{{ $q !== '' ? ' yang cocok dengan "'.$q.'"' : '' }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $kota->links() }}</div>
    </div>

    <div class="card mt-6 card-body">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-ink-900">Kecamatan</h2>
            <p class="text-xs text-ink-400">{{ $kecamatan->total() }} kecamatan</p>
        </div>
        <div class="mt-4 table-wrap">
            <table class="table">
                <thead><tr><th>Nama</th><th>Kota/Kabupaten</th><th>Provinsi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($kecamatan as $item)
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('admin.wilayah.kecamatan.update', $item) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="nama" value="{{ $item->nama }}" class="form-input py-1 text-sm" required>
                                    <button type="submit" class="text-xs font-semibold text-brand-600">Simpan</button>
                                </form>
                            </td>
                            <td class="text-sm text-ink-500">{{ $item->kota?->nama ?? '-' }}</td>
                            <td class="text-sm text-ink-500">{{ $item->kota?->provinsi?->nama ?? '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.wilayah.kecamatan.destroy', $item) }}" data-confirm="Hapus kecamatan ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-sm text-ink-500">Tidak ada kecamatan{{ $q !== '' ? ' yang cocok dengan "'.$q.'"' : '' }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $kecamatan->links() }}</div>
    </div>
@endsection
