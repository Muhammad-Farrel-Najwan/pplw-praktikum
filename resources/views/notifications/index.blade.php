@extends('layouts.dashboard')

@section('title', 'Notifikasi')
@section('heading', 'Notifikasi')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <p class="text-sm text-ink-500">Notifikasi email dan in-app untuk aktivitas akun Anda.</p>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn-secondary text-xs">Tandai semua dibaca</button>
        </form>
    </div>

    <div class="space-y-3">
        @forelse ($notifications as $notification)
            <div class="card {{ $notification->read_at === null ? 'border-brand-200' : '' }}">
                <div class="card-body">
                    <div class="flex items-start gap-4">
                        <span class="mt-1 grid h-9 w-9 shrink-0 place-items-center rounded-full {{ $notification->read_at === null ? 'bg-brand-100 text-brand-700' : 'bg-ink-100 text-ink-400' }}">
                            {{ $notification->read_at === null ? '!' : '✓' }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-ink-900">{{ $notification->data['title'] ?? 'Notifikasi' }}</p>
                                @if ($notification->read_at === null)
                                    <span class="badge bg-brand-100 text-brand-700">Baru</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-ink-600">{{ $notification->data['message'] ?? '' }}</p>
                            <p class="mt-2 text-xs text-ink-400">{{ $notification->created_at->translatedFormat('d M Y H:i') }}</p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-2">
                            @if (! empty($notification->data['action_url']))
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" class="btn-secondary text-xs">{{ $notification->data['action_label'] ?? 'Buka' }}</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada notifikasi" description="Notifikasi booking, pembayaran, dan refund akan muncul di sini." />
        @endforelse
    </div>

    <div class="mt-8">{{ $notifications->links() }}</div>
@endsection
