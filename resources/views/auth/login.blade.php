@extends('layouts.guest')

@section('title', 'Masuk')
@section('subtitle', 'Masuk untuk mengelola booking dan venue Anda.')

@section('content')
    <h1 class="text-xl font-bold text-ink-900">Masuk ke akun</h1>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-input" placeholder="nama@email.com">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="form-label">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Lupa password?</a>
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="form-input" placeholder="••••••••">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-ink-600">
            <input type="checkbox" name="remember" value="1" class="rounded border-ink-300 text-brand-600 focus:ring-brand-500">
            Ingat saya
        </label>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-700">Daftar sekarang</a>
    </p>

    <div class="mt-6 rounded-xl bg-ink-50 p-3 text-xs text-ink-500">
        <p class="font-semibold text-ink-700">Akun demo</p>
        <p class="mt-1">Admin: admin@bookarena.test / password</p>
        <p>Owner: owner@bookarena.test / password</p>
        <p>User: user@bookarena.test / password</p>
    </div>
@endsection
