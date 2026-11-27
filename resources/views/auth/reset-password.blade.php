@extends('layouts.guest')

@section('title', 'Reset Password')
@section('subtitle', 'Buat password baru untuk akun Anda.')

@section('content')
    <h1 class="text-xl font-bold text-ink-900">Reset password</h1>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="form-input">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password baru</label>
            <input id="password" name="password" type="password" required class="form-input" placeholder="Minimal 6 karakter">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="form-input">
        </div>

        <button type="submit" class="btn-primary w-full">Simpan password baru</button>
    </form>
@endsection
