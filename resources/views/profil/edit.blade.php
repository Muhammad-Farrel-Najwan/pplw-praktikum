@extends('layouts.dashboard')

@section('heading', 'Profil')
@section('title', 'Profil')

@section('content')
    <div class="mx-auto max-w-3xl space-y-5">
        <div class="card card-body">
            <h2 class="text-base font-bold text-ink-900">Data pribadi</h2>
            <form method="POST" action="{{ route('profil.update') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="form-label" for="nama">Nama</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $pengguna->nama) }}" class="form-input" required>
                    @error('nama') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $pengguna->email) }}" class="form-input" required>
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="no_hp">No. HP</label>
                    <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $pengguna->no_hp) }}" class="form-input">
                    @error('no_hp') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary">Simpan profil</button>
            </form>
        </div>

        <div class="card card-body">
            <h2 class="text-base font-bold text-ink-900">Ubah password</h2>
            <form method="POST" action="{{ route('profil.password') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="form-label" for="password_lama">Password lama</label>
                    <input id="password_lama" name="password_lama" type="password" class="form-input" required>
                    @error('password_lama') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="password">Password baru</label>
                    <input id="password" name="password" type="password" class="form-input" required>
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label" for="password_confirmation">Konfirmasi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-input" required>
                </div>
                <button type="submit" class="btn-primary">Ubah password</button>
            </form>
        </div>
    </div>
@endsection
