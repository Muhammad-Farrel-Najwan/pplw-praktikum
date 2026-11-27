# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Sports Venue Booking Platform

**Versi:** 0.9
**Status:** Requirements Finalized (menunggu konfirmasi asumsi pada Bagian 13) – siap lanjut ke ERD dan database design
**Perubahan dari v0.8:**
- Publikasi Venue kini memerlukan persetujuan Admin, termasuk persetujuan ulang untuk perubahan nama, alamat, lokasi, dan foto.
- Ditambahkan booking manual/offline oleh Owner, manajemen akun, moderasi Admin (suspend dan audit log), serta halaman syarat dan ketentuan.
- Aturan baru: penonaktifan Field dan suspend oleh Admin membatalkan booking aktif dengan refund 100%.
- Ditetapkan: harga satu per jam per Field, jendela pemesanan 30 hari, biaya gateway ditanggung platform dari komisi.

---

## 1. Project Overview

### 1.1 Deskripsi
Sports Venue Booking Platform adalah aplikasi web yang memungkinkan pengguna mencari dan memesan lapangan olahraga secara online. Pemilik lapangan mengelola venue, lapangan, jadwal operasional, harga, dan memantau pemesanan. Admin menyetujui Venue, memantau aktivitas sistem, memproses payout, dan menangani refund yang gagal otomatis.

### 1.2 Tujuan
- Mempermudah pengguna menemukan dan memesan lapangan olahraga.
- Membantu pemilik mengelola venue, lapangan, dan pemesanan (online maupun offline).
- Menyediakan informasi ketersediaan jadwal secara aktual.
- Mencegah bentrok jadwal pemesanan.
- Menyediakan pembayaran DP maupun penuh, termasuk pelunasan online.
- Menyediakan pembatalan dan refund otomatis dengan aturan yang jelas.
- Menjaga kualitas konten melalui persetujuan Admin dan membangun kepercayaan melalui review dan rating.

### 1.3 Teknologi
- Backend: Laravel 13
- Database: PostgreSQL
- ORM: Eloquent
- Database Management: Laravel Migration dan Seeder
- Frontend: Blade, Tailwind CSS, Vanilla JavaScript
- Build Tool: Vite
- Payment Gateway: Midtrans
- Background processing: Laravel Scheduler dan Queue (driver database)
- Arsitektur: Laravel Fullstack Monolith

### 1.4 Di Luar Ruang Lingkup (Fase 1)
- Reschedule booking (User membatalkan lalu memesan ulang).
- Harga dinamis (weekday/weekend atau jam ramai); fase 1 satu harga per jam per Field.
- Promo, kupon, atau voucher.
- Pembayaran langsung terbagi ke rekening Owner (split payment).
- Metode pembayaran yang tidak mendukung refund otomatis (transfer bank/Virtual Account).
- Booking yang melewati tengah malam.
- Banyak zona waktu (fase 1 memakai satu zona waktu, lihat OI-13).
- Penanganan sengketa dan kompensasi no-show; User yang tidak datang tidak mendapat refund, dan sengketa ditangani Admin di luar sistem.
- Laporan pendapatan dan ekspor data (fase 1 hanya menampilkan saldo dan riwayat).

---

## 2. User Roles

### 2.1 Admin
Menyetujui atau menolak Venue, mengelola data utama, men-suspend Venue atau akun, memantau aktivitas platform, mencatat payout, dan menangani refund gagal.

### 2.2 Owner
Pemilik venue yang mengelola venue, lapangan, harga, fasilitas, jadwal operasional, pemesanan online dan offline, membalas review, dan melihat saldo pendapatan.

### 2.3 User
Pengguna yang mencari venue, memesan, membayar, membatalkan, dan memberi review.

---

## 3. Core Business Structure

**Owner → Venue → Field → Booking**

- Satu Owner memiliki banyak Venue.
- Satu Venue memiliki banyak Field.
- Satu Booking hanya berlaku untuk satu Field.
- Setiap Field memiliki kategori olahraga, harga per jam, dan jadwal ketersediaan masing-masing.
- Lokasi disimpan pada Venue; harga disimpan pada Field. Total harga disalin (snapshot) ke Booking saat dibuat sehingga perubahan harga tidak memengaruhi booking yang sudah ada.
- Foto Venue dan foto Field dikelola terpisah.
- Booking berasal dari dua sumber: `online` (User) dan `offline` (dibuat Owner).
- Review melekat pada Booking online (satu review per booking) dan ditampilkan pada Venue.

---

## 4. Functional Requirements

### FR-01 – Authentication dan Registration
- Registrasi dan login; saat registrasi pengguna memilih role User atau Owner.
- Logout.
- Akses halaman dibatasi berdasarkan role.
- Akun yang di-suspend tidak dapat login (lihat FR-23).

### FR-02 – Owner Contact Verification
- Owner wajib memverifikasi email dan nomor telepon menggunakan OTP.
- OTP memiliki batas waktu berlaku, dan percobaan serta permintaan ulang dibatasi.
- OTP tidak disimpan plaintext (disimpan sebagai hash).
- Status Owner menjadi Verified setelah email dan telepon terverifikasi, otomatis tanpa persetujuan Admin. Persetujuan Admin hanya berlaku untuk publikasi Venue (FR-05), bukan untuk verifikasi Owner.
- Tidak ada KTP maupun selfie.
- Owner belum terverifikasi boleh membuat dan mengedit Venue, tetapi tidak dapat mengajukan publikasi.
- Pengiriman OTP memakai lapisan abstraksi (interface/driver) agar provider dapat diganti:
  - Development: driver log atau Mailtrap.
  - Production email: SMTP.
  - Production telepon: provider gratis/berbiaya rendah, dipilih saat deployment (OI-11).

### FR-03 – Location Management
- Data Provinsi; satu Provinsi memiliki banyak Kota/Kabupaten.
- Venue terhubung dengan satu Kota/Kabupaten.
- Pencarian berdasarkan Provinsi dan Kota/Kabupaten.
- Sumber data wilayah untuk seeder ditentukan pada tahap implementasi.

### FR-04 – Sports Management
- Admin mengelola kategori olahraga (tabel `sports`).
- Setiap Field wajib memiliki tepat satu kategori (`sport_id`).

### FR-05 – Venue Management dan Publikasi
Owner dapat membuat dan mengubah Venue, mengunggah foto, mengatur alamat dan lokasi, serta mengelola fasilitas.

**Status Venue:** Draft, Pending Approval, Published, Rejected, Suspended (lihat 6.5).

**Syarat pengajuan publikasi:**
- Owner berstatus Verified.
- Alamat dan lokasi lengkap.
- Minimal 1 foto Venue.
- Minimal 1 Field aktif yang memiliki kategori, harga, dan jam operasional.

**Alur persetujuan:**
1. Owner mengajukan publikasi → status Pending Approval.
2. Admin menyetujui → Published; atau menolak dengan alasan wajib → Rejected.
3. Owner dapat memperbaiki Venue yang Rejected lalu mengajukan ulang.
4. Seluruh keputusan dicatat (siapa, kapan, alasan) pada `venue_approvals`.

**Perubahan setelah Published:**
- Perubahan **nama, alamat, lokasi (kota/kabupaten dan koordinat), dan foto** membuat permintaan perubahan (`venue_change_requests`) berstatus Pending. Data lama tetap tampil kepada publik sampai Admin menyetujui; bila ditolak, data lama tetap berlaku dan Owner diberi alasan.
- Perubahan lain (deskripsi, fasilitas, Field, harga, jam operasional) langsung berlaku.

### FR-06 – Field Management
Owner dapat menambah dan mengubah Field, mengatur kategori olahraga, harga per jam, foto, serta mengaktifkan atau menonaktifkan Field.

**Penonaktifan Field:**
- Sistem menampilkan daftar booking aktif yang terdampak dan meminta konfirmasi Owner.
- Setelah dikonfirmasi, seluruh booking online berstatus Confirmed pada Field tersebut otomatis Cancelled (`cancelled_by` = owner) dengan **refund 100%**, dan User menerima notifikasi.
- Booking Pending Payment pada Field tersebut dibatalkan tanpa refund (belum ada pembayaran).
- Booking offline pada Field tersebut dibatalkan tanpa refund.
- Penonaktifan membatalkan booking tanpa mengikuti batas H-1 (lihat OI-21).

### FR-07 – Facility Management
- Admin mengelola data fasilitas.
- Owner memilih fasilitas pada Venue atau Field sesuai rancangan data final.
- Relasi Field–Facility many-to-many.

### FR-08 – Operating Hours dan Penutupan
- Jam operasional per Field dan dapat berbeda tiap hari.
- Owner dapat menutup Field pada tanggal atau rentang waktu tertentu.
- **Penutupan tidak dapat dibuat pada rentang yang sudah memiliki booking aktif (Pending Payment atau Confirmed, online maupun offline).** Owner harus membatalkan booking tersebut terlebih dahulu sesuai FR-16, atau memilih rentang lain.
- Rentang operasional tidak boleh melewati tengah malam.

### FR-09 – Search dan Filter
Filter berdasarkan Provinsi, Kota/Kabupaten, kategori olahraga, tanggal, jam mulai, dan rentang harga. Hanya Venue Published dan Field aktif yang ditampilkan. Rating rata-rata dan jumlah review ditampilkan pada hasil pencarian dan halaman detail Venue.

### FR-10 – Booking
Alur:
1. User memilih Venue, Field, tanggal, jam mulai, dan durasi.
2. Sistem memeriksa ketersediaan dan menghitung total harga.
3. Sistem membuat reservasi sementara (Pending Payment).
4. User menyetujui syarat dan ketentuan (FR-24), memilih tipe pembayaran (DP 50% atau penuh 100%) dan metode pembayaran.
5. User menyelesaikan pembayaran.

Ketentuan jadwal:
- Durasi minimum 1 jam, bilangan bulat dalam jam penuh.
- Jam mulai tepat pada pergantian jam (mis. 08.00, 09.00) dan harus di masa depan.
- Jam selesai = jam mulai + durasi.
- Jam mulai dan selesai berada dalam jam operasional Field.
- **Pemesanan hanya untuk tanggal sampai 30 hari ke depan.**
- Ditolak bila bentrok dengan booking lain (online maupun offline) atau masuk periode penutupan.
- Pencegahan double booking dilakukan di sisi server dan di tingkat database (Bagian 9).
- Jumlah reservasi sementara per User tidak dibatasi; penyalahgunaan dicegah dengan rate limiting pada endpoint pembuatan booking dan masa berlaku 5 menit (OI-22).

### FR-11 – Payment
- Tipe pembayaran: DP 50% atau penuh 100%.
- **DP hanya tersedia bila booking dibuat lebih dari 2 jam sebelum jam mulai. Booking yang dibuat kurang dari atau sama dengan 2 jam sebelum jam mulai wajib bayar penuh.**
- Sistem mencatat nominal, tipe (dp, pelunasan, penuh), dan status tiap pembayaran.
- Status pembayaran berdasarkan hasil verifikasi backend (notifikasi/webhook Midtrans), bukan aksi frontend.
- Metode pembayaran dibatasi pada metode yang mendukung refund otomatis di Midtrans, yaitu kartu kredit, GoPay, ShopeePay, QRIS, dan Akulaku (daftar final dikonfirmasi saat integrasi, OI-14). Transfer bank/VA tidak ditawarkan.

**Batas waktu pembayaran awal:**
- 5 menit sejak reservasi sementara dibuat, berlaku untuk DP maupun penuh.
- Bila tidak terverifikasi dalam 5 menit, booking otomatis Expired dan slot dilepas.
- Waktu kedaluwarsa transaksi di Midtrans diset selaras (5 menit) agar tidak ada pembayaran masuk setelah slot dilepas.

**Pelunasan DP:**
- Sisa 50% dilunasi online melalui Midtrans (transaksi baru untuk sisa tagihan) dari tombol "Lunasi" pada detail booking.
- Batas pelunasan adalah **2 jam sebelum jam mulai**.
- Bila belum lunas pada batas tersebut: booking otomatis Cancelled (`cancelled_by` = system), slot dilepas, dan sistem merefund **50% dari nominal DP** yang telah dibayar. Sisanya ditahan platform.

### FR-12 – Automatic Booking Confirmation
- Booking otomatis Confirmed setelah pembayaran awal (DP atau penuh) terverifikasi.
- Booking tidak dikonfirmasi hanya karena User menekan tombol bayar.
- Callback/notifikasi pembayaran ditangani secara aman: verifikasi signature, idempotent, dan menangani notifikasi terlambat atau berulang.
- Pembayaran yang masuk setelah booking Expired otomatis ditandai untuk direfund penuh.

### FR-13 – Booking History
User dapat melihat daftar, detail, status booking, riwayat pembayaran, dan riwayat refund.

### FR-14 – Owner Monitoring
Owner dapat melihat daftar dan detail booking (online dan offline) pada Venue miliknya, memantau status pembayaran, kalender jadwal Field, riwayat pemesanan, serta saldo pendapatan (FR-20).

### FR-15 – Admin Monitoring
Admin mengelola kategori olahraga, lokasi, fasilitas; melihat data User dan Owner; memantau Venue, booking, pembayaran, refund, dan payout.

### FR-16 – Booking Cancellation
**Pembatalan oleh User**
- Hanya untuk booking online berstatus Confirmed.
- Batas akhir: **H-1** sebelum jam mulai (definisi pada OI-13). Booking yang dibuat setelah batas H-1 tidak dapat dibatalkan User.
- Dalam **30 menit sejak pembayaran pertama berhasil**: refund **100%** dari nominal yang sudah dibayar.
- Setelah 30 menit sampai batas H-1: refund dikurangi **biaya pembatalan 10%** dari nominal yang sudah dibayar.
- Slot dilepas setelah pembatalan.

**Pembatalan oleh Owner**
- Pembatalan manual hanya sampai **H-1** sebelum jam mulai.
- Refund **100%** kepada User (tanpa potongan), dibiayai oleh platform dari dana yang diterima.
- Owner wajib mengisi alasan pembatalan; User menerima notifikasi.
- Pengecualian: penonaktifan Field (FR-06) dan keputusan Admin (FR-23) membatalkan booking dengan refund 100% tanpa batas H-1.

**Pembatalan otomatis oleh sistem**
- Booking Expired (tidak dibayar dalam 5 menit): tidak ada refund (tidak ada pembayaran).
- Pelunasan DP tidak dilakukan sampai batas 2 jam sebelum jam mulai: lihat FR-11.

### FR-17 – Refund
- Refund dijalankan otomatis melalui Midtrans Refund API sesuai nominal hasil perhitungan FR-16, FR-11, FR-06, dan FR-23.
- Sistem harus mendukung refund parsial.
- Setiap refund memiliki status sendiri dan dicatat di tabel `refunds` (nominal, alasan, pemicu, refund key unik untuk mencegah refund ganda).
- Bila refund otomatis gagal, status menjadi Failed dan masuk antrean penanganan manual Admin (OI-16).
- Notifikasi diterima User saat refund dibuat dan saat berhasil.

### FR-18 – Review dan Rating
- Hanya User pemilik booking online berstatus Completed yang dapat memberi review.
- Satu review per booking: rating 1–5 dan komentar singkat.
- Owner dapat membalas satu kali per review.
- Rata-rata rating dan jumlah review ditampilkan pada Venue.
- Admin dapat menyembunyikan review yang melanggar ketentuan.

### FR-19 – Notifikasi Email
Email dikirim melalui queue untuk: konfirmasi booking, booking Expired, pengingat pelunasan (mis. 24 jam dan 3 jam sebelum batas), pembatalan, refund dibuat/berhasil/gagal, hasil persetujuan Venue dan permintaan perubahan, serta balasan Owner atas review.

### FR-20 – Owner Earnings dan Payout
- Seluruh pembayaran masuk ke akun Midtrans platform.
- Platform memotong komisi persentase dari pembayaran yang berhasil (besaran ditentukan, OI-12).
- **Biaya transaksi Midtrans ditanggung platform dari komisi.** Harga yang dibayar User tidak ditambah biaya layanan.
- Sistem mencatat saldo Owner: pendapatan dari booking Completed dikurangi komisi.
- Booking offline tidak dikenai komisi dan tidak masuk saldo.
- Booking yang dibatalkan: pendapatan dihitung ulang; dana yang ditahan akibat pembatalan (mis. biaya 10%, sisa DP gagal lunas) menjadi milik platform (OI-12).
- Admin mencatat payout manual ke Owner pada tabel `owner_payouts` (nominal, tanggal, referensi transfer).

### FR-21 – Manual (Offline) Booking oleh Owner
- Owner dapat memblokir slot untuk pelanggan walk-in atau pemesanan di luar sistem: memilih Field, tanggal, jam mulai, durasi, nama pelanggan, dan catatan opsional.
- Aturan jadwal sama dengan FR-10 (jam operasional, bentrok, penutupan, jendela 30 hari, jam mulai tepat jam).
- Status langsung Confirmed dengan `source` = offline; tanpa pembayaran, komisi, refund, maupun review.
- Slot langsung tidak tersedia bagi User.
- Owner dapat membatalkan booking offline kapan saja sebelum jam mulai tanpa refund; setelah jam selesai, status otomatis Completed.

### FR-22 – Account Management
- Lupa dan reset password melalui email.
- Pengguna dapat mengubah profil.
- Perubahan email atau nomor telepon wajib verifikasi OTP ulang; selama belum berhasil, nilai lama tetap dipakai.

### FR-23 – Admin Moderation
- Admin menyetujui atau menolak pengajuan Venue dan permintaan perubahan Venue (FR-05).
- Admin dapat men-suspend dan mengaktifkan kembali Venue maupun akun (User atau Owner) beserta alasan.
- **Suspend Venue**: Venue tidak tampil, booking online Confirmed otomatis Cancelled (`cancelled_by` = admin) dengan refund 100% tanpa batas H-1; booking Pending Payment dibatalkan tanpa refund; booking offline dibatalkan.
- **Suspend Owner** men-suspend seluruh Venue miliknya dengan perlakuan yang sama.
- **Suspend User** membatalkan booking Confirmed miliknya dengan refund 100% dan membatalkan reservasi Pending.
- Admin dapat menyembunyikan review (FR-18).
- Setiap tindakan Admin dicatat pada `audit_logs` (pelaku, aksi, objek, waktu, alasan).

### FR-24 – Syarat dan Ketentuan
- Halaman syarat dan ketentuan serta kebijakan pembatalan/refund tersedia untuk publik.
- Ringkasan kebijakan pembatalan ditampilkan sebelum User membayar, dan persetujuan dicatat pada booking (`terms_accepted_at`).

---

## 5. Business Rules

1. Setiap akun memiliki satu role: Admin, Owner, atau User.
2. Satu Owner memiliki banyak Venue; satu Venue memiliki banyak Field; satu Booking berlaku untuk satu Field.
3. Setiap Field memiliki satu kategori olahraga yang dikelola Admin.
4. Owner wajib memverifikasi email dan telepon; Owner belum terverifikasi dapat membuat/mengedit tetapi tidak dapat mengajukan publikasi Venue.
5. Venue baru dapat Published setelah disetujui Admin; perubahan nama, alamat, lokasi, dan foto pada Venue Published perlu persetujuan Admin.
6. Hanya Venue Published dan Field aktif yang dapat dipesan.
7. Harga ditentukan pada tingkat Field, satu harga per jam; total harga disalin ke Booking saat dibuat.
8. Durasi booking minimal 1 jam, kelipatan jam penuh; jam mulai tepat pergantian jam dan di masa depan.
9. Pemesanan hanya sampai 30 hari ke depan.
10. Jadwal harus dalam jam operasional Field, tidak bentrok (online maupun offline), dan tidak pada periode penutupan.
11. Penutupan Field tidak dapat dibuat pada rentang yang masih memiliki booking aktif.
12. User dapat memilih DP 50% atau penuh 100%; DP hanya untuk booking yang dibuat lebih dari 2 jam sebelum jam mulai.
13. Reservasi sementara memiliki batas pembayaran 5 menit; lewat itu booking Expired dan slot dilepas.
14. Booking Confirmed setelah pembayaran awal terverifikasi.
15. Pelunasan DP online, batas 2 jam sebelum jam mulai; gagal lunas → Cancelled dan refund 50% dari DP.
16. User dapat membatalkan sampai H-1: refund 100% dalam 30 menit sejak pembayaran pertama berhasil, setelahnya dipotong 10%.
17. Owner dapat membatalkan manual sampai H-1 dengan refund 100% kepada User.
18. Penonaktifan Field, suspend Venue, dan suspend akun membatalkan booking aktif dengan refund 100%, tanpa batas H-1.
19. Booking tidak dapat dijadwal ulang; pembatalan lalu pemesanan baru.
20. Metode bayar dibatasi pada metode yang dapat direfund otomatis.
21. Review hanya untuk booking online Completed, satu per booking; Owner dapat membalas satu kali.
22. Booking Confirmed menjadi Completed otomatis setelah jam selesai terlewati.
23. Booking offline dibuat Owner, tanpa pembayaran, komisi, refund, atau review.
24. Biaya Midtrans ditanggung platform dari komisi.
25. User hanya dapat mengakses data booking miliknya; Owner hanya data Venue miliknya.
26. Nominal uang disimpan sebagai bilangan bulat rupiah; potongan dan refund dibulatkan ke rupiah terdekat.
27. Setiap tindakan Admin dicatat pada audit log.

---

## 6. Status

### 6.1 Booking Status

| Status | Keterangan |
|---|---|
| Pending Payment | Reservasi sementara menunggu pembayaran awal (maks. 5 menit); hanya booking online |
| Confirmed | Pembayaran awal terverifikasi (DP atau penuh), atau booking offline yang dibuat Owner |
| Expired | Batas pembayaran awal habis |
| Cancelled | Dibatalkan; menyimpan `cancelled_by` (user, owner, admin, system) dan alasan |
| Completed | Jam selesai terlewati dan booking berstatus Confirmed |

### 6.2 Payment Status

| Status | Keterangan |
|---|---|
| Pending | Menunggu pembayaran |
| Success | Pembayaran berhasil terverifikasi |
| Failed | Pembayaran gagal |
| Expired | Batas waktu pembayaran habis |

Tipe pembayaran: `dp`, `settlement` (pelunasan), `full`.

### 6.3 Refund Status

| Status | Keterangan |
|---|---|
| Pending | Refund dibuat, belum dikirim ke gateway |
| Processing | Dikirim ke gateway, menunggu konfirmasi |
| Success | Berhasil dikonfirmasi |
| Failed | Gagal otomatis, menunggu penanganan Admin |

### 6.4 Ringkasan Perhitungan Refund (contoh total Rp200.000)

| Skenario | Sudah dibayar | Refund |
|---|---|---|
| User batal ≤ 30 menit setelah bayar penuh | Rp200.000 | Rp200.000 (100%) |
| User batal > 30 menit, sebelum H-1, bayar penuh | Rp200.000 | Rp180.000 (potong 10%) |
| User batal > 30 menit, sebelum H-1, baru DP | Rp100.000 | Rp90.000 (potong 10%) |
| Owner batal manual sebelum H-1 | Rp200.000 | Rp200.000 (100%) |
| Field dinonaktifkan Owner / Venue atau akun di-suspend Admin | Rp200.000 | Rp200.000 (100%) |
| DP tidak dilunasi 2 jam sebelum main | Rp100.000 | Rp50.000 (50% dari DP) |
| Booking Expired | Rp0 | Tidak ada |

### 6.5 Venue Status

| Status | Keterangan |
|---|---|
| Draft | Sedang disusun Owner; tidak tampil publik |
| Pending Approval | Diajukan, menunggu keputusan Admin |
| Published | Disetujui dan dapat dipesan |
| Rejected | Ditolak Admin dengan alasan; dapat diperbaiki dan diajukan ulang |
| Suspended | Dinonaktifkan Admin; tidak tampil dan tidak dapat dipesan |

---

## 7. Proposed Database Structure

| Tabel | Fungsi |
|---|---|
| users | Akun, role, status verifikasi Owner, status suspend |
| contact_verifications | OTP email/telepon (hash, kedaluwarsa, percobaan) |
| provinces, cities | Data lokasi |
| sports | Kategori olahraga |
| venues, venue_photos | Venue (dengan status) dan fotonya |
| venue_approvals | Riwayat pengajuan dan keputusan Admin |
| venue_change_requests | Permintaan perubahan nama, alamat, lokasi, foto saat Published |
| fields, field_photos | Lapangan dan fotonya |
| facilities, field_facility | Fasilitas dan relasinya |
| operating_hours | Jam operasional per Field |
| field_closures | Penutupan Field |
| bookings | Pemesanan: `source`, `user_id` (nullable untuk offline), `customer_name`, `total_price`, `start_at`, `end_at`, status, `cancelled_by`, alasan, `expires_at`, `terms_accepted_at` |
| payments | Transaksi pembayaran (dp/settlement/full) dan hasil notifikasi gateway |
| refunds | Refund per booking dengan refund key unik |
| reviews | Review dan rating, balasan Owner, status sembunyi |
| owner_payouts | Pencatatan payout manual |
| audit_logs | Jejak tindakan Admin |
| notifications / jobs | Notifikasi dan queue |

Catatan:
- OTP tidak boleh disimpan plaintext.
- Tabel `bookings` memuat `start_at` dan `end_at` untuk mendukung constraint anti-bentrok.
- Struktur final ditetapkan pada tahap ERD.

---

## 8. Entity Relationships

- User (Owner) memiliki banyak Venue; Venue dimiliki satu User.
- Venue berada di satu City; City berada di satu Province.
- Venue memiliki banyak Venue Photos, banyak Field, banyak Venue Approvals, dan banyak Venue Change Requests.
- Field berada pada satu Venue, memiliki satu Sport, banyak Field Photos, banyak Operating Hours, banyak Field Closures, dan banyak Booking.
- Field dan Facility berelasi many-to-many.
- User memiliki banyak Booking online; Booking offline dibuat oleh Owner dan tidak terkait User pemesan.
- Booking berlaku untuk satu Field, memiliki banyak Payment dan banyak Refund (khusus online).
- Booking online memiliki maksimal satu Review.
- Owner memiliki banyak Owner Payout.
- Admin memiliki banyak Audit Log.

---

## 9. Non-Functional Requirements

### Security
- Password di-hash; akses dibatasi berdasarkan role; validasi di server.
- Webhook Midtrans diverifikasi (signature) dan idempotent.
- Server key Midtrans disimpan di environment, bukan di kode.
- Mencegah akses data milik pengguna lain (policy/authorization).
- Rate limiting pada login, OTP, dan pembuatan booking.

### Performance
- Pencarian Venue dan ketersediaan jadwal responsif; index pada kolom pencarian dan jadwal.
- Hindari N+1 query (eager loading).

### Reliability
- **Pencegahan double booking di tingkat database**, misalnya exclusion constraint PostgreSQL (rentang waktu per Field untuk booking aktif, online dan offline) ditambah transaksi dan locking pada pembuatan booking.
- Scheduler berjalan tiap menit untuk: meng-expire booking Pending Payment, membatalkan booking DP yang gagal lunas, menandai booking Completed, dan mengirim pengingat.
- Perubahan status booking selalu konsisten dengan status pembayaran dan refund (dalam satu transaksi database).
- Pembatalan massal (nonaktif Field, suspend) diproses lewat queue, per booking, dengan refund idempotent.
- Operasi refund idempotent (refund key unik) untuk mencegah refund ganda.
- Pembayaran terlambat atau gagal ditangani (FR-12).

### Media
- Format foto JPG, PNG, atau WebP; ukuran maksimal 2 MB per file; maksimal 10 foto per Venue dan 5 foto per Field; disimpan pada disk storage Laravel (default, dapat diubah).

### Operasional
- Production membutuhkan cron untuk scheduler dan process manager (mis. Supervisor) untuk queue worker.
- Development webhook Midtrans membutuhkan URL publik (tunnel).
- Backup database berkala, logging error, dan pemantauan antrean refund.

### Maintainability
- Business logic di service/action class, bukan di View atau Controller.
- Migration untuk seluruh struktur database; kode mudah dikembangkan.
- Integrasi payment di balik interface agar gateway dapat diganti.

---

## 10. Testing Requirements

1. Registrasi User dan Owner; login berdasarkan role; akun suspend ditolak login.
2. Verifikasi OTP email dan telepon (kedaluwarsa, batas percobaan, batas kirim ulang); lupa password; ganti email/telepon dengan OTP.
3. Owner belum Verified tidak dapat mengajukan publikasi Venue.
4. Alur persetujuan Venue: ajukan, setujui, tolak dengan alasan, perbaiki dan ajukan ulang.
5. Perubahan nama/alamat/lokasi/foto pada Venue Published menunggu persetujuan dan data lama tetap tampil; perubahan lain langsung berlaku.
6. CRUD Venue, Field, kategori olahraga, fasilitas; pengaturan jam operasional.
7. Penutupan Field ditolak bila ada booking aktif pada rentang tersebut.
8. Penonaktifan Field membatalkan booking aktif dengan refund 100%.
9. Validasi durasi, jam mulai, jam selesai, jam operasional, dan jendela 30 hari.
10. Pemeriksaan ketersediaan dan pencegahan double booking (termasuk dua permintaan bersamaan, serta online vs offline).
11. Booking offline oleh Owner: bentrok ditolak, tanpa pembayaran/komisi, dapat dibatalkan tanpa refund.
12. Pembayaran DP dan penuh; DP ditolak bila booking dibuat ≤ 2 jam sebelum mulai.
13. Booking otomatis Confirmed setelah pembayaran terverifikasi; tidak Confirmed hanya dari aksi frontend.
14. Webhook: signature tidak valid ditolak, notifikasi ganda tidak memproses dua kali, notifikasi terlambat setelah Expired memicu refund penuh.
15. Booking Expired setelah 5 menit dan slot tersedia kembali.
16. Pelunasan DP online; gagal lunas pada batas 2 jam → Cancelled dan refund 50% dari DP.
17. Pembatalan User: ≤ 30 menit (refund 100%), > 30 menit (potong 10%), setelah batas H-1 (ditolak).
18. Pembatalan Owner manual sampai H-1 dengan refund 100%; setelah H-1 ditolak.
19. Suspend Venue/akun membatalkan booking aktif dengan refund 100%; tindakan tercatat di audit log.
20. Refund parsial, refund gagal masuk antrean Admin, refund key mencegah refund ganda.
21. Booking Completed otomatis setelah jam selesai.
22. Review: hanya booking online Completed, satu per booking, balasan Owner satu kali, Admin dapat menyembunyikan.
23. Notifikasi email terkirim pada setiap kejadian pada FR-19.
24. Perhitungan saldo Owner, komisi, dan pencatatan payout.
25. Persetujuan syarat dan ketentuan tercatat sebelum pembayaran.
26. Otorisasi: User tidak dapat mengakses booking pengguna lain; Owner tidak dapat mengakses Venue Owner lain.
27. Rate limiting pembuatan booking aktif.

---

## 11. Development Roadmap

1. Finalisasi kebutuhan (dokumen ini) dan konfirmasi asumsi Bagian 13.
2. Perancangan database dan ERD.
3. Setup project Laravel dan PostgreSQL.
4. Migration dan seeder.
5. Model dan relasi.
6. Authentication, role access, dan manajemen akun.
7. Owner contact verification (OTP, driver abstraksi).
8. Venue dan Field management.
9. Persetujuan Venue oleh Admin dan permintaan perubahan.
10. Landing page dan pencarian Venue.
11. Booking system (constraint anti-bentrok, scheduler expire) dan booking offline Owner.
12. Payment integration Midtrans (Snap, webhook, pelunasan).
13. Pembatalan dan refund otomatis, termasuk pembatalan massal.
14. User dashboard dan review/rating.
15. Owner dashboard (monitoring, kalender, saldo, balasan review).
16. Admin dashboard (monitoring, moderasi, suspend, payout, antrean refund gagal, audit log).
17. Notifikasi email dan halaman syarat dan ketentuan.
18. Testing dan perbaikan.
19. Deployment.

---

## 12. Open Issues

| ID | Pembahasan | Keputusan | Status |
|---|---|---|---|
| OI-01 | Struktur Venue dan Field | Satu Owner banyak Venue; satu Venue banyak Field | Approved |
| OI-02 | Kategori olahraga | Dikelola Admin; satu kategori per Field | Approved |
| OI-03 | Registrasi Owner | Boleh membuat Venue sebelum verifikasi, belum dapat mengajukan publikasi | Approved |
| OI-04 | Verifikasi Owner | Email dan telepon via OTP otomatis | Approved |
| OI-05 | Durasi Booking | Minimal 1 jam, kelipatan jam penuh, mulai tepat pergantian jam | Approved |
| OI-06 | Batas pembayaran awal | 5 menit; otomatis Expired dan slot dilepas | Approved |
| OI-07 | Batas waktu pelunasan DP | 2 jam sebelum jam mulai; online via Midtrans; gagal lunas → Cancelled, refund 50% dari DP | Approved |
| OI-08 | Pembatalan booking | User sampai H-1 (refund 100% dalam 30 menit, lalu potong 10%); Owner sampai H-1 dengan refund 100% | Approved |
| OI-09 | Refund | Otomatis via gateway; metode bayar dibatasi pada yang mendukung refund | Approved |
| OI-10 | Payment gateway | Midtrans | Approved |
| OI-11 | Provider OTP telepon | Dipilih yang gratis; belum ada provider tetap. Development memakai driver log | Pending |
| OI-12 | Persentase komisi platform dan status dana yang ditahan | Persentase belum ditentukan; asumsi dana tertahan (biaya 10%, sisa DP gagal lunas) menjadi milik platform; cek biaya Midtrans agar komisi cukup | Pending |
| OI-13 | Definisi teknis H-1, titik awal hitungan 30 menit, dan zona waktu | Asumsi: H-1 = 24 jam sebelum jam mulai; 30 menit dihitung dari pembayaran pertama berhasil; satu zona waktu (Asia/Jakarta) | Perlu konfirmasi |
| OI-14 | Daftar final metode bayar | Kandidat: kartu kredit, GoPay, ShopeePay, QRIS, Akulaku; dikonfirmasi saat integrasi dan uji sandbox, termasuk dukungan refund parsial | Pending |
| OI-15 | Kebijakan refund pembatalan Owner | Asumsi 100% kepada User, ditanggung platform | Perlu konfirmasi |
| OI-16 | Penanganan refund gagal | Asumsi: status Failed masuk antrean manual Admin | Perlu konfirmasi |
| OI-17 | Reschedule | Tidak didukung di fase 1 | Approved |
| OI-18 | Review dan rating | Satu per booking Completed; Owner dapat membalas satu kali | Approved |
| OI-19 | Notifikasi | Email via queue | Approved |
| OI-20 | Dana dan payout Owner | Dana masuk ke platform; payout manual dicatat Admin | Approved |
| OI-21 | Penonaktifan Field membatalkan booking tanpa batas H-1 | Sesuai permintaan: batal dan refund 100%. Risiko: Owner dapat menghindari batas H-1 dengan menonaktifkan Field; alternatif: booking dalam batas H-1 tetap berlaku. Juga berbeda dengan penutupan Field yang diblokir bila ada booking aktif | Perlu konfirmasi |
| OI-22 | Jumlah reservasi sementara per User | Tidak dibatasi; mitigasi rate limiting dan masa berlaku 5 menit. Risiko penguncian slot oleh satu akun | Approved (dengan risiko) |
| OI-23 | Publikasi Venue | Perlu persetujuan Admin; syarat minimal pengajuan ditetapkan | Approved |
| OI-24 | Persetujuan ulang perubahan Venue | Berlaku untuk nama, alamat, lokasi, dan foto | Approved |
| OI-25 | Booking offline | Owner dapat membuat dan memblokir slot manual | Approved |
| OI-26 | Model harga | Satu harga per jam per Field; harga dinamis ditunda | Approved |
| OI-27 | Jendela pemesanan | 30 hari ke depan | Approved |
| OI-28 | Suspend Venue atau akun | Booking aktif dibatalkan otomatis dengan refund 100% | Approved |
| OI-29 | Biaya gateway | Ditanggung platform dari komisi | Approved |

---

## 13. Asumsi yang Perlu Dikonfirmasi

1. **H-1** diartikan 24 jam sebelum jam mulai (alternatif: akhir hari sebelum tanggal main).
2. Hitungan **30 menit** dimulai dari pembayaran pertama yang berhasil (DP atau penuh), bukan dari tiap pembayaran.
3. Booking yang dibuat setelah batas H-1 tidak dapat dibatalkan User.
4. Biaya 10% dihitung dari nominal yang sudah dibayar saat pembatalan, bukan dari total harga.
5. Refund parsial 50% atas DP gagal lunas berarti User menerima 25% dari total harga, platform menahan 25%.
6. Pembatalan manual Owner menghasilkan refund 100% tanpa potongan.
7. Penonaktifan Field membatalkan seluruh booking aktif, termasuk yang berada dalam batas H-1 (OI-21).
8. Suspend User membatalkan booking miliknya dengan refund 100%.
9. Dana yang ditahan akibat pembatalan menjadi milik platform, bukan Owner.
10. Batas foto (2 MB, 10 foto Venue, 5 foto Field) dan format JPG/PNG/WebP adalah nilai awal yang dapat diubah.
11. Seluruh waktu memakai satu zona waktu (Asia/Jakarta).

---

## 14. Project Principles

1. Ruang lingkup realistis dan dapat diselesaikan.
2. Alur pemesanan sederhana bagi pengguna.
3. Setiap Field memiliki jadwal dan harga sendiri.
4. Ketersediaan jadwal diperiksa di sisi server dan dijaga oleh constraint database.
5. Pembayaran diverifikasi sebelum booking dikonfirmasi.
6. Sistem mencegah dua pengguna memesan slot yang sama, termasuk dengan booking offline.
7. Aturan uang (potongan, refund, komisi) transparan, tercatat, dan dapat diaudit.
8. Tindakan Admin selalu tercatat.
9. Pengembangan bertahap berdasarkan kebutuhan yang telah disepakati.

---

## 15. Referensi Teknis

- Midtrans Refund: refund otomatis hanya untuk kartu kredit, GoPay, ShopeePay, QRIS, dan Akulaku; metode lain dikembalikan manual oleh merchant (https://docs.midtrans.com/docs/how-can-i-refund-transaction).
- Midtrans Refund API: https://docs.midtrans.com/reference/refund-transaction
