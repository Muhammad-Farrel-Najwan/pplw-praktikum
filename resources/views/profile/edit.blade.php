@extends('layouts.dashboard')

@section('title', 'Profil')
@section('heading', 'Profil & Verifikasi')

@section('content')
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="card-body">
                    <h2 class="text-lg font-bold text-ink-900">Informasi akun</h2>
                    <p class="mt-1 text-sm text-ink-500">Perubahan email atau nomor telepon memerlukan verifikasi OTP. Nilai lama tetap digunakan sampai verifikasi berhasil.</p>

                    <form method="POST" action="{{ route('profile.update') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                        @csrf
                        @method('PUT')

                        <div class="sm:col-span-2">
                            <label for="name" class="form-label">Nama lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="form-input">
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="form-input">
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="form-label">Nomor telepon</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" class="form-input">
                            @error('phone') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit" class="btn-primary">Simpan perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="text-lg font-bold text-ink-900">Verifikasi kontak</h2>
                    <p class="mt-1 text-sm text-ink-500">Verifikasi email dan telepon wajib untuk Owner agar dapat mengajukan publikasi venue.</p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-xl border border-ink-200 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-ink-900">Email</p>
                                <span class="badge {{ $user->hasVerifiedEmailContact() ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $user->hasVerifiedEmailContact() ? 'Terverifikasi' : 'Belum' }}
                                </span>
                            </div>
                            <p class="mt-1 truncate text-xs text-ink-500">{{ $user->email }}</p>

                            @if (! $user->hasVerifiedEmailContact())
                                <form method="POST" action="{{ route('profile.otp.send') }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="channel" value="email">
                                    <input type="hidden" name="purpose" value="verify">
                                    <button type="submit" class="btn-secondary w-full text-xs">Kirim OTP email</button>
                                </form>
                            @endif
                        </div>

                        <div class="rounded-xl border border-ink-200 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-ink-900">Telepon</p>
                                <span class="badge {{ $user->hasVerifiedPhoneContact() ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $user->hasVerifiedPhoneContact() ? 'Terverifikasi' : 'Belum' }}
                                </span>
                            </div>
                            <p class="mt-1 truncate text-xs text-ink-500">{{ $user->phone ?? 'Belum diisi' }}</p>

                            @if ($user->phone !== null && ! $user->hasVerifiedPhoneContact())
                                <form method="POST" action="{{ route('profile.otp.send') }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="channel" value="phone">
                                    <input type="hidden" name="purpose" value="verify">
                                    <button type="submit" class="btn-secondary w-full text-xs">Kirim OTP telepon</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    @if ($user->isOwner())
                        <div class="mt-4 rounded-xl {{ $user->isOwnerVerified() ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-amber-200 bg-amber-50 text-amber-800' }} px-4 py-3 text-sm">
                            Status Owner: <strong>{{ $user->isOwnerVerified() ? 'Terverifikasi' : 'Belum terverifikasi' }}</strong>.
                            @if (! $user->isOwnerVerified())
                                Verifikasi email dan telepon untuk dapat mengajukan publikasi venue.
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="text-lg font-bold text-ink-900">Verifikasi kode OTP</h2>

                    <div class="mt-4 grid gap-6 md:grid-cols-2">
                        <form method="POST" action="{{ route('profile.otp.verify') }}" class="space-y-3 rounded-xl border border-ink-200 p-4">
                            @csrf
                            <input type="hidden" name="channel" value="email">
                            <input type="hidden" name="purpose" value="verify">
                            <p class="text-sm font-semibold text-ink-900">Kode email</p>
                            <input name="code" type="text" inputmode="numeric" maxlength="6" required class="form-input text-center text-lg tracking-[0.5em]" placeholder="000000">
                            @error('code') <p class="form-error">{{ $message }}</p> @enderror
                            <button type="submit" class="btn-primary w-full text-xs">Verifikasi email</button>
                        </form>

                        <form method="POST" action="{{ route('profile.otp.verify') }}" class="space-y-3 rounded-xl border border-ink-200 p-4">
                            @csrf
                            <input type="hidden" name="channel" value="phone">
                            <input type="hidden" name="purpose" value="verify">
                            <p class="text-sm font-semibold text-ink-900">Kode telepon</p>
                            <input name="code" type="text" inputmode="numeric" maxlength="6" required class="form-input text-center text-lg tracking-[0.5em]" placeholder="000000">
                            @error('code') <p class="form-error">{{ $message }}</p> @enderror
                            <button type="submit" class="btn-primary w-full text-xs">Verifikasi telepon</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="text-lg font-bold text-ink-900">Ubah email / telepon</h2>
                    <p class="mt-1 text-sm text-ink-500">Nilai baru baru akan dipakai setelah kode OTP diverifikasi.</p>

                    <div class="mt-4 grid gap-6 md:grid-cols-2">
                        <form method="POST" action="{{ route('profile.otp.send') }}" class="space-y-3 rounded-xl border border-ink-200 p-4">
                            @csrf
                            <input type="hidden" name="channel" value="email">
                            <input type="hidden" name="purpose" value="change">
                            <p class="text-sm font-semibold text-ink-900">Email baru</p>
                            <input name="pending_value" type="email" required class="form-input" placeholder="email-baru@example.com">
                            <button type="submit" class="btn-secondary w-full text-xs">Kirim OTP ke email baru</button>
                        </form>

                        <form method="POST" action="{{ route('profile.otp.send') }}" class="space-y-3 rounded-xl border border-ink-200 p-4">
                            @csrf
                            <input type="hidden" name="channel" value="phone">
                            <input type="hidden" name="purpose" value="change">
                            <p class="text-sm font-semibold text-ink-900">Nomor telepon baru</p>
                            <input name="pending_value" type="tel" required class="form-input" placeholder="08xxxxxxxxxx">
                            <button type="submit" class="btn-secondary w-full text-xs">Kirim OTP ke nomor baru</button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('profile.otp.verify') }}" class="mt-4 flex flex-col gap-3 rounded-xl border border-ink-200 p-4 sm:flex-row sm:items-end">
                        @csrf
                        <div class="flex-1">
                            <label class="form-label">Kode OTP perubahan</label>
                            <input name="code" type="text" inputmode="numeric" maxlength="6" required class="form-input" placeholder="000000">
                        </div>
                        <div>
                            <label class="form-label">Kanal</label>
                            <select name="channel" class="form-input">
                                <option value="email">Email</option>
                                <option value="phone">Telepon</option>
                            </select>
                        </div>
                        <input type="hidden" name="purpose" value="change">
                        <button type="submit" class="btn-primary">Verifikasi perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-body">
                    <h2 class="text-lg font-bold text-ink-900">Ganti password</h2>
                    <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="current_password" class="form-label">Password saat ini</label>
                            <input id="current_password" name="current_password" type="password" required class="form-input">
                            @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new_password" class="form-label">Password baru</label>
                            <input id="new_password" name="password" type="password" required class="form-input">
                            @error('password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new_password_confirmation" class="form-label">Konfirmasi password baru</label>
                            <input id="new_password_confirmation" name="password_confirmation" type="password" required class="form-input">
                        </div>
                        <button type="submit" class="btn-primary w-full">Perbarui password</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="text-lg font-bold text-ink-900">Riwayat verifikasi</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($verifications as $verification)
                            <div class="rounded-xl border border-ink-200 px-3 py-2.5 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-ink-800">{{ $verification->channel->label() }} · {{ $verification->purpose->label() }}</span>
                                    <span class="badge {{ $verification->isConsumed() ? 'bg-emerald-100 text-emerald-700' : ($verification->isExpired() ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $verification->isConsumed() ? 'Selesai' : ($verification->isExpired() ? 'Kedaluwarsa' : 'Aktif') }}
                                    </span>
                                </div>
                                <p class="mt-1 truncate text-ink-500">{{ $verification->destination }}</p>
                                <p class="text-ink-400">{{ $verification->created_at->translatedFormat('d M Y H:i') }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-ink-500">Belum ada riwayat verifikasi.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
