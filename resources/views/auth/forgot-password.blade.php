@extends('layouts.guest')

@section('title', 'Lupa Password')
@section('subtitle', 'Masukkan email untuk menerima tautan reset password.')

@section('content')
    <h1 class="text-xl font-bold text-ink-900">Lupa password</h1>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="form-input" placeholder="nama@email.com">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Kirim tautan reset</button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-500">
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Kembali ke halaman masuk</a>
    </p>
@endsection
