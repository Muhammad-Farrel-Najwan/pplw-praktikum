@extends('layouts.dashboard')

@section('title', $venue->name)
@section('heading', 'Kelola Venue')

@section('content')
    <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-xl font-bold tracking-tight text-ink-900">{{ $venue->name }}</h2>
                <span class="badge {{ $venue->status->badgeClasses() }}">{{ $venue->status->label() }}</span>
            </div>
            <p class="mt-1 text-sm text-ink-500">{{ $venue->address }}, {{ $venue->city->name }}, {{ $venue->city->province->name }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('owner.venues.edit', $venue) }}" class="btn-secondary">Edit venue</a>
            <a href="{{ route('owner.fields.create', $venue) }}" class="btn-secondary">Tambah lapangan</a>
            <a href="{{ route('venues.show', $venue) }}" target="_blank" class="btn-ghost">Lihat publik</a>
            @if (in_array($venue->status, [\App\Enums\VenueStatus::Draft, \App\Enums\VenueStatus::Rejected], true))
                <form method="POST" action="{{ route('owner.venues.submit', $venue) }}">
                    @csrf
                    <button type="submit" class="btn-primary">Ajukan publikasi</button>
                </form>
            @endif
        </div>
    </div>

    @if ($venue->rejection_reason)
        <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Venue ditolak</p>
            <p class="mt-1">{{ $venue->rejection_reason }}</p>
        </div>
    @endif

    @if ($pendingChange)
        <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <p class="font-semibold">Permintaan perubahan menunggu persetujuan Admin</p>
            <p class="mt-1">Diajukan {{ $pendingChange->created_at->translatedFormat('d M Y H:i') }}. Data lama tetap tampil sampai disetujui.</p>
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                    <h3 class="font-bold text-ink-900">Lapangan</h3>
                    <a href="{{ route('owner.fields.create', $venue) }}" class="text-xs font-semibold text-brand-600">Tambah lapangan</a>
                </div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead>
                            <tr><th>Nama</th><th>Olahraga</th><th>Harga/jam</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($venue->fields as $field)
                                <tr>
                                    <td class="font-medium text-ink-900">{{ $field->name }}</td>
                                    <td>{{ $field->sport->name }}</td>
                                    <td>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $field->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $field->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </td>
                                    <td>
                                        <div class="flex flex-wrap gap-1.5">
                                            <a href="{{ route('owner.fields.edit', [$venue, $field]) }}" class="btn-ghost px-2 py-1 text-xs">Edit</a>
                                            @if ($field->is_active)
                                                <a href="{{ route('owner.fields.deactivate', [$venue, $field]) }}" class="btn-ghost px-2 py-1 text-xs text-rose-600">Nonaktifkan</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-8 text-center text-sm text-ink-500">Belum ada lapangan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                    <h3 class="font-bold text-ink-900">Booking aktif</h3>
                    <a href="{{ route('owner.bookings.index', ['venue_id' => $venue->id]) }}" class="text-xs font-semibold text-brand-600">Lihat semua</a>
                </div>
                <div class="table-wrap rounded-none border-0 shadow-none">
                    <table class="table">
                        <thead>
                            <tr><th>Jadwal</th><th>Lapangan</th><th>Pelanggan</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($activeBookings as $booking)
                                <tr>
                                    <td>{{ $booking->start_at->translatedFormat('d M H:i') }}–{{ $booking->end_at->format('H:i') }}</td>
                                    <td>{{ $booking->field->name }}</td>
                                    <td>{{ $booking->customer_name }}</td>
                                    <td><span class="badge {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-sm text-ink-500">Tidak ada booking aktif.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-body">
                    <h3 class="font-bold text-ink-900">Foto venue</h3>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        @forelse ($venue->photos as $photo)
                            <div class="relative overflow-hidden rounded-xl border border-ink-200">
                                <img src="{{ $photo->url() }}" alt="{{ $venue->name }}" class="aspect-square w-full object-cover">
                                @if ($photo->status === 'pending')
                                    <span class="absolute left-1.5 top-1.5 badge bg-amber-100 text-amber-700">Pending</span>
                                @endif
                            </div>
                        @empty
                            <p class="col-span-2 text-sm text-ink-500">Belum ada foto.</p>
                        @endforelse
                    </div>
                    <form method="POST" action="{{ route('owner.venues.photos.store', $venue) }}" enctype="multipart/form-data" class="mt-4 space-y-2">
                        @csrf
                        <input name="photo" type="file" required accept="image/jpeg,image/png,image/webp" class="form-input text-xs">
                        <button type="submit" class="btn-secondary w-full text-xs">Unggah foto</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="font-bold text-ink-900">Riwayat persetujuan</h3>
                    <div class="mt-3 space-y-3">
                        @forelse ($venue->approvals as $approval)
                            <div class="rounded-xl border border-ink-200 px-3 py-2.5 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-ink-800">{{ $approval->action->label() }}</span>
                                    <span class="text-ink-400">{{ $approval->created_at->translatedFormat('d M Y H:i') }}</span>
                                </div>
                                @if ($approval->reason)
                                    <p class="mt-1 text-ink-500">{{ $approval->reason }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-ink-500">Belum ada riwayat.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
