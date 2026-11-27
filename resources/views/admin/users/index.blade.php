@extends('layouts.dashboard')

@section('title', 'Pengguna')
@section('heading', 'Pengguna & Owner')

@section('content')
    <form method="GET" class="card card-body mb-5 grid gap-3 sm:grid-cols-4">
        <div class="sm:col-span-2">
            <label class="form-label" for="q">Cari</label>
            <input id="q" name="q" type="text" value="{{ $search }}" class="form-input" placeholder="Nama atau email">
        </div>
        <div>
            <label class="form-label" for="role">Role</label>
            <select id="role" name="role" class="form-input">
                <option value="">Semua</option>
                @foreach ($roles as $roleOption)
                    <option value="{{ $roleOption->value }}" @selected($role === $roleOption->value)>{{ $roleOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="space-y-4">
        @forelse ($users as $user)
            <div class="card card-body">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-bold text-ink-900">{{ $user->name }}</p>
                            <span class="badge {{ $user->role->badgeClasses() }}">{{ $user->role->label() }}</span>
                            @if ($user->isSuspended())
                                <span class="badge bg-rose-100 text-rose-700">Disuspend</span>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-ink-500">{{ $user->email }} · {{ $user->phone ?? 'tanpa telepon' }}</p>
                        <div class="mt-2 flex flex-wrap gap-3 text-xs text-ink-500">
                            @if ($user->isOwner())
                                <span>{{ $user->venues_count }} venue</span>
                                <span class="badge {{ $user->isOwnerVerified() ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $user->isOwnerVerified() ? 'Owner verified' : 'Owner unverified' }}</span>
                            @endif
                            <span>{{ $user->bookings_count }} booking</span>
                            <span>Bergabung {{ $user->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                        @if ($user->suspension_reason)
                            <p class="mt-2 rounded-lg bg-rose-50 px-3 py-2 text-xs text-rose-700">Alasan suspend: {{ $user->suspension_reason }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($user->isSuspended())
                            <form method="POST" action="{{ route('admin.users.activate', $user) }}">
                                @csrf
                                <button type="submit" class="btn-primary text-xs">Aktifkan</button>
                            </form>
                        @elseif (! $user->isAdmin())
                            <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="flex items-center gap-2" data-confirm="Suspend akun ini? Booking aktif terkait akan dibatalkan.">
                                @csrf
                                <input name="reason" type="text" required class="form-input text-xs" placeholder="Alasan suspend">
                                <button type="submit" class="btn-danger text-xs">Suspend</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state title="Tidak ada pengguna" description="Belum ada akun yang cocok dengan filter." />
        @endforelse
    </div>

    <div class="mt-8">{{ $users->links() }}</div>
@endsection
