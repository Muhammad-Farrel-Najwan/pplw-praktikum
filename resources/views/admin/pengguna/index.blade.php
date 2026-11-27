@extends('layouts.dashboard')

@section('heading', 'Pengguna')
@section('title', 'Kelola Pengguna')

@section('content')
    <x-page-header title="Pengguna" description="Kelola peran akun: user, pemilik, dan admin." />

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Role</th><th>Bergabung</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($pengguna as $item)
                    <tr>
                        <td class="font-semibold text-ink-900">{{ $item->nama }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->no_hp ?: '-' }}</td>
                        <td><x-status-badge :status="$item->peran?->nama" /></td>
                        <td>{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.pengguna.role', $item) }}" class="flex items-center gap-2">
                                @csrf @method('PUT')
                                <select name="role_id" class="form-input w-32 py-1.5 text-xs">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected($role->id === $item->role_id)>{{ $role->nama }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="text-xs font-semibold text-brand-600">Ubah</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-sm text-ink-500">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $pengguna->links() }}</div>
@endsection
