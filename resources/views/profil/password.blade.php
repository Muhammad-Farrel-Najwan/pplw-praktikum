@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')
    <x-profile-layout>
        <div class="card card-body">
            <div class="border-b border-ink-100 pb-4">
                <h1 class="text-lg font-bold text-ink-900">Ubah Password</h1>
                <p class="text-xs text-ink-500">Pastikan password baru minimal 8 karakter dan mudah Anda ingat.</p>
            </div>

            <form method="POST" action="{{ route('profil.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label" for="password_lama">Password Lama</label>
                    <x-password-input id="password_lama" name="password_lama" autocomplete="current-password" required />
                    @error('password_lama') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="password">Password Baru</label>
                    <x-password-input id="password" name="password" autocomplete="new-password" required />
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                    <x-password-input id="password_confirmation" name="password_confirmation" autocomplete="new-password" required />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary">Simpan Password</button>
                    <a href="{{ route('profil.edit') }}" class="btn-ghost">Batal</a>
                </div>
            </form>
        </div>
    </x-profile-layout>
@endsection
