@extends('layouts.dashboard')

@section('title', 'Permintaan Perubahan')
@section('heading', 'Permintaan Perubahan Venue')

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
        <a href="{{ route('admin.change-requests.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="space-y-4">
        @forelse ($changeRequests as $changeRequest)
            <div class="card card-body">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.venues.show', $changeRequest->venue) }}" class="font-bold text-ink-900 hover:text-brand-600">{{ $changeRequest->venue->name }}</a>
                            <span class="badge {{ $changeRequest->status->badgeClasses() }}">{{ $changeRequest->status->label() }}</span>
                        </div>
                        <p class="mt-1 text-xs text-ink-500">Diajukan {{ $changeRequest->created_at->translatedFormat('d M Y H:i') }} oleh {{ $changeRequest->requester->name }}</p>

                        <div class="mt-3 flex flex-wrap gap-2 text-xs">
                            @foreach (['name' => 'Nama', 'address' => 'Alamat', 'city_id' => 'Kota', 'latitude' => 'Lat', 'longitude' => 'Lng'] as $key => $label)
                                @if (array_key_exists($key, $changeRequest->payload))
                                    <span class="rounded-lg bg-ink-100 px-2 py-1 text-ink-600">{{ $label }}: {{ $changeRequest->payload[$key] }}</span>
                                @endif
                            @endforeach
                            @if (! empty($changeRequest->payload['remove_photo_ids']))
                                <span class="rounded-lg bg-rose-100 px-2 py-1 text-rose-700">Hapus {{ count($changeRequest->payload['remove_photo_ids']) }} foto</span>
                            @endif
                        </div>
                    </div>

                    @if ($changeRequest->status === \App\Enums\ChangeRequestStatus::Pending)
                        <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                            <form method="POST" action="{{ route('admin.change-requests.approve', $changeRequest) }}">
                                @csrf
                                <button type="submit" class="btn-primary text-xs">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('admin.change-requests.reject', $changeRequest) }}" class="flex items-center gap-2" data-confirm="Tolak perubahan ini?">
                                @csrf
                                <input name="reason" type="text" required class="form-input text-xs" placeholder="Alasan">
                                <button type="submit" class="btn-danger text-xs">Tolak</button>
                            </form>
                        </div>
                    @else
                        <div class="text-xs text-ink-500">
                            Direview oleh {{ $changeRequest->reviewer?->name ?? '-' }}<br>
                            {{ $changeRequest->reviewed_at?->translatedFormat('d M Y H:i') }}
                            @if ($changeRequest->reason) <br>Alasan: {{ $changeRequest->reason }} @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <x-empty-state title="Tidak ada permintaan perubahan" description="Permintaan perubahan nama, alamat, lokasi, atau foto venue akan muncul di sini." />
        @endforelse
    </div>

    <div class="mt-8">{{ $changeRequests->links() }}</div>
@endsection
