<div align="center">
  <img src="public/logo.svg" alt="LocArena" width="96" height="88">

  <h1>LocArena</h1>

  <p><strong>Main tanpa drama. Booking lapangan jadi gampang.</strong></p>

  <p>Temukan futsal, badminton, basket, tenis, dan voli di sekitarmu.<br>
  Pilih jam, bayar, lalu datang dan main.</p>

  <p>
    <a href="https://app-production-776dda5c.up.railway.app">
      <img src="https://img.shields.io/badge/Live_Demo-Buka_Aplikasi-059669?style=for-the-badge&logo=railway&logoColor=white" alt="Live Demo">
    </a>
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
    <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.4">
    <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
    <img src="https://img.shields.io/badge/PostgreSQL-18-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL 18">
  </p>
</div>

---

LocArena adalah platform booking lapangan olahraga yang mempertemukan **penyewa**, **pemilik venue**, dan **admin** dalam satu tempat. Penyewa bisa mencari venue, memilih slot jam, dan menyelesaikan pembayaran secara online. Pemilik venue mengelola lapangan, jadwal operasional, dan booking walk-in. Admin memantau pengguna, venue, transaksi, serta master data wilayah.

> **Coba langsung:** [app-production-776dda5c.up.railway.app](https://app-production-776dda5c.up.railway.app)
>
> Akun demo tersedia di bagian [Akun Demo](#akun-demo).

## Daftar Isi

- [Fitur](#fitur)
- [Tampilan](#tampilan)
- [Alur Booking](#alur-booking)
- [Tech Stack](#tech-stack)
- [Arsitektur](#arsitektur)
- [Menjalankan di Lokal](#menjalankan-di-lokal)
- [Akun Demo](#akun-demo)
- [Struktur Proyek](#struktur-proyek)
- [Pengujian](#pengujian)
- [Deployment](#deployment)

## Fitur

LocArena punya tiga peran dengan akses yang berbeda:

| Kemampuan | Penyewa | Pemilik | Admin |
| --- | :---: | :---: | :---: |
| Mencari dan melihat detail venue | ✓ | ✓ | ✓ |
| Booking online dan pembayaran | ✓ | — | — |
| Rating venue setelah bermain | ✓ | — | — |
| Mengelola venue dan lapangan | — | ✓ | — |
| Booking manual / walk-in | — | ✓ | — |
| Master data wilayah dan jenis lapangan | — | — | ✓ |
| Monitoring pengguna, transaksi, dan pembayaran | — | — | ✓ |

### Untuk Penyewa

- Pencarian venue berdasarkan provinsi, kota, kecamatan, jenis lapangan, dan harga maksimum per jam.
- Halaman detail venue berisi foto, alamat, deskripsi, jadwal operasional, dan daftar lapangan.
- Cek ketersediaan slot per jam sebelum memesan.
- Booking online dengan durasi fleksibel, maksimal 30 hari ke depan.
- Pembayaran dengan batas waktu **15 menit**; transaksi yang kedaluwarsa dibatalkan otomatis dan slotnya dilepas.
- Riwayat transaksi, pembatalan booking yang masih pending, dan rating 1–5 setelah bermain.
- Pengelolaan profil dan kata sandi.

### Untuk Pemilik Venue

- Dashboard ringkasan performa venue.
- CRUD venue lengkap dengan unggah foto.
- CRUD lapangan: jenis, harga per jam, status, dan foto.
- Pengaturan jam operasional untuk setiap hari.
- Booking manual untuk pelanggan walk-in, dengan status langsung lunas atau pending.
- Verifikasi pembayaran, pembatalan transaksi, dan daftar rating.

### Untuk Admin

- Dashboard monitoring seluruh aktivitas.
- Manajemen pengguna dan perubahan peran.
- Monitoring venue serta aktivasi/nonaktivasi venue.
- Master data jenis lapangan, provinsi, kota, dan kecamatan.
- Monitoring transaksi, pembayaran, dan rating.

## Tampilan

<div align="center">
  <img src="public/assets/screenshots/beranda.jpg" alt="Beranda LocArena" width="100%">
  <br><br>
  <img src="public/assets/screenshots/jelajah.jpg" alt="Pilih jenis lapangan di LocArena" width="100%">
  <br>
  <sub>Beranda dan katalog jenis lapangan.</sub>
</div>

## Alur Booking

```mermaid
flowchart LR
  A(["Cari venue"]) --> B["Pilih lapangan<br/>dan jam"]
  B --> C["Transaksi dibuat<br/>status: pending"]
  C --> D{"Bayar dalam<br/>15 menit?"}
  D -- Ya --> E["Status: lunas"]
  D -- Tidak --> F["Batal otomatis<br/>slot dilepas"]
  E --> G["Main sesuai jadwal"]
  G --> H["Status: selesai"]
  H --> I(["Rating venue"])
```

Setiap slot yang dipesan disimpan per jam. Sistem menolak jadwal yang bertabrakan, di luar jam operasional, atau melewati tengah malam.

## Tech Stack

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 13 · PHP 8.4 |
| Tampilan | Blade · Tailwind CSS 4 · Vite 8 |
| Database | PostgreSQL 18 |
| Penyimpanan | Laravel Filesystem (disk `public`) · Railway Volume |
| Autentikasi | Session · middleware peran `cek.role` |
| Pengujian | PHPUnit 12 · feature test |
| Deployment | Docker · Railway · auto-deploy GitHub |

## Arsitektur

```mermaid
flowchart LR
  B(["Browser"]) --> A["Laravel 13<br/>Blade + Tailwind CSS"]
  A --> DB[("PostgreSQL 18")]
  A --> V[("Volume foto<br/>storage/app/public")]
  S["Scheduler<br/>schedule:work"] --> A
  G["GitHub main"] -. auto-deploy .-> A
```

Aplikasi dan scheduler berjalan sebagai dua service terpisah di Railway. Scheduler menangani pembatalan transaksi kedaluwarsa dan perubahan status transaksi setelah jam bermain selesai.

## Menjalankan di Lokal

### Prasyarat

- PHP 8.3+ dengan ekstensi `pdo_pgsql`, `intl`, `zip`, dan `bcmath`
- Composer 2
- Node.js 22+ dan npm
- PostgreSQL 15+ (disarankan 18)
- Git

### Instalasi

```bash
git clone https://github.com/Muhammad-Farrel-Najwan/pplw-praktikum.git
cd pplw-praktikum

composer install
npm install
```

Salin konfigurasi environment:

```bash
cp .env.example .env
# Windows PowerShell: Copy-Item .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Sesuaikan koneksi database di `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=bookarena
DB_USERNAME=postgres
DB_PASSWORD=
```

Buat database `bookarena`, lalu jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
php artisan storage:link
```

Seeder membuat data demo: pengguna, venue, lapangan, jadwal operasional, transaksi, dan foto placeholder. Seeder bersifat idempotent, jadi aman dijalankan berulang.

Build aset dan jalankan aplikasi:

```bash
npm run build
php artisan serve
```

Buka [http://localhost:8000](http://localhost:8000).

Untuk pengembangan dengan hot reload, gunakan:

```bash
composer run dev
```

Perintah tersebut menjalankan server Laravel, queue listener, dan Vite sekaligus.

## Akun Demo

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@locarena.test` | `password` |
| Pemilik venue | `owner@locarena.test` | `password` |
| Penyewa | `user@locarena.test` | `password` |

Akun tambahan: `owner2@locarena.test`, `user2@locarena.test`, dan `user3@locarena.test` dengan kata sandi yang sama.

## Struktur Proyek

```text
.
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Publik, auth, user, owner, admin
│   │   └── Middleware/        # cek.login, cek.role, isLogin
│   ├── Models/                # Model Eloquent
│   └── Services/              # LayananBooking, LayananPembayaran
├── database/
│   ├── migrations/            # Skema database
│   └── seeders/               # Data demo idempotent
├── public/
│   └── assets/
│       ├── images/            # Foto jenis lapangan
│       └── screenshots/       # Gambar untuk README
├── resources/views/           # Blade per peran
├── routes/
│   ├── web.php                # Route publik, user, owner, admin
│   └── console.php            # Scheduled tasks
├── tests/Feature/             # Feature test
├── Dockerfile                 # Image produksi
└── composer.json
```

## Pengujian

```bash
php artisan test --testsuite=Feature
```

Test mencakup autentikasi, halaman publik, alur booking, pembayaran, rating, unggah foto, dan idempotensi seeder.

## Deployment

Aplikasi berjalan di Railway dengan dua service:

| Service | Peran |
| --- | --- |
| `app` | Menjalankan aplikasi, migrasi, dan seeding saat start |
| `scheduler` | Menjalankan `php artisan schedule:work` |

Alur deploy:

1. Push ke branch `main`.
2. Railway mendeteksi commit melalui integrasi GitHub.
3. Image dibangun dari `Dockerfile` (multi-stage: Node 22 untuk aset, PHP 8.4 untuk aplikasi).
4. Healthcheck `GET /up` harus lolos.
5. Container menjalankan migrasi, seeding idempotent, optimasi, lalu `php artisan serve`.

Foto venue disimpan di volume persisten yang di-mount ke `storage/app/public`, sehingga tetap ada saat redeploy.

Konfigurasi produksi yang dipakai:

| Variabel | Nilai |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | URL aplikasi Railway |
| `DB_URL` | `${{Postgres.DATABASE_URL}}` |
| `FILESYSTEM_DISK` | `public` |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |
| `QUEUE_CONNECTION` | `sync` |
| `RAILWAY_RUN_UID` | `0` |

Scheduled task yang berjalan setiap menit:

- Membatalkan transaksi `pending` yang melewati batas pembayaran dan melepas slotnya.
- Mengubah transaksi `lunas` menjadi `selesai` setelah jam bermain berakhir.

---

<div align="center">
  <sub>LocArena — dibuat untuk mempermudah main tanpa drama.</sub>
</div>
