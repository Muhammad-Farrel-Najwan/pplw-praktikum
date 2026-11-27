@props(['status'])

@php
    $label = [
        'pending' => 'Belum Bayar',
        'lunas' => 'Lunas',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
        'aktif' => 'Aktif',
        'nonaktif' => 'Nonaktif',
        'online' => 'Online',
        'offline' => 'Offline',
    ][$status] ?? $status;

    $warna = [
        'pending' => 'bg-amber-100 text-amber-700',
        'lunas' => 'bg-emerald-100 text-emerald-700',
        'selesai' => 'bg-sky-100 text-sky-700',
        'batal' => 'bg-rose-100 text-rose-700',
        'aktif' => 'bg-emerald-100 text-emerald-700',
        'nonaktif' => 'bg-ink-100 text-ink-600',
        'online' => 'bg-sky-100 text-sky-700',
        'offline' => 'bg-violet-100 text-violet-700',
    ][$status] ?? 'bg-ink-100 text-ink-600';
@endphp

<span class="badge {{ $warna }}">{{ $label }}</span>
