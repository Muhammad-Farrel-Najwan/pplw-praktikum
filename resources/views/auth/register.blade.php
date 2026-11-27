@extends('layouts.guest')

@section('title', 'Daftar')
@section('subtitle', 'Buat akun untuk mulai booking atau mengelola venue.')

@section('content')
    <h1 class="text-xl font-bold text-ink-900">Buat akun baru</h1>

    <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="role" class="form-label">Daftar sebagai</label>
            <select id="role" name="role" class="form-input" required>
                <option value="user" @selected(old('role', request('role', 'user')) === 'user')>Pengguna</option>
                <option value="pemilik" @selected(old('role') === 'pemilik')>Pemilik Venue</option>
            </select>
            @error('role') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="nama" class="form-label">Nama lengkap</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required autofocus autocomplete="name" class="form-input" placeholder="Nama Anda">
            @error('nama') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="form-input" placeholder="nama@email.com">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="no_hp" class="form-label">Nomor telepon (opsional)</label>
            <input id="no_hp" name="no_hp" type="tel" value="{{ old('no_hp') }}" autocomplete="tel" class="form-input" placeholder="08xxxxxxxxxx">
            @error('no_hp') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="form-input" placeholder="Minimal 6 karakter">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="form-input" placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn-primary w-full">Daftar</button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Masuk</a>
    </p>
@endsection
