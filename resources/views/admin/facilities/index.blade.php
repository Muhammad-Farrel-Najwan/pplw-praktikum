@extends('layouts.dashboard')

@section('title', 'Fasilitas')
@section('heading', 'Fasilitas')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 card">
            <div class="border-b border-ink-100 px-5 py-4"><h3 class="font-bold text-ink-900">Daftar fasilitas</h3></div>
            <div class="table-wrap rounded-none border-0 shadow-none">
                <table class="table">
                    <thead><tr><th>Nama</th><th>Digunakan</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($facilities as $facility)
                            <tr>
                                <td>
                                    <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input name="name" type="text" value="{{ $facility->name }}" class="form-input py-1.5 text-sm">
                                        <button type="submit" class="btn-ghost px-2 py-1 text-xs">Simpan</button>
                                    </form>
                                </td>
                                <td>{{ $facility->fields_count }} lapangan</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" data-confirm="Hapus fasilitas ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-8 text-center text-sm text-ink-500">Belum ada fasilitas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-body">
            <h3 class="font-bold text-ink-900">Tambah fasilitas</h3>
            <form method="POST" action="{{ route('admin.facilities.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="form-label" for="name">Nama fasilitas</label>
                    <input id="name" name="name" type="text" required class="form-input" placeholder="Contoh: Parkir">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full">Tambah</button>
            </form>
        </div>
    </div>
@endsection
