@extends('layouts.public')

@section('title', $venue->nama.' — LocArena')

@section('content')
    @php
        $minHarga = $venue->lapangan->min('harga_per_jam') ?? 0;
    @endphp

    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('venue.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">← Kembali ke daftar venue</a>

        <div class="mt-4 grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @php($fotoUtama = $venue->fotoUtama())
                <div class="overflow-hidden rounded-2xl border border-ink-200 bg-white shadow-sm">
                    @if ($fotoUtama)
                        <img src="{{ $fotoUtama->url() }}" alt="{{ $venue->nama }}" class="aspect-video w-full object-cover">
                    @else
                        <div class="grid aspect-video place-items-center bg-linear-to-br from-brand-600 to-ink-900 text-3xl font-bold text-white">{{ $venue->nama }}</div>
                    @endif
                </div>

                @if ($venue->foto->count() > 1)
                    <div class="mt-3 flex gap-2 overflow-x-auto">
                        @foreach ($venue->foto as $foto)
                            <img src="{{ $foto->url() }}" alt="Foto {{ $venue->nama }}" class="h-20 w-28 shrink-0 rounded-xl border border-ink-200 object-cover">
                        @endforeach
                    </div>
                @endif

                <div class="card mt-6 card-body">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-ink-900">{{ $venue->nama }}</h1>
                            <p class="mt-1 text-sm text-ink-500">{{ $venue->alamat }}</p>
                            <p class="text-sm text-ink-500">
                                {{ $venue->kecamatan?->nama }}, {{ $venue->kecamatan?->kota?->nama }}, {{ $venue->kecamatan?->kota?->provinsi?->nama }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-ink-400">Mulai dari</p>
                            <p class="text-lg font-bold text-ink-900">Rp {{ number_format($minHarga, 0, ',', '.') }}<span class="text-xs font-normal text-ink-400">/jam</span></p>
                            @if ($jumlahRating > 0)
                                <p class="mt-1 text-xs font-semibold text-amber-600">★ {{ $ratingRata }} ({{ $jumlahRating }} rating)</p>
                            @endif
                            <a href="{{ route('venue.rating', $venue) }}" class="btn-secondary mt-3 w-full">Lihat semua rating</a>
                        </div>
                    </div>
                    @if ($venue->deskripsi)
                        <p class="mt-5 whitespace-pre-line text-sm leading-relaxed text-ink-600">{{ $venue->deskripsi }}</p>
                    @endif
                </div>

                <div class="card mt-6 card-body">
                    <h2 class="text-lg font-bold text-ink-900">Lapangan tersedia</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @forelse ($venue->lapangan as $lapangan)
                            <div class="flex items-center gap-3 rounded-xl border border-ink-200 p-3">
                                @if ($lapangan->fotoUrl())
                                    <img src="{{ $lapangan->fotoUrl() }}" alt="{{ $lapangan->nama }}" class="h-16 w-20 rounded-lg object-cover">
                                @else
                                    <span class="grid h-16 w-20 place-items-center rounded-lg bg-brand-50 text-xs font-bold text-brand-700">{{ $lapangan->jenis?->nama ?? 'Lapangan' }}</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-ink-900">{{ $lapangan->nama }}</p>
                                    <p class="text-xs text-ink-500">{{ $lapangan->jenis?->nama }}</p>
                                    <p class="mt-1 text-sm font-bold text-brand-700">Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-ink-500">Belum ada lapangan aktif.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card mt-6 card-body">
                    <h2 class="text-lg font-bold text-ink-900">Jam operasional</h2>
                    <div class="mt-4 grid gap-2 sm:grid-cols-2">
                        @forelse ($venue->jadwal->sortBy('hari') as $jadwal)
                            <div class="flex items-center justify-between rounded-lg bg-ink-50 px-3 py-2 text-sm">
                                <span class="font-medium text-ink-700">{{ $jadwal->namaHari() }}</span>
                                <span class="{{ $jadwal->tutup ? 'text-rose-600' : 'text-ink-600' }}">
                                    {{ $jadwal->tutup ? 'Tutup' : substr($jadwal->jam_buka, 0, 5).' – '.substr($jadwal->jam_tutup, 0, 5) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-ink-500">Jadwal belum diatur pemilik.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div>
                <div class="card sticky top-20">
                    <div class="card-body">
                        <h2 class="text-lg font-bold text-ink-900">Pesan lapangan</h2>
                        <p class="mt-1 text-xs text-ink-500">Pembayaran penuh (lunas), tanpa DP.</p>

                        @guest
                            <div class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">
                                Silakan <a href="{{ route('login') }}" class="font-bold underline">masuk</a> untuk melakukan pemesanan.
                            </div>
                        @endguest

                        <form id="booking-form" method="POST" action="{{ route('transaksi.store') }}" class="mt-4 space-y-4" data-availability-url="{{ route('venue.ketersediaan', $venue) }}">
                            @csrf
                            <div>
                                <label for="tanggal_main" class="form-label">Tanggal main</label>
                                <input id="tanggal_main" name="tanggal_main" type="date" value="{{ old('tanggal_main', today()->toDateString()) }}" min="{{ today()->toDateString() }}" max="{{ today()->addDays(30)->toDateString() }}" class="form-input" required>
                            </div>
                            <div>
                                <label for="lapangan_id" class="form-label">Lapangan</label>
                                <select id="lapangan_id" name="lapangan_id" class="form-input" required>
                                    <option value="">Pilih lapangan</option>
                                    @foreach ($venue->lapangan as $lapangan)
                                        <option value="{{ $lapangan->id }}" @selected(old('lapangan_id') == $lapangan->id)>{{ $lapangan->nama }} — Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam</option>
                                    @endforeach
                                </select>
                                @error('lapangan_id') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="jam_mulai" class="form-label">Jam mulai</label>
                                <input id="jam_mulai" name="jam_mulai" type="time" value="{{ old('jam_mulai') }}" class="form-input" required>
                                @error('jam_mulai') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="durasi_jam" class="form-label">Durasi (jam)</label>
                                <select id="durasi_jam" name="durasi_jam" class="form-input" required>
                                    @for ($jam = 1; $jam <= 12; $jam++)
                                        <option value="{{ $jam }}" @selected(old('durasi_jam', 1) == $jam)>{{ $jam }} jam</option>
                                    @endfor
                                </select>
                            </div>

                            <div>
                                <p class="form-label">Slot tersedia</p>
                                <div id="slot-list" class="flex max-h-52 flex-wrap gap-2 overflow-y-auto rounded-xl border border-ink-200 p-3">
                                    <p class="text-xs text-ink-400">Pilih tanggal dan lapangan untuk melihat slot.</p>
                                </div>
                            </div>

                            <button type="submit" class="btn-primary w-full" disabled>Masuk dulu untuk memesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('booking-form');
    if (!form) return;

    const tanggal = document.getElementById('tanggal_main');
    const lapangan = document.getElementById('lapangan_id');
    const jamMulai = document.getElementById('jam_mulai');
    const slotList = document.getElementById('slot-list');

    const muatSlot = async () => {
        if (!tanggal.value || !lapangan.value) {
            slotList.innerHTML = '<p class="text-xs text-ink-400">Pilih tanggal dan lapangan untuk melihat slot.</p>';
            return;
        }

        slotList.innerHTML = '<p class="text-xs text-ink-400">Memuat slot...</p>';
        const url = form.dataset.availabilityUrl + '?tanggal=' + encodeURIComponent(tanggal.value);

        try {
            const response = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await response.json();
            const item = (data.lapangan || []).find((l) => String(l.id) === String(lapangan.value));
            const slots = item ? item.slots : [];

            if (!slots.length) {
                slotList.innerHTML = '<p class="text-xs text-ink-400">Tidak ada slot untuk tanggal ini.</p>';
                return;
            }

            slotList.innerHTML = '';
            slots.forEach((slot) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = slot.jam_mulai + '–' + slot.jam_selesai;
                button.className = slot.tersedia
                    ? 'rounded-lg border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100'
                    : 'cursor-not-allowed rounded-lg border border-ink-200 bg-ink-50 px-3 py-1.5 text-xs text-ink-400 line-through';
                button.disabled = !slot.tersedia;
                if (slot.tersedia) {
                    button.addEventListener('click', () => { jamMulai.value = slot.jam_mulai; });
                }
                slotList.appendChild(button);
            });
        } catch (error) {
            slotList.innerHTML = '<p class="text-xs text-rose-600">Gagal memuat ketersediaan.</p>';
        }
    };

    tanggal.addEventListener('change', muatSlot);
    lapangan.addEventListener('change', muatSlot);
    muatSlot();
});
</script>
@endpush
