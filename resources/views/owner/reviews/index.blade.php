@extends('layouts.dashboard')

@section('title', 'Review')
@section('heading', 'Review Venue')

@section('content')
    <div class="space-y-4">
        @forelse ($reviews as $review)
            <div class="card card-body">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-bold text-ink-900">{{ $review->venue->name }}</p>
                            <span class="badge bg-ink-100 text-ink-600">{{ $review->booking->code }}</span>
                            @if ($review->is_hidden)
                                <span class="badge bg-rose-100 text-rose-700">Disembunyikan Admin</span>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-ink-500">oleh {{ $review->user->name }} · {{ $review->created_at->translatedFormat('d M Y H:i') }}</p>
                    </div>
                    <span class="text-sm font-semibold text-amber-600">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                </div>

                <p class="mt-3 text-sm text-ink-600">{{ $review->comment ?? 'Tanpa komentar.' }}</p>

                @if ($review->hasOwnerReply())
                    <div class="mt-3 rounded-xl bg-ink-50 px-4 py-3">
                        <p class="text-xs font-semibold text-ink-700">Balasan Anda</p>
                        <p class="mt-1 text-sm text-ink-600">{{ $review->owner_reply }}</p>
                        <p class="mt-1 text-xs text-ink-400">{{ $review->owner_replied_at?->translatedFormat('d M Y H:i') }}</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('owner.reviews.reply', $review) }}" class="mt-3 space-y-2">
                        @csrf
                        <textarea name="owner_reply" rows="2" required class="form-input" placeholder="Tulis balasan (satu kali)..."></textarea>
                        @error('owner_reply') <p class="form-error">{{ $message }}</p> @enderror
                        <button type="submit" class="btn-secondary text-xs">Kirim balasan</button>
                    </form>
                @endif
            </div>
        @empty
            <x-empty-state title="Belum ada review" description="Review akan muncul setelah pengguna menyelesaikan booking online." />
        @endforelse
    </div>

    <div class="mt-8">{{ $reviews->links() }}</div>
@endsection
