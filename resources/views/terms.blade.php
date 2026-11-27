@extends('layouts.app')

@section('title', 'Syarat & Ketentuan — BookArena')

@section('content')
    <div class="mx-auto w-full max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-ink-200 bg-white p-6 shadow-sm sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">BookArena</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-ink-900">Syarat & Ketentuan</h1>
            <p class="mt-2 text-sm text-ink-500">Berlaku untuk seluruh pengguna, pemilik venue, dan transaksi di platform BookArena.</p>

            <div class="mt-8 space-y-8 text-sm leading-relaxed text-ink-600">
                <section>
                    <h2 class="text-lg font-bold text-ink-900">1. Ketentuan umum</h2>
                    <p class="mt-2">Dengan mendaftar dan menggunakan BookArena, Anda menyetujui syarat dan ketentuan ini. Setiap akun memiliki satu peran: Pengguna, Pemilik Venue, atau Admin.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">2. Pemesanan</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Durasi minimum 1 jam dan dalam kelipatan jam penuh.</li>
                        <li>Jam mulai harus tepat pada pergantian jam dan berada di masa depan.</li>
                        <li>Pemesanan hanya untuk tanggal sampai 30 hari ke depan.</li>
                        <li>Jadwal harus berada dalam jam operasional lapangan, tidak bentrok dengan booking lain, dan tidak berada pada periode penutupan.</li>
                        <li>Harga disalin saat booking dibuat sehingga perubahan harga tidak memengaruhi booking yang sudah ada.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">3. Pembayaran</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Reservasi sementara berlaku 5 menit. Jika pembayaran awal tidak terverifikasi, booking otomatis kedaluwarsa dan slot dilepas.</li>
                        <li>Tipe pembayaran: DP 50% atau penuh 100%. DP hanya tersedia untuk booking lebih dari 2 jam sebelum jam mulai.</li>
                        <li>Sisa DP wajib dilunasi maksimal 2 jam sebelum jam mulai. Jika tidak, booking dibatalkan dan 50% dari nominal DP dikembalikan.</li>
                        <li>Booking baru terkonfirmasi setelah pembayaran terverifikasi oleh sistem, bukan hanya karena tombol bayar ditekan.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">4. Pembatalan oleh pengguna</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Hanya booking online berstatus Confirmed yang dapat dibatalkan.</li>
                        <li>Batas akhir pembatalan adalah H-1 (24 jam sebelum jam mulai). Booking yang dibuat setelah batas H-1 tidak dapat dibatalkan.</li>
                        <li>Refund 100% dari nominal yang sudah dibayar jika pembatalan dilakukan dalam 30 menit sejak pembayaran pertama berhasil.</li>
                        <li>Setelah 30 menit sampai batas H-1, refund dipotong biaya pembatalan 10% dari nominal yang sudah dibayar.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">5. Pembatalan oleh pemilik dan Admin</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Pemilik dapat membatalkan booking manual sampai H-1 dengan refund 100% kepada pengguna.</li>
                        <li>Penonaktifan lapangan, suspend venue, dan suspend akun oleh Admin membatalkan booking aktif dengan refund 100% tanpa batas H-1.</li>
                        <li>Booking offline yang dibuat pemilik tidak memiliki pembayaran, komisi, refund, atau review.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">6. Refund</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5">
                        <li>Refund dijalankan otomatis melalui gateway pembayaran dan mendukung refund parsial.</li>
                        <li>Setiap refund memiliki status dan catatan tersendiri. Refund key unik mencegah refund ganda.</li>
                        <li>Jika refund otomatis gagal, refund masuk antrean penanganan manual Admin.</li>
                        <li>Nominal uang disimpan dalam rupiah dan pembulatan dilakukan ke rupiah terdekat.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">7. Review</h2>
                    <p class="mt-2">Review hanya dapat diberikan oleh pengguna pemilik booking online berstatus Completed, satu review per booking. Pemilik venue dapat membalas satu kali. Admin dapat menyembunyikan review yang melanggar ketentuan.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">8. Pendapatan pemilik</h2>
                    <p class="mt-2">Pembayaran masuk ke akun platform. Platform memotong komisi dari pembayaran yang berhasil, dan biaya transaksi gateway ditanggung platform dari komisi. Payout dicatat manual oleh Admin.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-ink-900">9. Data dan keamanan</h2>
                    <p class="mt-2">Password disimpan dalam bentuk hash. Akses data dibatasi berdasarkan peran. OTP disimpan dalam bentuk hash dan memiliki batas waktu, percobaan, serta permintaan ulang.</p>
                </section>
            </div>

            <div class="mt-10 rounded-2xl bg-ink-50 px-5 py-4 text-xs text-ink-500">
                Terakhir diperbarui: {{ now()->translatedFormat('d F Y') }}. Jika ada pertanyaan, hubungi halo@bookarena.test.
            </div>
        </div>
    </div>
@endsection
