@extends('layouts.public-guest')

@section('title', 'Syarat & Ketentuan — BookArena')

@section('content')
    <div class="mx-auto w-full max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-ink-200 bg-white p-6 shadow-sm sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">BookArena</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-ink-900">Syarat & Ketentuan</h1>
            <p class="mt-2 text-sm text-ink-500">Berlaku untuk seluruh pengguna, pemilik venue, dan transaksi di platform.</p>

            <div class="mt-8 space-y-8 text-sm leading-relaxed text-ink-600">
                <section>
                    <h2 class="text-lg font-bold text-ink-900">1. Ketentuan umum</h2>
                    <p class="mt-2">Setiap akun memiliki satu peran: Pengguna, Pemilik, atau Admin. Pemilik mengelola venue, lapangan, dan jam operasionalnya sendiri.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">2. Pemesanan</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Durasi 1–12 jam, jam mulai tepat pada pergantian jam.</li>
                        <li>Pemesanan hanya untuk 30 hari ke depan dan tidak boleh melewati tengah malam.</li>
                        <li>Jadwal harus berada dalam jam operasional venue dan tidak bentrok dengan booking lain.</li>
                        <li>Harga disalin dari lapangan saat transaksi dibuat.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">3. Pembayaran</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Pembayaran hanya penuh (lunas). Tidak tersedia DP atau pelunasan.</li>
                        <li>Slot ditahan selama 15 menit sejak transaksi dibuat.</li>
                        <li>Jika tidak dibayar dalam 15 menit, transaksi otomatis dibatalkan dan slot dilepas.</li>
                        <li>Metode yang tersedia: klik, transfer, QRIS, dan tunai (untuk booking manual pemilik).</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">4. Booking manual pemilik</h2>
                    <p class="mt-2">Pemilik dapat membuat transaksi offline atas nama customer tanpa akun. Status bisa langsung lunas (bayar tunai) atau pending (bayar di tempat).</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">5. Rating</h2>
                    <p class="mt-2">Pengguna dapat memberi rating 1–5 pada transaksi yang sudah selesai. Satu transaksi hanya satu rating.</p>
                </section>
            </div>
        </div>
    </div>
@endsection
