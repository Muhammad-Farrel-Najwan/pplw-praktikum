@extends('layouts.dashboard')

@section('heading', 'Detail Venue')
@section('title', 'Detail Venue '.$venue->nama)

@section('content')
    <x-page-header title="{{ $venue->nama }}" description="Data venue dan daftar lapangan miliknya.">
        <a href="{{ route('admin.venue.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    <div class="card card-body">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-ink-900">{{ $venue->nama }}</h2>
                <p class="mt-1 text-sm text-ink-500">{{ $venue->alamat }}</p>
                <p class="text-sm text-ink-500">
                    {{ $venue->kecamatan?->nama }}, {{ $venue->kecamatan?->kota?->nama }}, {{ $venue->kecamatan?->kota?->provinsi?->nama }}
                </p>
                <p class="mt-2 text-sm text-ink-600">Pemilik: {{ $venue->pemilik?->nama ?? '-' }}</p>
            </div>
            <x-status-badge :status="$venue->status" />
        </div>

        @if ($venue->deskripsi)
            <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-ink-600">{{ $venue->deskripsi }}</p>
        @endif

        @if ($venue->foto->isNotEmpty())
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($venue->foto as $foto)
                    <img src="{{ $foto->url() }}" alt="Foto {{ $venue->nama }}" class="h-24 w-32 rounded-xl border border-ink-200 object-cover">
                @endforeach
            </div>
        @endif
    </div>

    <div class="card mt-6 card-body">
        <h2 class="text-lg font-bold text-ink-900">Daftar lapangan</h2>
        <div class="mt-4 table-wrap">
            <table class="table">
                <thead><tr><th>Nama</th><th>Jenis</th><th>Harga/jam</th><th>Transaksi</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($venue->lapangan as $lapangan)
                        <tr>
                            <td class="font-semibold text-ink-900">{{ $lapangan->nama }}</td>
                            <td>{{ $lapangan->jenis?->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</td>
                            <td>{{ $lapangan->transaksi_count }}</td>
                            <td><x-status-badge :status="$lapangan->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-sm text-ink-500">Belum ada lapangan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
