@extends('layouts.dashboard')

@section('title', 'Venue Saya')
@section('heading', 'Venue & Lapangan')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <p class="text-sm text-ink-500">Kelola venue, foto, lapangan, dan publikasi.</p>
        <a href="{{ route('owner.venues.create') }}" class="btn-primary">Tambah venue</a>
    </div>

    <div class="space-y-4">
        @forelse ($venues as $venue)
            <div class="card">
                <div class="card-body">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="h-20 w-28 shrink-0 overflow-hidden rounded-xl bg-ink-100">
                                @if ($venue->primaryPhotoUrl())
                                    <img src="{{ $venue->primaryPhotoUrl() }}" alt="{{ $venue->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="grid h-full place-items-center text-xs text-ink-400">Tanpa foto</div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('owner.venues.show', $venue) }}" class="font-bold text-ink-900 hover:text-brand-600">{{ $venue->name }}</a>
                                    <span class="badge {{ $venue->status->badgeClasses() }}">{{ $venue->status->label() }}</span>
                                </div>
                                <p class="mt-1 text-sm text-ink-500">{{ $venue->city->name }}, {{ $venue->city->province->name }}</p>
                                <div class="mt-2 flex flex-wrap gap-3 text-xs text-ink-500">
                                    <span>{{ $venue->fields_count }} lapangan</span>
                                    <span>{{ $venue->active_fields_count }} aktif</span>
                                    <span>{{ $venue->bookings_count }} booking</span>
                                </div>
                                @if ($venue->rejection_reason)
                                    <p class="mt-2 rounded-lg bg-rose-50 px-3 py-2 text-xs text-rose-700">Ditolak: {{ $venue->rejection_reason }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('owner.venues.show', $venue) }}" class="btn-secondary text-xs">Kelola</a>
                            <a href="{{ route('venues.show', $venue) }}" class="btn-ghost text-xs" target="_blank">Lihat publik</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state title="Belum ada venue" description="Buat venue pertama Anda, tambahkan lapangan, lalu ajukan publikasi.">
                <a href="{{ route('owner.venues.create') }}" class="btn-primary">Tambah venue</a>
            </x-empty-state>
        @endforelse
    </div>

    <div class="mt-8">{{ $venues->links() }}</div>
@endsection
