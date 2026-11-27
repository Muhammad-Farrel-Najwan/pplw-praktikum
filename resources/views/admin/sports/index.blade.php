@extends('layouts.dashboard')

@section('title', 'Kategori Olahraga')
@section('heading', 'Kategori Olahraga')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 card">
            <div class="border-b border-ink-100 px-5 py-4"><h3 class="font-bold text-ink-900">Daftar kategori</h3></div>
            <div class="table-wrap rounded-none border-0 shadow-none">
                <table class="table">
                    <thead><tr><th>Nama</th><th>Slug</th><th>Lapangan</th><th>Aktif</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($sports as $sport)
                            <tr>
                                <td>
                                    <form method="POST" action="{{ route('admin.sports.update', $sport) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input name="name" type="text" value="{{ $sport->name }}" class="form-input py-1.5 text-sm">
                                        <button type="submit" class="btn-ghost px-2 py-1 text-xs">Simpan</button>
                                    </form>
                                </td>
                                <td class="font-mono text-xs text-ink-500">{{ $sport->slug }}</td>
                                <td>{{ $sport->fields_count }}</td>
                                <td>
                                    <span class="badge {{ $sport->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-ink-100 text-ink-600' }}">{{ $sport->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.sports.destroy', $sport) }}" data-confirm="Hapus kategori ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-sm text-ink-500">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-body">
            <h3 class="font-bold text-ink-900">Tambah kategori</h3>
            <form method="POST" action="{{ route('admin.sports.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="form-label" for="name">Nama olahraga</label>
                    <input id="name" name="name" type="text" required class="form-input" placeholder="Contoh: Padel">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full">Tambah</button>
            </form>
        </div>
    </div>
@endsection
