@extends('layouts.guest')

@section('title', 'Daftar')
@section('subtitle', 'Buat akun untuk mulai booking atau mengelola venue.')

@section('content')
    <h1 class="text-xl font-bold text-ink-900">Buat akun baru</h1>

    <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-ink-100 p-1">
        <a href="{{ route('register', ['role' => 'user']) }}" class="rounded-lg px-3 py-2 text-center text-sm font-semibold {{ $role === 'user' ? 'bg-white text-ink-900 shadow-sm' : 'text-ink-500 hover:text-ink-700' }}">Pengguna</a>
        <a href="{{ route('register', ['role' => 'owner']) }}" class="rounded-lg px-3 py-2 text-center text-sm font-semibold {{ $role === 'owner' ? 'bg-white text-ink-900 shadow-sm' : 'text-ink-500 hover:text-ink-700' }}">Pemilik Venue</a>
    </div>

    @if ($role === 'owner')
        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
            Akun pemilik wajib memverifikasi email dan nomor telepon via OTP sebelum dapat mengajukan publikasi venue.
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">

        <div>
            <label for="name" class="form-label">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="form-input" placeholder="Nama Anda">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="form-input" placeholder="nama@email.com">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="form-label">Nomor telepon {{ $role === 'owner' ? '' : '(opsional)' }}</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" {{ $role === 'owner' ? 'required' : '' }} autocomplete="tel" class="form-input" placeholder="08xxxxxxxxxx">
            @error('phone') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="form-input" placeholder="Minimal 8 karakter">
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
