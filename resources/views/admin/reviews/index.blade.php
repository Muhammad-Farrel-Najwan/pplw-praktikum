@extends('layouts.dashboard')

@section('title', 'Moderasi Review')
@section('heading', 'Moderasi Review')

@section('content')
    <div class="space-y-4">
        @forelse ($reviews as $review)
            <div class="card card-body">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-bold text-ink-900">{{ $review->venue->name }}</p>
                            <span class="badge bg-ink-100 text-ink-600">{{ $review->booking->code }}</span>
                            @if ($review->is_hidden)
                                <span class="badge bg-rose-100 text-rose-700">Disembunyikan</span>
                            @endif
                            <span class="text-sm font-semibold text-amber-600">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        </div>
                        <p class="mt-1 text-xs text-ink-500">oleh {{ $review->user->name }} · {{ $review->created_at->translatedFormat('d M Y H:i') }}</p>
                        <p class="mt-2 text-sm text-ink-600">{{ $review->comment ?? 'Tanpa komentar.' }}</p>
                        @if ($review->owner_reply)
                            <p class="mt-2 rounded-lg bg-ink-50 px-3 py-2 text-xs text-ink-600">Balasan owner: {{ $review->owner_reply }}</p>
                        @endif
                        @if ($review->hidden_reason)
                            <p class="mt-2 rounded-lg bg-rose-50 px-3 py-2 text-xs text-rose-700">Alasan sembunyi: {{ $review->hidden_reason }}</p>
                        @endif
                    </div>

                    <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                        @if ($review->is_hidden)
                            <form method="POST" action="{{ route('admin.reviews.unhide', $review) }}">
                                @csrf
                                <button type="submit" class="btn-secondary text-xs">Tampilkan</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.reviews.hide', $review) }}" class="flex items-center gap-2" data-confirm="Sembunyikan review ini?">
                                @csrf
                                <input name="reason" type="text" required class="form-input text-xs" placeholder="Alasan">
                                <button type="submit" class="btn-danger text-xs">Sembunyikan</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada review" description="Review pengguna akan muncul di sini." />
        @endforelse
    </div>

    <div class="mt-8">{{ $reviews->links() }}</div>
@endsection
