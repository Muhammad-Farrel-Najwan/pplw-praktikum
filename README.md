<div align="center">
  <img src="public/assets/readme/hero.svg" alt="LocArena — Main tanpa drama. Booking lapangan jadi gampang." width="100%">

  <p>Temukan futsal, badminton, basket, tenis, dan voli di sekitarmu.<br>
  Pilih jam, bayar, lalu datang dan main.</p>

  <p>
    <a href="https://locarena.up.railway.app">
      <img src="https://img.shields.io/badge/Live_Demo-locarena.up.railway.app-059669?style=for-the-badge&logo=railway&logoColor=white" alt="Live Demo">
    </a>
    <a href="https://github.com/Muhammad-Farrel-Najwan/pplw-praktikum">
      <img src="https://img.shields.io/badge/GitHub-pplw--praktikum-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub">
    </a>
    <img src="https://img.shields.io/badge/UAS-PPLW-059669?style=for-the-badge" alt="UAS PPLW">
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
    <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.4">
    <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
    <img src="https://img.shields.io/badge/PostgreSQL-18-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL 18">
    <img src="https://img.shields.io/badge/PHPUnit-12-3b82f6?style=for-the-badge&logo=phpunit&logoColor=white" alt="PHPUnit 12">
    <img src="https://img.shields.io/badge/Docker-ready-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
  </p>
</div>

---

## Daftar Isi

- [1. Nama dan Deskripsi Aplikasi](#1-nama-dan-deskripsi-aplikasi)
- [2. Daftar Anggota dan Pembagian Peran](#2-daftar-anggota-dan-pembagian-peran)
- [3. ERD](#3-erd)
- [4. Matriks Hak Akses](#4-matriks-hak-akses)
- [5. Daftar Data Master dan Transaksi](#5-daftar-data-master-dan-transaksi)
- [6. Cara Instalasi dan Menjalankan Aplikasi](#6-cara-instalasi-dan-menjalankan-aplikasi)
- [7. Daftar Akun Seeder](#7-daftar-akun-seeder)
- [Lampiran A: Arsitektur](#lampiran-a-arsitektur)
- [Lampiran B: Struktur Proyek](#lampiran-b-struktur-proyek)
- [Lampiran C: Pengujian](#lampiran-c-pengujian)
- [Lampiran D: Deployment](#lampiran-d-deployment)
- [Lampiran E: Catatan Implementasi](#lampiran-e-catatan-implementasi)

---

## 1. Nama dan Deskripsi Aplikasi

### 1.1 Identitas Aplikasi

| Atribut | Nilai |
| --- | --- |
| Nama aplikasi | **LocArena** |
| Tema | Booking lapangan olahraga |
| Jenis aplikasi | Web marketplace / booking venue |
| Pengguna | Guest, User (Role 1), Pemilik (Role 2), Admin (Role 3) |
| Database | PostgreSQL |
| Repository | [Muhammad-Farrel-Najwan/pplw-praktikum](https://github.com/Muhammad-Farrel-Najwan/pplw-praktikum) |
| Live demo | [locarena.up.railway.app](https://locarena.up.railway.app) |
| Status | Proyek UAS PPLW Praktikum |

LocArena adalah platform booking lapangan olahraga yang mempertemukan **penyewa**, **pemilik venue**, dan **admin** dalam satu tempat. Penyewa bisa mencari venue, memilih slot jam, dan menyelesaikan pembayaran secara online. Pemilik venue mengelola lapangan, jadwal operasional, dan booking walk-in. Admin memantau pengguna, venue, transaksi, serta master data wilayah.

### 1.2 Latar Belakang dan Tujuan

Mencari lapangan olahraga masih sering dilakukan lewat chat, telepon, atau pesan media sosial. Cara ini rawan bentrok jadwal, harga tidak transparan, dan riwayat pembayaran sulit dilacak. LocArena dibuat untuk merapikan proses tersebut:

- **Penyewa** dapat mencari venue berdasarkan lokasi, jenis lapangan, dan harga, lalu memesan slot per jam.
- **Pemilik venue** dapat mengelola venue, lapangan, foto, jam operasional, dan booking manual dalam satu dashboard.
- **Admin** dapat menjaga kualitas data melalui master wilayah, jenis lapangan, monitoring venue, transaksi, pembayaran, dan rating.
- **Sistem** membantu mencegah double booking, membatalkan transaksi kedaluwarsa, dan mengubah transaksi yang sudah selesai.

<div align="center">
  <img src="public/assets/readme/before-after.svg" alt="Sebelum: booking lewat chat berantakan. Sesudah: slot lapangan rapi di LocArena." width="100%">
  <br>
  <sub>Sebelum: jadwal dan harga tersebar di chat. Sesudah: slot, status, dan pembayaran tercatat di satu tempat.</sub>
</div>

### 1.3 Fitur Utama

LocArena punya tiga peran login dengan akses yang berbeda:

| Kemampuan | Penyewa (Role 1) | Pemilik (Role 2) | Admin (Role 3) |
| --- | :---: | :---: | :---: |
| Mencari venue publik dan melihat detailnya | ✓ | — | — |
| Booking online dan pembayaran | ✓ | — | — |
| Rating venue setelah bermain | ✓ | — | — |
| Mengelola venue dan lapangan | — | ✓ | — |
| Booking manual / walk-in | — | ✓ | — |
| Master data wilayah dan jenis lapangan | — | — | ✓ |
| Monitoring pengguna, transaksi, dan pembayaran | — | — | ✓ |

#### Untuk Guest

- Melihat beranda, katalog venue, detail venue, dan halaman rating publik.
- Mencari venue berdasarkan provinsi, kota, kecamatan, jenis lapangan, dan harga maksimum per jam. Filter lokasi bertingkat: provinsi → kota → kecamatan, dan daftar kecamatan baru dimuat setelah kota dipilih.
- Mengecek ketersediaan slot per jam sebelum mendaftar atau login.
- Mendaftar sebagai penyewa atau pemilik venue.

#### Untuk Penyewa (Role 1)

- Pencarian venue berdasarkan provinsi, kota, kecamatan, jenis lapangan, dan harga maksimum per jam.
- Halaman detail venue berisi foto, alamat, deskripsi, jadwal operasional, dan daftar lapangan.
- Cek ketersediaan slot per jam sebelum memesan.
- Booking online dengan durasi fleksibel, maksimal 30 hari ke depan.
- Pembayaran dengan batas waktu **15 menit**; transaksi yang kedaluwarsa dibatalkan otomatis dan slotnya dilepas.
- Riwayat transaksi, pembatalan booking, dan rating 1–5 setelah bermain.
- Pengelolaan profil dan kata sandi.

#### Untuk Pemilik Venue (Role 2)

- Dashboard ringkasan performa venue.
- CRUD venue lengkap dengan unggah foto.
- CRUD lapangan: jenis, harga per jam, status, dan foto.
- Pengaturan jam operasional untuk setiap hari.
- Booking manual untuk pelanggan walk-in, dengan status langsung lunas atau pending.
- Menandai booking manual pending menjadi lunas, membatalkan transaksi, dan melihat rating.

#### Untuk Admin (Role 3)

- Dashboard monitoring seluruh aktivitas.
- Melihat daftar pengguna dan mengubah peran akun.
- Monitoring venue serta aktivasi/nonaktivasi venue.
- Master data jenis lapangan, provinsi, kota, dan kecamatan.
- Monitoring transaksi, pembayaran, dan rating.

### 1.4 Tech Stack

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 13 · PHP 8.3+ (Docker memakai PHP 8.4) |
| Tampilan | Blade · Tailwind CSS 4 · Vite 8 · Lenis smooth scroll |
| Database | PostgreSQL 15+ (disarankan 18) |
| Penyimpanan | Laravel Filesystem (disk `public`) |
| Autentikasi | Session · middleware custom `cek.login`, `cek.role`, `isLogin` |
| Pengujian | PHPUnit 12 · 65 feature test + 12 unit test |
| Deployment | Docker (`Dockerfile` multi-stage + `docker-compose.yml`) · Railway |

### 1.5 Tampilan Aplikasi

<div align="center">
  <img src="public/assets/screenshots/beranda.jpg" alt="Beranda LocArena" width="100%">
  <br><br>
  <img src="public/assets/screenshots/jelajah.jpg" alt="Pilih jenis lapangan di LocArena" width="100%">
  <br>
  <sub>Beranda dan katalog jenis lapangan.</sub>
</div>

---

## 2. Daftar Anggota dan Pembagian Peran

| Nama | NIM | Peran | Master / Transaksi | Bagian yang Dikerjakan |
| --- | --- | --- | --- | --- |
| M. Ali Abdul Rahman Firdaus | 434251077 | Anggota 1 — Backend & Auth | **M1 — Jenis Lapangan**; **T1 — Booking Online**, **T2 — Pembayaran** | Pengelolaan repository dan branch, autentikasi (login/register/logout), RBAC (`roles`, `cek.login`, `cek.role`, `isLogin`), seeder akun, CRUD jenis lapangan, layanan booking online, layanan pembayaran |
| Muchammad Robeth Akhyaar | 434251081 | Anggota 2 — Frontend & Owner Module | **M2 — Venue & Lapangan**; **T3 — Booking Manual**, **T4 — Rating** | Layout Blade (`layouts/*`), halaman Guest/User, dashboard setiap role, CRUD venue/lapangan/foto, jadwal operasional, booking manual walk-in, halaman dan filter rating |
| Muhammad Farrel Najwan | 434251078 | Anggota 3 — QA & Documentation | **M3 — Wilayah**; **T5 — Laporan & Rekap** | Pengujian otomatis (65 feature test + 12 unit test), README dan ERD, Docker (`Dockerfile` + `docker-compose.yml`), master wilayah (CRUD + pencarian + pagination), halaman laporan Query Builder, dashboard/rekap agregat |


---

## 3. ERD

ERD berikut dibuat dari 15 file migration di `database/migrations`. Tabel metadata framework `migrations` tidak digambarkan. Tabel `roles` dan relasinya ke `users` dicantumkan secara eksplisit.

```mermaid
erDiagram
    roles ||--o{ users : "dimiliki oleh"
    users o|--o{ transaksi : "membuat online"
    users ||--o{ venue : "memiliki"
    users ||--o{ rating : "menulis"
    provinsi ||--o{ kota : "memiliki"
    kota ||--o{ kecamatan : "memiliki"
    kecamatan ||--o{ venue : "berlokasi di"
    jenis_lapangan ||--o{ lapangan : "mengkategorikan"
    venue ||--o{ lapangan : "memiliki"
    venue ||--o{ jadwal_operasional : "mengatur"
    venue ||--o{ foto_venue : "memiliki"
    lapangan ||--o{ transaksi : "dipesan"
    lapangan ||--o{ detail_transaksi : "dirinci"
    lapangan ||--o{ rating : "dinilai"
    transaksi ||--o{ detail_transaksi : "memiliki"
    transaksi ||--o{ pembayaran : "dibayar"
    transaksi ||--o| rating : "mendapat"

    roles {
        bigint id PK
        string nama UK
        timestamp created_at
        timestamp updated_at
    }

    users {
        bigint id PK
        bigint role_id FK
        string nama
        string email UK
        string password
        string no_hp "nullable"
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    password_reset_tokens {
        string email PK
        string token
        timestamp created_at "nullable"
    }

    provinsi {
        bigint id PK
        string nama UK
        timestamp created_at
        timestamp updated_at
    }

    kota {
        bigint id PK
        bigint provinsi_id FK
        string nama
        timestamp created_at
        timestamp updated_at
    }

    kecamatan {
        bigint id PK
        bigint kota_id FK
        string nama
        timestamp created_at
        timestamp updated_at
    }

    jenis_lapangan {
        bigint id PK
        string nama UK
        timestamp created_at
        timestamp updated_at
    }

    venue {
        bigint id PK
        bigint owner_id FK
        bigint kecamatan_id FK
        string nama
        string alamat
        text deskripsi "nullable"
        string status "default aktif"
        timestamp created_at
        timestamp updated_at
    }

    lapangan {
        bigint id PK
        bigint venue_id FK
        bigint jenis_lapangan_id FK
        string nama
        integer harga_per_jam
        string foto "nullable"
        string status "default aktif"
        timestamp created_at
        timestamp updated_at
    }

    jadwal_operasional {
        bigint id PK
        bigint venue_id FK
        tinyint hari "0=Minggu 6=Sabtu"
        time jam_buka
        time jam_tutup
        boolean tutup "default false"
        timestamp created_at
        timestamp updated_at
    }

    transaksi {
        bigint id PK
        string kode UK
        bigint user_id FK "nullable offline"
        bigint lapangan_id FK
        string nama_customer
        string kontak_customer "nullable"
        string sumber "online atau offline"
        date tanggal_main
        time jam_mulai
        time jam_selesai
        tinyint durasi_jam
        integer total_harga
        string status "pending lunas selesai batal"
        text catatan "nullable"
        timestamp kedaluwarsa_pada "nullable"
        timestamp created_at
        timestamp updated_at
    }

    detail_transaksi {
        bigint id PK
        bigint transaksi_id FK
        bigint lapangan_id FK
        date tanggal_main
        time jam_mulai
        time jam_selesai
        integer harga
        integer subtotal
        timestamp created_at
        timestamp updated_at
    }

    pembayaran {
        bigint id PK
        bigint transaksi_id FK
        integer jumlah
        string metode "klik transfer qris tunai"
        timestamp dibayar_pada "nullable"
        timestamp created_at
        timestamp updated_at
    }

    rating {
        bigint id PK
        bigint transaksi_id FK "unique"
        bigint user_id FK
        bigint lapangan_id FK
        tinyint nilai "1 sampai 5"
        text komentar "nullable"
        timestamp created_at
        timestamp updated_at
    }

    foto_venue {
        bigint id PK
        bigint venue_id FK
        string path
        tinyint urutan "default 0"
        timestamp created_at
        timestamp updated_at
    }
```

### 3.1 Constraint Penting

| Tabel | Constraint | Fungsi |
| --- | --- | --- |
| `roles` | `nama` unique | Mencegah nama role ganda |
| `users` | `email` unique | Satu email untuk satu akun |
| `provinsi` | `nama` unique | Mencegah provinsi ganda |
| `kota` | unique(`provinsi_id`, `nama`) | Kota unik dalam satu provinsi |
| `kecamatan` | unique(`kota_id`, `nama`) | Kecamatan unik dalam satu kota |
| `lapangan` | unique(`venue_id`, `nama`) | Nama lapangan unik dalam satu venue |
| `jadwal_operasional` | unique(`venue_id`, `hari`) | Satu jadwal per hari per venue |
| `detail_transaksi` | unique(`lapangan_id`, `tanggal_main`, `jam_mulai`) | Mencegah double booking pada slot yang sama |
| `rating` | `transaksi_id` unique | Satu rating per transaksi |
| `transaksi` | `kode` unique | Kode transaksi unik |
| `password_reset_tokens` | `email` primary key | Satu token reset per email |

### 3.2 Aksi Foreign Key

| Relasi | Aksi |
| --- | --- |
| `users.role_id` → `roles.id` | `restrictOnDelete` |
| `venue.owner_id` → `users.id` | `restrictOnDelete` |
| `venue.kecamatan_id` → `kecamatan.id` | `restrictOnDelete` |
| `lapangan.venue_id` → `venue.id` | `cascadeOnDelete` |
| `lapangan.jenis_lapangan_id` → `jenis_lapangan.id` | `restrictOnDelete` |
| `jadwal_operasional.venue_id` → `venue.id` | `cascadeOnDelete` |
| `foto_venue.venue_id` → `venue.id` | `cascadeOnDelete` |
| `transaksi.user_id` → `users.id` | `nullOnDelete` |
| `transaksi.lapangan_id` → `lapangan.id` | `restrictOnDelete` |
| `detail_transaksi.transaksi_id` → `transaksi.id` | `cascadeOnDelete` |
| `detail_transaksi.lapangan_id` → `lapangan.id` | `cascadeOnDelete` |
| `pembayaran.transaksi_id` → `transaksi.id` | `cascadeOnDelete` |
| `rating.transaksi_id` → `transaksi.id` | `cascadeOnDelete` |
| `rating.user_id` → `users.id` | `cascadeOnDelete` |
| `rating.lapangan_id` → `lapangan.id` | `cascadeOnDelete` |
| `kota.provinsi_id` → `provinsi.id` | `cascadeOnDelete` |
| `kecamatan.kota_id` → `kota.id` | `cascadeOnDelete` |

`transaksi.user_id` boleh `NULL` karena booking manual/walk-in tidak terhubung ke akun penyewa.

---

## 4. Matriks Hak Akses

### 4.1 Pemetaan Role

| Label UAS | Role di kode | Deskripsi |
| --- | --- | --- |
| Guest | — (belum login) | Pengunjung yang hanya bisa membaca halaman publik |
| Role 1 | `user` | Penyewa / customer |
| Role 2 | `pemilik` | Pemilik venue |
| Role 3 | `admin` | Admin platform (tambahan di luar template 2 role) |

**Legenda:** `C` = Create, `R` = Read, `U` = Update, `D` = Delete, `-` = tidak ada akses, `(miliknya)` = data dibatasi pada kepemilikan pengguna.

### 4.2 Matriks Utama (Guest, Role 1, Role 2)

| Fitur | Guest | Role 1 — User | Role 2 — Pemilik |
| --- | :---: | :---: | :---: |
| M1 — Jenis Lapangan | - | - | R (referensi form lapangan) |
| M2 — Venue & Lapangan | - | - | CRUD (miliknya) |
| M3 — Wilayah | - | - | R (referensi form venue) |
| T1 — Booking Online | - | CRU (miliknya; U = batal) | RU (miliknya; U = batal) |
| T2 — Pembayaran | - | CR (miliknya) | R (miliknya) |
| T3 — Booking Manual | - | - | CRU (miliknya) |
| T4 — Rating | R (halaman publik) | CR (miliknya) | R (miliknya) |
| T5 — Laporan & Rekap | - | - | R (miliknya) |
| Katalog & detail venue publik | R | R | - (dialihkan ke dashboard) |
| Lupa password | CR (form + reset lewat tautan email) | - | - |
| Profil & kata sandi | - | RU (miliknya) | RU (miliknya) |

### 4.3 Matriks Tambahan (Role 3 — Admin)

| Fitur | Role 3 — Admin |
| --- | :---: |
| M1 — Jenis Lapangan | CRUD |
| M2 — Venue & Lapangan | R (semua) + U (status venue) |
| M3 — Wilayah | CRUD (create, read, update, delete dengan proteksi relasi) |
| T1 — Booking Online | R (semua) |
| T2 — Pembayaran | R (semua) |
| T3 — Booking Manual | R (semua) |
| T4 — Rating | R (semua) |
| T5 — Laporan & Rekap | R (semua) + halaman laporan Query Builder |
| Manajemen pengguna & role | R + U (role) |
| Monitoring venue | R + U (status) |
| Monitoring pembayaran & rating | R (semua) |
| Profil & kata sandi | RU (miliknya) |
| Katalog publik | - (dialihkan ke dashboard) |

---

## 5. Daftar Data Master dan Transaksi

### 5.1 Data Master

| Kode | Modul | Tabel utama | Fungsi | Relasi Eloquent | Pencarian | Pagination | Penanganan hapus |
| --- | --- | --- | --- | --- | --- | --- | --- |
| **M1** | Jenis Lapangan | `jenis_lapangan` | Kategori cabang olahraga | `JenisLapangan hasMany Lapangan` | Pencarian nama (`q`, `whereLike`) | `paginate(10)` + `withQueryString()` | Ditolak jika sudah dipakai `lapangan` |
| **M2** | Venue & Lapangan | `venue`, `lapangan`, `foto_venue`, `jadwal_operasional` | Mengelola venue, lapangan, foto, dan jam operasional | `Venue belongsTo Users/Kecamatan`, `hasMany Lapangan/Jadwal/Foto`; `Lapangan belongsTo Venue/JenisLapangan`, `hasMany Transaksi/Rating`; `FotoVenue belongsTo Venue`; `JadwalOperasional belongsTo Venue` | Pencarian venue (nama/alamat/pemilik) dan lapangan (nama lapangan/venue) | `paginate(9)` venue owner, `paginate(10)` lapangan, `paginate(15)` venue admin | Venue/lapangan ditolak jika sudah memiliki transaksi; foto ikut dihapus dari storage |
| **M3** | Wilayah | `provinsi`, `kota`, `kecamatan` | Referensi lokasi venue dan filter publik | `Provinsi hasMany Kota`; `Kota belongsTo Provinsi`, `hasMany Kecamatan`; `Kecamatan belongsTo Kota`, `hasMany Venue` | Pencarian `q` + filter `provinsi_id`/`kota_id` | 12 provinsi, 12 kota, 15 kecamatan per halaman | Ditolak jika masih punya anak atau dipakai `venue`; FK cascade/restrict |

### 5.2 Relasi Eloquent

| Model | Relasi |
| --- | --- |
| `Roles` | `hasMany Users` (`users`) |
| `Users` | `belongsTo Roles` (`roles`); `hasMany Venue` (`venue`); `hasMany Transaksi` (`transaksi`); `hasMany Rating` (`rating`) |
| `Provinsi` | `hasMany Kota` (`kota`) |
| `Kota` | `belongsTo Provinsi` (`provinsi`); `hasMany Kecamatan` (`kecamatan`) |
| `Kecamatan` | `belongsTo Kota` (`kota`); `hasMany Venue` (`venue`) |
| `JenisLapangan` | `hasMany Lapangan` (`lapangan`) |
| `Venue` | `belongsTo Users` (`pemilik`); `belongsTo Kecamatan` (`kecamatan`); `hasMany Lapangan` (`lapangan`); `hasMany JadwalOperasional` (`jadwal`); `hasMany FotoVenue` (`foto`) |
| `Lapangan` | `belongsTo Venue` (`venue`); `belongsTo JenisLapangan` (`jenis`); `hasMany Transaksi` (`transaksi`); `hasMany Rating` (`rating`) |
| `JadwalOperasional` | `belongsTo Venue` (`venue`) |
| `FotoVenue` | `belongsTo Venue` (`venue`) |
| `Transaksi` | `belongsTo Users` (`users`); `belongsTo Lapangan` (`lapangan`); `hasMany DetailTransaksi` (`detail`); `hasMany Pembayaran` (`pembayaran`); `hasOne Rating` (`rating`) |
| `DetailTransaksi` | `belongsTo Transaksi` (`transaksi`); `belongsTo Lapangan` (`lapangan`) |
| `Pembayaran` | `belongsTo Transaksi` (`transaksi`) |
| `Rating` | `belongsTo Transaksi` (`transaksi`); `belongsTo Users` (`users`); `belongsTo Lapangan` (`lapangan`) |

<div align="center">
  <img src="public/assets/readme/exploded-court.svg" alt="Exploded view empat lapis data booking: venue, lapangan, jadwal_operasional, detail_transaksi." width="100%">
  <br>
  <sub>Satu booking menyentuh empat lapis data. Lapisan yang sama dipakai saat validasi slot dan saat rekap laporan.</sub>
</div>

### 5.3 Daftar Transaksi

| Kode | Transaksi | Pelaku | Tabel | Master yang dirujuk | Efek data lain |
| --- | --- | --- | --- | --- | --- |
| **T1** | Booking Online | User (Role 1) | `transaksi`, `detail_transaksi` | `lapangan`, `venue`, `jadwal_operasional` | Membuat detail per jam; status `pending`; batas bayar 15 menit |
| **T2** | Pembayaran | User (Role 1) | `pembayaran`, `transaksi` | `transaksi` | Membuat pembayaran penuh; status `lunas`; menghapus `kedaluwarsa_pada` |
| **T3** | Booking Manual / Walk-in | Pemilik (Role 2) | `transaksi`, `detail_transaksi`, `pembayaran` | `lapangan`, `venue` | `user_id` NULL; status `pending` atau `lunas`; jika lunas membuat pembayaran tunai |
| **T4** | Rating | User (Role 1) | `rating` | `transaksi`, `lapangan` | Satu rating per transaksi; hanya setelah `selesai` |
| **T5** | Laporan & Rekap | Admin, Pemilik | `transaksi`, `pembayaran`, `rating`, `users`, `venue` | Semua data terkait | Dashboard memakai agregat Eloquent; halaman laporan admin memakai Query Builder `join`, `groupBy`, `selectRaw` |

#### T1 — Booking Online

1. User memilih lapangan, tanggal, jam mulai, dan durasi (1–12 jam).
2. `LayananBooking::buat()` memvalidasi:
   - venue dan lapangan berstatus `aktif`;
   - jam mulai di masa depan dan tepat pada pergantian jam;
   - maksimal 30 hari ke depan;
   - tidak melewati tengah malam;
   - berada di dalam jam operasional venue;
   - tidak bentrok dengan `detail_transaksi` lain.
3. `DB::transaction()` membuat header `transaksi` dan satu baris `detail_transaksi` per jam.
4. Status awal `pending`, `kedaluwarsa_pada = now()->addMinutes(15)`.
5. Jika slot baru saja diambil pengguna lain, unique index `(lapangan_id, tanggal_main, jam_mulai)` dan penanganan `QueryException` (kode `23505`, `23000`, `19`) menghasilkan pesan “Jadwal baru saja dipesan orang lain”.

#### T2 — Pembayaran

- `LayananPembayaran::bayar()` hanya menerima transaksi berstatus `pending`.
- Membuat baris `pembayaran` dengan jumlah sama dengan `total_harga`.
- Metode yang diterima: `klik`, `transfer`, `qris`, `tunai`.
- Mengubah status transaksi menjadi `lunas` dan mengosongkan `kedaluwarsa_pada`.
- Catatan: proses ini **tidak dibungkus `DB::transaction`**; pembayaran dan update status dilakukan berurutan di service.

#### T3 — Booking Manual / Walk-in

- Pemilik membuka `/owner/transaksi/create`, memilih lapangan miliknya, lalu mengisi nama/kontak customer.
- `LayananBooking::buatManual()` memastikan lapangan benar-benar milik pemilik yang login.
- Data disimpan dengan `sumber = offline`, `user_id = NULL`, dan tanpa `kedaluwarsa_pada`.
- Status awal dapat `pending` (bayar di tempat) atau `lunas` (tunai sekarang).
- Jika status `lunas`, sistem otomatis membuat `pembayaran` dengan metode `tunai`.
- Pemilik dapat menandai transaksi pending menjadi lunas melalui `/owner/transaksi/{transaksi}/lunas`, atau membatalkan transaksi.

#### T4 — Rating

- Hanya user pemilik transaksi yang boleh memberi rating.
- Syarat: status transaksi `selesai` dan belum ada rating untuk transaksi tersebut.
- Validasi `nilai` 1–5 dan `komentar` maksimal 500 karakter.
- `rating.transaksi_id` unik sehingga satu transaksi hanya punya satu rating.
- Guest dan user dapat melihat halaman rating publik; Pemilik melihat rating venue miliknya; Admin melihat seluruh rating.

#### T5 — Laporan & Rekap

- Dashboard Admin menampilkan jumlah users, venue, transaksi, dan total pembayaran dari transaksi `selesai`.
- Dashboard Pemilik menampilkan jumlah venue, lapangan, transaksi, dan pendapatan dari transaksi `selesai` miliknya.
- Halaman rating Pemilik menampilkan `count` dan `avg` rating untuk venue miliknya.
- Halaman monitoring Admin/Pemilik memakai pagination dan eager loading.
- **Halaman laporan admin** (`GET /admin/laporan`) memakai Query Builder, bukan Eloquent: `join` ke `transaksi`, `lapangan`, `venue`, `jenis_lapangan`; `groupBy` per venue/jenis/bulan; dan `selectRaw` untuk `COUNT`, `SUM`, `AVG`, serta `to_char(tanggal_main, 'YYYY-MM')`.
- Filter rentang tanggal memakai `whereBetween('tanggal_main', [...])` dan hanya menghitung transaksi berstatus `lunas` atau `selesai`.

### 5.4 Alur Status Transaksi

```mermaid
stateDiagram-v2
    [*] --> pending: Booking online
    [*] --> pending: Booking manual pending
    [*] --> lunas: Booking manual lunas
    pending --> lunas: Pembayaran atau tandai lunas
    pending --> batal: Batal atau kedaluwarsa
    lunas --> batal: Batal oleh user/pemilik
    lunas --> selesai: Scheduler setelah jam main
    selesai --> [*]
    batal --> [*]

    note right of pending
        Online: kedaluwarsa 15 menit
        Offline: tanpa kedaluwarsa
    end note
```

| Status | Label tampilan | Arti |
| --- | --- | --- |
| `pending` | Belum Bayar | Transaksi menunggu pembayaran; online memiliki batas 15 menit |
| `lunas` | Lunas | Pembayaran sudah tercatat |
| `selesai` | Selesai | Jam bermain sudah lewat; transaksi ditutup |
| `batal` | Batal | Transaksi dibatalkan user/pemilik atau kedaluwarsa |

**Scheduler** di `routes/console.php` berjalan setiap menit:

- Transaksi `pending` dengan `kedaluwarsa_pada <= now()` diubah menjadi `batal` dan detailnya dihapus.
- Transaksi `lunas` yang jam selesainya sudah lewat diubah menjadi `selesai`.

Selain scheduler, pengecekan kedaluwarsa juga dilakukan saat user membuka detail transaksi atau halaman pembayaran.

#### Alur booking sederhana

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

---

## 6. Cara Instalasi dan Menjalankan Aplikasi

### 6.1 Prasyarat

- PHP 8.3+ dengan ekstensi `pdo_pgsql`, `intl`, `zip`, `bcmath`, `mbstring`, `openssl`, dan `fileinfo`
- Composer 2
- Node.js 22+ dan npm
- PostgreSQL 15+ (disarankan 18)
- Git

### 6.2 Langkah Instalasi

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

### 6.3 Konfigurasi Database PostgreSQL

Sesuaikan bagian database di `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=locarena
DB_USERNAME=postgres
DB_PASSWORD=
```

Buat database utama:

```bash
createdb -U postgres locarena
```

Atau melalui `psql`:

```sql
CREATE DATABASE locarena;
```


### 6.4 Migrasi dan Seeder

```bash
php artisan migrate --seed
php artisan storage:link
```

Untuk memulai dari database kosong:

```bash
php artisan migrate:fresh --seed
```


### 6.5 Build dan Jalankan

```bash
npm run build
php artisan serve
php artisan schedule:work
```

Buka [http://localhost:8000](http://localhost:8000).


### 6.6 Docker

Repositori menyediakan `Dockerfile` multi-stage dan `docker-compose.yml` untuk aplikasi + PostgreSQL 18.

Siapkan environment:

```bash
cp .env.example .env
php artisan key:generate
```

Jalankan:

```bash
docker compose up --build
```

Buka [http://localhost:8080](http://localhost:8080). Compose akan menjalankan PostgreSQL, menunggu healthcheck database, membangun image aplikasi, lalu menjalankan migrasi, seeding idempotent, optimasi, dan `php artisan serve` pada port `8080`.

Foto venue disimpan di volume `storage-public`; database disimpan di volume `db-data`.

```bash
docker compose down       # hentikan container
docker compose down -v    # hentikan + hapus volume database/foto
```

Alternatif tanpa Compose:

```bash
docker build -t locarena .
```

```bash
# Windows CMD (di PowerShell gunakan backtick ` atau tulis satu baris)
docker run --rm -p 8080:8080 ^
  --add-host=host.docker.internal:host-gateway ^
  -e APP_ENV=local ^
  -e APP_DEBUG=true ^
  -e APP_KEY="base64:ISI_APP_KEY" ^
  -e APP_URL=http://localhost:8080 ^
  -e DB_CONNECTION=pgsql ^
  -e DB_HOST=host.docker.internal ^
  -e DB_PORT=5432 ^
  -e DB_DATABASE=bookarena ^
  -e DB_USERNAME=postgres ^
  -e DB_PASSWORD=postgres ^
  locarena
```

Catatan:

- `docker compose` membaca `.env`; pastikan `APP_KEY` sudah terisi sebelum menjalankan compose.
- Di Windows/macOS, `host.docker.internal` biasanya sudah tersedia; flag `--add-host` berguna di Linux.
- `APP_KEY` dapat dibuat dengan `php artisan key:generate --show`.
- `Dockerfile` menjalankan migrasi, seeding, optimasi, lalu `php artisan serve` pada port `8080`.
- Untuk menjalankan scheduler di container terpisah, gunakan `php artisan schedule:work`.

---

## 7. Daftar Akun Seeder

| Role | Role UAS | Nama | Email | Password |
| --- | --- | --- | --- | --- |
| `admin` | Role 3 — Admin | Administrator | `admin@locarena.test` | `password` |
| `pemilik` | Role 2 — Pemilik | Budi Pemilik | `owner@locarena.test` | `password` |
| `pemilik` | Role 2 — Pemilik | Sari Pemilik | `owner2@locarena.test` | `password` |
| `user` | Role 1 — User | Andi Customer | `user@locarena.test` | `password` |
| `user` | Role 1 — User | Dewi Customer | `user2@locarena.test` | `password` |
| `user` | Role 1 — User | Rizky Customer | `user3@locarena.test` | `password` |

Catatan seeder:

- Semua password di-hash dengan `Hash::make('password')`.
- `DatabaseSeeder` membuat 3 role dan 6 akun di atas.
- Seeder data demo bersifat idempotent: jika `roles` sudah terisi, data demo dilewati.
- `php artisan db:seed --class=TransaksiSeeder` bersifat **destruktif** untuk data transaksi: seeder ini menghapus `rating`, `pembayaran`, `detail_transaksi`, dan `transaksi` sebelum membuat ulang data demo.
- Gunakan `php artisan migrate:fresh --seed` hanya jika ingin menghapus seluruh data.

---

## Lampiran 1 : Arsitektur

```mermaid
flowchart LR
  B(["Browser"]) --> A["Laravel 13<br/>Blade + Tailwind CSS"]
  A --> DB[("PostgreSQL")]
  A --> V[("storage/app/public")]
  S["Scheduler<br/>php artisan schedule:work"] --> A
  D["Dockerfile<br/>multi-stage"] -. build .-> A
  G["GitHub main"] -. deploy .-> A
```

Aplikasi dan scheduler dapat berjalan sebagai dua proses terpisah. Scheduler menangani pembatalan transaksi kedaluwarsa dan perubahan status transaksi setelah jam bermain selesai. Foto venue disimpan di disk `public` (`storage/app/public`) dan diakses melalui symlink `public/storage`.

---

## Lampiran 2 : Deployment

`Dockerfile` memakai dua stage:

1. **frontend** — Node 22 Alpine, `npm ci`, lalu `npm run build`.
2. **app** — PHP 8.4 CLI, ekstensi `pdo_pgsql`, `intl`, `zip`, `bcmath`, Composer, source Laravel, dan hasil build Vite.

Saat container berjalan, `CMD` melakukan:

- `php artisan migrate --force` (atau `migrate:fresh --seed --force` jika `RESET_DB=true`);
- `php artisan db:seed --force`;
- `php artisan optimize`;
- `php artisan serve --host=0.0.0.0 --port=${PORT:-8080}`.

Konfigurasi produksi yang dipakai:

| Variabel | Nilai |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | URL aplikasi |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` atau `DB_HOST`/`DB_PORT`/`DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD` | Kredensial PostgreSQL |
| `FILESYSTEM_DISK` | `public` |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |
| `QUEUE_CONNECTION` | `sync` |

Scheduled task yang perlu dijalankan di proses terpisah:

```bash
php artisan schedule:work
```

Tugas terjadwal:

- Membatalkan transaksi `pending` yang melewati batas pembayaran dan melepas slotnya.
- Mengubah transaksi `lunas` menjadi `selesai` setelah jam bermain berakhir.

### 2.1 Live Demo dan Deployment Railway

Live demo aktif di [locarena.up.railway.app](https://locarena.up.railway.app).

---
