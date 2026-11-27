@extends('layouts.dashboard')

@section('heading', 'Venue Saya')
@section('title', 'Venue Saya')

@section('content')
    <x-page-header title="Venue saya" description="Kelola venue dan status tayangnya.">
        <a href="{{ route('owner.venue.create') }}" class="btn-primary">+ Tambah venue</a>
    </x-page-header>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($venue as $item)
            <div class="card card-body">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="font-bold text-ink-900">{{ $item->nama }}</h3>
                    <x-status-badge :status="$item->status" />
                </div>
                <p class="mt-2 text-sm text-ink-500">{{ $item->alamat }}</p>
                <p class="mt-1 text-xs text-ink-400">{{ $item->kecamatan?->nama }}, {{ $item->kecamatan?->kota?->nama }}</p>
                <p class="mt-3 text-xs text-ink-500">{{ $item->lapangan->count() }} lapangan</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('owner.venue.edit', $item) }}" class="btn-secondary flex-1">Edit</a>
                    <form method="POST" action="{{ route('owner.venue.destroy', $item) }}" data-confirm="Hapus venue ini?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 lg:col-span-3">
                <x-empty-state title="Belum ada venue" description="Tambahkan venue pertama Anda untuk mulai menerima booking.">
                    <a href="{{ route('owner.venue.create') }}" class="btn-primary">Tambah venue</a>
                </x-empty-state>
            </div>
        @endforelse
    </div>
@endsection
