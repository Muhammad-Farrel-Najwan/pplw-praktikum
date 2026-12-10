@extends('layouts.dashboard')

@section('heading', 'Jenis Lapangan')
@section('title', 'Jenis Lapangan')

@section('content')
    <div class="grid gap-5 lg:grid-cols-3">
        <div class="card card-body lg:col-span-1">
            <h2 class="text-base font-bold text-ink-900">Tambah jenis</h2>
            <form method="POST" action="{{ route('admin.jenis.store') }}" class="mt-4 flex gap-2">
                @csrf
                <input type="text" name="nama" value="{{ old('nama') }}" class="form-input" placeholder="Contoh: Futsal" required>
                <button type="submit" class="btn-primary">Tambah</button>
            </form>
            @error('nama') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="card card-body lg:col-span-2">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="text-base font-bold text-ink-900">Daftar jenis lapangan</h2>
                <form method="GET" action="{{ route('admin.jenis.index') }}" class="flex items-end gap-2">
                    <div>
                        <label class="form-label" for="q">Cari nama</label>
                        <input id="q" name="q" type="search" value="{{ $q }}" class="form-input py-1.5 text-sm" placeholder="Contoh: futsal">
                    </div>
                    <button type="submit" class="btn-secondary py-1.5 text-xs">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.jenis.index') }}" class="py-1.5 text-xs font-semibold text-ink-500">Reset</a>
                    @endif
                </form>
            </div>
            <div class="mt-4 space-y-2">
                @forelse ($jenis as $item)
                    <div class="flex items-center gap-2 rounded-xl border border-ink-200 p-2">
                        <form method="POST" action="{{ route('admin.jenis.update', $item) }}" class="flex flex-1 gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="nama" value="{{ $item->nama }}" class="form-input py-1.5 text-sm" required>
                            <button type="submit" class="btn-secondary py-1.5 text-xs">Simpan</button>
                        </form>
                        <span class="text-xs text-ink-400">{{ $item->lapangan_count }} lapangan</span>
                        <form method="POST" action="{{ route('admin.jenis.destroy', $item) }}" data-confirm="Hapus jenis ini?">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-ink-500">Belum ada jenis lapangan{{ $q !== '' ? ' yang cocok dengan "'.$q.'"' : '' }}.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $jenis->links() }}</div>
        </div>
    </div>
@endsection
