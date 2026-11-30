@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <x-profile-layout>
        <div class="card card-body">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 pb-4">
                <div>
                    <h1 class="text-lg font-bold text-ink-900">Data Pribadi</h1>
                    <p class="text-xs text-ink-500">Kelola informasi akun untuk keperluan pemesanan lapangan.</p>
                </div>
                <a href="{{ route('profil.password.edit') }}" class="btn-ghost border border-ink-200 text-xs">
                    Ubah Password
                </a>
            </div>

            <form method="POST" action="{{ route('profil.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $user->nama) }}" class="form-input" required>
                    @error('nama') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="form-input" required>
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="no_hp">No. HP / WhatsApp</label>
                    <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $user->no_hp) }}" class="form-input">
                    @error('no_hp') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </x-profile-layout>
@endsection
