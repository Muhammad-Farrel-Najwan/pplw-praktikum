@extends('layouts.dashboard')

@section('title', 'Refund')
@section('heading', 'Refund & Antrean Manual')

@section('content')
    <form method="GET" class="card card-body mb-5 flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="sm:w-56">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-input">
                <option value="">Semua</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected($status === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('admin.refunds.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="space-y-4">
        @forelse ($refunds as $refund)
            <div class="card card-body">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-mono text-sm font-semibold text-ink-900">{{ $refund->refund_key }}</p>
                            <span class="badge {{ $refund->status->badgeClasses() }}">{{ $refund->status->label() }}</span>
                        </div>
                        <p class="mt-1 text-sm text-ink-500">{{ $refund->booking->code }} · {{ $refund->booking->field->venue->name }} · {{ $refund->booking->user?->name ?? 'Offline' }}</p>
                        <p class="mt-1 text-sm font-semibold text-ink-900">Rp {{ number_format($refund->amount, 0, ',', '.') }} <span class="text-xs font-normal text-ink-500">· {{ $refund->trigger->label() }}</span></p>
                        <p class="mt-1 text-xs text-ink-400">{{ $refund->reason }}</p>
                    </div>

                    <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                        @if ($refund->status !== \App\Enums\RefundStatus::Success)
                            <form method="POST" action="{{ route('admin.refunds.retry', $refund) }}">
                                @csrf
                                <button type="submit" class="btn-secondary text-xs">Proses ulang</button>
                            </form>
                        @endif
                        @if ($refund->status === \App\Enums\RefundStatus::Failed)
                            <form method="POST" action="{{ route('admin.refunds.manual-success', $refund) }}" class="flex items-center gap-2">
                                @csrf
                                <input name="note" type="text" required class="form-input text-xs" placeholder="Catatan manual">
                                <button type="submit" class="btn-primary text-xs">Tandai berhasil</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state title="Tidak ada refund" description="Refund dari pembatalan akan muncul di sini." />
        @endforelse
    </div>

    <div class="mt-8">{{ $refunds->links() }}</div>
@endsection
