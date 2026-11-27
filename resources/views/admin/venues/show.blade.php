@extends('layouts.dashboard')

@section('title', 'Detail Venue')
@section('heading', 'Detail Venue')

@section('content')
    <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-xl font-bold tracking-tight text-ink-900">{{ $venue->name }}</h2>
                <span class="badge {{ $venue->status->badgeClasses() }}">{{ $venue->status->label() }}</span>
            </div>
            <p class="mt-1 text-sm text-ink-500">{{ $venue->address }}, {{ $venue->city->name }}, {{ $venue->city->province->name }}</p>
            <p class="mt-1 text-xs text-ink-400">Owner: {{ $venue->owner->name }} · {{ $venue->owner->email }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($venue->status === \App\Enums\VenueStatus::PendingApproval)
                <form method="POST" action="{{ route('admin.venues.approve', $venue) }}">
                    @csrf
                    <button type="submit" class="btn-primary">Setujui & tayangkan</button>
                </form>
            @endif
            @if ($venue->status === \App\Enums\VenueStatus::Published)
                <form method="POST" action="{{ route('admin.venues.suspend', $venue) }}" class="flex items-center gap-2" data-confirm="Suspend venue ini? Booking aktif akan dibatalkan dengan refund 100%.">
                    @csrf
                    <input name="reason" type="text" required class="form-input text-xs" placeholder="Alasan suspend">
                    <button type="submit" class="btn-danger text-xs">Suspend</button>
                </form>
            @endif
            @if ($venue->status === \App\Enums\VenueStatus::Suspended)
                <form method="POST" action="{{ route('admin.venues.activate', $venue) }}">
                    @csrf
                    <button type="submit" class="btn-primary">Aktifkan kembali</button>
                </form>
            @endif
        </div>
    </div>

    @if ($venue->status === \App\Enums\VenueStatus::PendingApproval)
        <form method="POST" action="{{ route('admin.venues.reject', $venue) }}" class="card card-body mb-5 flex flex-col gap-2 sm:flex-row sm:items-end" data-confirm="Tolak venue ini?">
            @csrf
            <div class="flex-1">
                <label class="form-label" for="reject_reason">Alasan penolakan</label>
                <input id="reject_reason" name="reason" type="text" required class="form-input" placeholder="Contoh: alamat belum lengkap">
            </div>
            <button type="submit" class="btn-danger">Tolak venue</button>
        </form>
    @endif

    @if ($venue->rejection_reason)
        <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">Alasan penolakan: {{ $venue->rejection_reason }}</div>
    @endif

    @if ($venue->suspension_reason)
        <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">Alasan suspend: {{ $venue->suspension_reason }}</div>
    @endif

    @if ($pendingChange)
        <div class="mb-5 card">
            <div class="card-body">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-ink-900">Permintaan perubahan venue</h3>
                        <p class="mt-1 text-sm text-ink-500">Diajukan {{ $pendingChange->created_at->translatedFormat('d M Y H:i') }} oleh {{ $pendingChange->requester->name }}.</p>
                    </div>
                    <span class="badge bg-amber-100 text-amber-700">Pending</span>
                </div>

                <div class="mt-4 grid gap-2 rounded-xl bg-ink-50 p-4 text-sm sm:grid-cols-2">
                    @foreach (['name' => 'Nama', 'address' => 'Alamat', 'city_id' => 'Kota', 'latitude' => 'Latitude', 'longitude' => 'Longitude'] as $key => $label)
                        @if (array_key_exists($key, $pendingChange->payload))
                            <div><span class="text-ink-500">{{ $label }}:</span> <strong class="text-ink-900">{{ $pendingChange->payload[$key] }}</strong></div>
                        @endif
                    @endforeach
                    @if (! empty($pendingChange->payload['remove_photo_ids']))
                        <div class="sm:col-span-2 text-ink-600">Menghapus {{ count($pendingChange->payload['remove_photo_ids']) }} foto.</div>
                    @endif
                </div>

                <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                    <form method="POST" action="{{ route('admin.change-requests.approve', $pendingChange) }}">
                        @csrf
                        <button type="submit" class="btn-primary">Setujui perubahan</button>
                    </form>
                    <form method="POST" action="{{ route('admin.change-requests.reject', $pendingChange) }}" class="flex flex-1 items-center gap-2" data-confirm="Tolak perubahan ini?">
                        @csrf
                        <input name="reason" type="text" required class="form-input text-xs" placeholder="Alasan penolakan">
                        <button type="submit" class="btn-danger text-xs">Tolak</button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="border-b border-ink-100 px-5 py-4"><h3 class="font-bold text-ink-900">Lapangan</h3></div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead><tr><th>Nama</th><th>Olahraga</th><th>Harga/jam</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($venue->fields as $field)
                                <tr>
                                    <td class="font-medium text-ink-900">{{ $field->name }}</td>
                                    <td>{{ $field->sport->name }}</td>
                                    <td>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</td>
                                    <td><span class="badge {{ $field->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $field->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-sm text-ink-500">Belum ada lapangan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="border-b border-ink-100 px-5 py-4"><h3 class="font-bold text-ink-900">Riwayat persetujuan</h3></div>
                <div class="card-body space-y-3">
                    @forelse ($venue->approvals as $approval)
                        <div class="rounded-xl border border-ink-200 px-3 py-2.5 text-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-ink-800">{{ $approval->action->label() }}</span>
                                <span class="text-xs text-ink-400">{{ $approval->created_at->translatedFormat('d M Y H:i') }}</span>
                            </div>
                            <p class="mt-1 text-xs text-ink-500">Oleh: {{ $approval->admin?->name ?? 'Owner' }}</p>
                            @if ($approval->reason) <p class="mt-1 text-xs text-ink-500">{{ $approval->reason }}</p> @endif
                        </div>
                    @empty
                        <p class="text-sm text-ink-500">Belum ada riwayat.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 class="font-bold text-ink-900">Foto venue</h3>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    @forelse ($venue->photos as $photo)
                        <div class="relative overflow-hidden rounded-xl border border-ink-200">
                            <img src="{{ $photo->url() }}" alt="{{ $venue->name }}" class="aspect-square w-full object-cover">
                            @if ($photo->status === 'pending') <span class="absolute left-1.5 top-1.5 badge bg-amber-100 text-amber-700">Pending</span> @endif
                        </div>
                    @empty
                        <p class="col-span-2 text-sm text-ink-500">Belum ada foto.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
