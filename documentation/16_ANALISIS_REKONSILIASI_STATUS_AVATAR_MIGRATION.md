# ANALISIS REKONSILIASI: STATUS BOOKING, AVATAR, DAN RENCANA MIGRATION
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Tanggal Dibuat**: 2026-11-30
**Status**: ANALISIS SAJA — Tidak ada perubahan database atau kode

---

## BAGIAN 1: AUDIT DAN STANDARISASI STATUS BOOKING

### 1.1 Sumber Acuan

| Dokumen | Lokasi | Relevansi |
|---|---|---|
| State Machine Diagram | `references/draw io/StateMachine_BookingLapangan_P5_Kelompok7drawio (1).pdf` | Daur hidup status booking |
| Rancangan Database | `documentation/08_RANCANGAN_DATABASE.md` | Spesifikasi ENUM status |
| ERD 09 | `documentation/09_ERD.md` | Skema final tabel bookings & pembayarans |
| SRS FR-13, FR-14, NFR-16, NFR-19 | `documentation/01_ANALISIS_KEBUTUHAN_SRS.md` | Aturan bisnis status |

---

### 1.2 Status Booking yang Disetujui SRS & State Machine

Berdasarkan State Machine Diagram (file PDF), ERD 09, dan Rancangan Database 08, **5 status booking resmi** adalah:

| Status | Trigger | Deskripsi |
|---|---|---|
| `Pending` | `buatBooking()` — slot kosong tersedia | Status awal. Timer 15 menit mulai berjalan. Slot terblokir. |
| `Expired` | Scheduler otomatis — `batas_bayar < NOW()` | Pembayaran tidak diterima dalam 15 menit. Slot dilepas kembali. |
| `Confirmed` | Webhook gateway sukses / bukti manual disetujui pengelola | Pembayaran lunas. Booking aktif. |
| `Cancelled` | Pelanggan batalkan (≥ 2 jam sebelum main) atau bukti ditolak pengelola | Booking dibatalkan. Slot dilepas. |
| `Completed` | Scheduler otomatis — `tanggal + jam_selesai < NOW()` | Sesi bermain selesai. Arsip riwayat final. |

> **Catatan ERD 09**: ENUM(`'Pending'`, `'Expired'`, `'Confirmed'`, `'Cancelled'`, `'Completed'`)

---

### 1.3 Status Pembayaran yang Disetujui ERD 09

Tabel `pembayarans` (terpisah dari `bookings`) memiliki statusnya sendiri:

| Status | Trigger | Deskripsi |
|---|---|---|
| `Pending` | Record pembayaran baru dibuat | Belum ada tindakan dari pelanggan. |
| `Menunggu Verifikasi` | Pelanggan upload bukti transfer manual | Menunggu cek pengelola. |
| `Terverifikasi` | Pengelola klik Konfirmasi / webhook gateway sukses | Pembayaran sah. |
| `Ditolak` | Pengelola klik Tolak | Bukti tidak sah. |
| `Expired` | Pembayaran tidak diterima dalam batas waktu | Waktu habis. |

---

### 1.4 Temuan Inkonsistensi Kode vs Dokumen Resmi

#### A. AutoCompleteBookings.php

| Item | Nilai di Kode | Nilai Seharusnya (ERD 09) | Dampak |
|---|---|---|---|
| Status update | `'Selesai'` | `'Completed'` | Scheduler mengisi status yang tidak ada di ENUM → query filter status akan gagal menemukan data |
| Kolom waktu (filter) | `booking_date`, `end_time` | `tanggal`, `jam_selesai` | Nama kolom tidak sesuai skema ERD 09 |
| Notifikasi field | `user_id`, `title`, `message`, `type`, `link` | `id_user`, `judul`, `pesan`, `tipe_status` | Kolom tidak sesuai ERD 09 `notifikasis` |

#### B. AutoExpireBookings.php

| Item | Nilai di Kode | Nilai Seharusnya (ERD 09) | Dampak |
|---|---|---|---|
| Kolom filter | `expires_at` | `batas_bayar` | Filter scheduler tidak akan menemukan data |
| Update payment | `payment_status = 'Gagal'` | Tidak ada di `bookings` — kolom ini milik `pembayarans` | Kolom tidak ada / salah tabel setelah rekonsiliasi |
| Notifikasi field | `user_id`, `title`, `message`, `type`, `link` | `id_user`, `judul`, `pesan`, `tipe_status` | Kolom tidak sesuai ERD 09 |

#### C. BookingController.php

| Item | Nilai di Kode | Nilai Seharusnya (ERD 09) | Dampak |
|---|---|---|---|
| Kolom filter slot | `booking_date`, `start_time`, `end_time`, `lapangan_id`, `user_id`, `expires_at` | `tanggal`, `jam_mulai`, `jam_selesai`, `id_lapangan`, `id_pelanggan`, `batas_bayar` | Query tidak akan berjalan setelah rename kolom |
| Saat expire di-create | `payment_status = 'Batal'` | Update `pembayarans.status = 'Expired'` | Salah tabel/kolom |
| Filter getSlots | `whereIn('status', ['Pending', 'Confirmed', 'Selesai'])` | `whereIn('status', ['Pending', 'Confirmed'])` | `'Selesai'` tidak ada di ENUM — query salah |
| Booking::create | `booking_code`, `user_id`, `lapangan_id`, `booking_date`, `start_time`, `end_time`, `expires_at` | `kode_booking`, `id_pelanggan`, `id_lapangan`, `tanggal`, `jam_mulai`, `jam_selesai`, `batas_bayar` | Semua kolom perlu di-rename |

#### D. CheckoutController.php

| Item | Nilai di Kode | Nilai Seharusnya (ERD 09) | Dampak |
|---|---|---|---|
| Cek expired | `$booking->expires_at` | `$booking->batas_bayar` | Kolom tidak ditemukan setelah rename |
| Update status expire | `payment_status = 'Batal'` | `pembayarans.status = 'Expired'` | Salah tabel/kolom |
| Pembayaran QRIS | `payment_status = 'Lunas'` | `pembayarans.status = 'Terverifikasi'` | Nilai tidak sesuai ENUM pembayarans |
| Pembayaran QRIS | `payment_method`, `paid_at` | Kolom milik `pembayarans` | Perlu dipindah ke tabel `pembayarans` |

#### E. VerifikasiController.php (Pengelola)

| Item | Nilai di Kode | Nilai Seharusnya (ERD 09) | Dampak |
|---|---|---|---|
| Filter antrean | `payment_status = 'Menunggu Verifikasi'` | `pembayarans.status = 'Menunggu Verifikasi'` | Harus query ke tabel `pembayarans`, bukan `bookings` |
| Konfirmasi | `payment_status = 'Lunas'` | `pembayarans.status = 'Terverifikasi'` | Nilai `'Lunas'` tidak ada di ENUM `pembayarans` |
| Tolak | `payment_status = 'Ditolak'` | `pembayarans.status = 'Ditolak'` | Pindah tabel, nilai sudah benar |

---

### 1.5 Pemetaan Status Final yang Disetujui

#### Status `bookings.status` (5 nilai resmi):
```
Pending → Expired     (scheduler, batas_bayar terlewati)
Pending → Confirmed   (pembayaran berhasil)
Pending → Cancelled   (pelanggan batalkan / bukti ditolak)
Confirmed → Completed (scheduler, jam_selesai terlewati)
Confirmed → Cancelled (pelanggan batalkan ≥ 2 jam sebelum)
Confirmed → Confirmed (reschedule)
```

#### Status `pembayarans.status` (5 nilai resmi):
```
Pending → Menunggu Verifikasi  (upload bukti transfer manual)
Pending → Terverifikasi        (webhook gateway sukses)
Menunggu Verifikasi → Terverifikasi  (pengelola konfirmasi)
Menunggu Verifikasi → Ditolak        (pengelola tolak)
Pending → Expired              (scheduler, batas_bayar terlewati)
```

#### Nilai Status yang Harus Dihapus dari Kode:
| Nilai Salah | Lokasi | Pengganti |
|---|---|---|
| `'Selesai'` | `AutoCompleteBookings`, `BookingController` filter | `'Completed'` |
| `'Gagal'` | `AutoExpireBookings` | `pembayarans.status = 'Expired'` |
| `'Batal'` | `BookingController`, `CheckoutController` | `pembayarans.status = 'Expired'` |
| `'Lunas'` | `CheckoutController`, `VerifikasiController` | `pembayarans.status = 'Terverifikasi'` |
| `'Belum Bayar'` | `BookingController` create | `pembayarans.status = 'Pending'` |

---

## BAGIAN 2: AUDIT KOLOM `avatar` DI TABEL `users`

### 2.1 Pemeriksaan Menyeluruh

| Lokasi | Temuan | Kesimpulan |
|---|---|---|
| `database/migrations/0001_01_01_000000_create_users_table.php` | Belum ada kolom `avatar` | Ditambahkan via migration lain |
| `database/migrations/2026_11_27_000003_add_is_active_to_users_table.php` | Menambahkan `avatar VARCHAR(255) NULLABLE` | Migration sumber kolom avatar |
| `app/Models/User.php` baris 19 | `'avatar'` ada dalam `$fillable` | Dapat diisi, tapi tidak ada logic pengisian |
| `resources/views/**/*.blade.php` | **Tidak ada satupun view** yang me-render `<img src="{{ $user->avatar }}">` | Kolom tidak dirender di UI |
| `resources/views/layouts/app.blade.php` baris 133 | `strtoupper(substr(Auth::user()->name, 0, 2))` — menggunakan initial huruf | Avatar diganti dengan initial, bukan gambar |
| `app/Http/Controllers/**/*.php` | **Tidak ada satupun controller** yang mengisi atau membaca `avatar` | Tidak ada logic update/read avatar |
| Data di database (MySQL live) | Semua 6 user memiliki `avatar = NULL` | Belum pernah diisi sejak awal |
| ERD 09 (`documentation/09_ERD.md`) | Kolom `avatar` **tidak tercantum** | Bukan bagian dari rancangan resmi |
| Rancangan Database 08 | Kolom `avatar` **tidak tercantum** | Bukan bagian dari rancangan resmi |
| Figma (dari `04_KOMPARASI_FIGMA_VS_SRS.md`) | Profil user menggunakan initial huruf, bukan foto avatar | Desain tidak membutuhkan avatar |
| SRS | Tidak ada FR yang mewajibkan upload foto profil | Tidak ada kebutuhan fungsional |

### 2.2 Kesimpulan Audit Avatar

> **KESIMPULAN: Kolom `avatar` TIDAK DIBUTUHKAN dan AMAN DIHAPUS**

Alasan:
1. Tidak ada di ERD 09 dan Rancangan Database 08
2. Tidak ada di SRS (tidak ada FR upload foto profil)
3. Tidak dirender di satupun view (layout pakai initial huruf)
4. Tidak ada controller yang membaca atau mengisi nilai avatar
5. Semua data di DB = NULL (belum pernah digunakan sejak awal)
6. Figma menggunakan tampilan initial huruf, bukan gambar avatar

**Rekomendasi**: Hapus dari `User::$fillable` dan buat migration DROP COLUMN untuk menghapus dari database.

---

## BAGIAN 3: RENCANA MIGRATION REKONSILIASI

### 3.1 Kondisi Database Saat Ini vs ERD 09

#### Tabel `users`

| Kolom DB Saat Ini | Kolom ERD 09 | Tindakan |
|---|---|---|
| `id` | `id` | ✅ Sama |
| `name` | `nama` | 🔄 Rename |
| `email` | `email` | ✅ Sama |
| `email_verified_at` | *(tidak ada)* | ⚠️ Pertahankan (Laravel default, tidak merusak) |
| `password` | `password` | ✅ Sama |
| `role` ENUM('admin','pengelola','pelanggan') | `role` ENUM('pelanggan','pengelola','admin') | ✅ Sama (urutan tidak masalah) |
| `phone` | `no_telepon` | 🔄 Rename |
| `avatar` | *(tidak ada)* | ❌ Hapus |
| `remember_token` | *(tidak ada)* | ⚠️ Pertahankan (Laravel default) |
| `is_active` | `is_active` | ✅ Sama |
| `created_at`, `updated_at` | `created_at`, `updated_at` | ✅ Sama |

#### Tabel `lapangans`

| Kolom DB Saat Ini | Kolom ERD 09 | Tindakan |
|---|---|---|
| `id` | `id` | ✅ Sama |
| `user_id` | `id_pengelola` | 🔄 Rename |
| `name` | `nama_lapangan` | 🔄 Rename |
| `category` ENUM('Badminton') | *(tidak ada)* | ⚠️ Pertahankan atau hapus — perlu keputusan (hanya Badminton, mungkin redundan) |
| `price_per_hour` | `harga_sewa` | 🔄 Rename |
| `description` | `deskripsi` | 🔄 Rename |
| `tipe_lantai` | `tipe_lantai` | ✅ Sama |
| `is_indoor` | `is_indoor` | ✅ Sama |
| `jam_buka` | `jam_buka` | ✅ Sama |
| `jam_tutup` | `jam_tutup` | ✅ Sama |
| `hari_operasional` JSON | `hari_operasional` VARCHAR(50) | ⚠️ Tipe berbeda — DB pakai JSON array, ERD pakai VARCHAR. Perlu konversi data |
| `location` | *(tidak ada)* | ⚠️ Pertahankan (dipakai aktif di kode & view) |
| `image` | `foto_lapangan` | 🔄 Rename |
| `status` ENUM('Tersedia','Perbaikan','Tutup') | `is_aktif` BOOLEAN | ⚠️ Perlu keputusan — lihat Bagian 3.2 |
| `created_at`, `updated_at` | `created_at`, `updated_at` | ✅ Sama |

#### Tabel `bookings`

| Kolom DB Saat Ini | Kolom ERD 09 | Tindakan |
|---|---|---|
| `id` | `id` | ✅ Sama |
| `booking_code` | `kode_booking` | 🔄 Rename |
| `user_id` | `id_pelanggan` | 🔄 Rename |
| `lapangan_id` | `id_lapangan` | 🔄 Rename |
| `booking_date` | `tanggal` | 🔄 Rename |
| `start_time` | `jam_mulai` | 🔄 Rename |
| `end_time` | `jam_selesai` | 🔄 Rename |
| `duration_hours` | `total_durasi` | 🔄 Rename |
| `total_price` | `total_harga` | 🔄 Rename |
| `status` VARCHAR(50) | `status` ENUM(5 nilai) | 🔄 Ubah tipe + standarisasi nilai |
| `payment_status` VARCHAR(50) | *(tidak ada — pindah ke pembayarans)* | ❌ Hapus setelah pembayarans tersedia |
| `payment_method` VARCHAR(255) | *(tidak ada — pindah ke pembayarans)* | ❌ Hapus setelah pembayarans tersedia |
| `payment_proof` VARCHAR(255) | *(tidak ada — pindah ke pembayarans)* | ❌ Hapus setelah pembayarans tersedia |
| `paid_at` TIMESTAMP | *(tidak ada — pindah ke pembayarans)* | ❌ Hapus setelah pembayarans tersedia |
| `expires_at` TIMESTAMP | `batas_bayar` | 🔄 Rename |
| `notes` TEXT | `catatan` | 🔄 Rename |
| `created_at`, `updated_at` | `created_at`, `updated_at` | ✅ Sama |

#### Tabel `notifikasis`

| Kolom DB Saat Ini | Kolom ERD 09 | Tindakan |
|---|---|---|
| `id` | `id` | ✅ Sama |
| `user_id` | `id_user` | 🔄 Rename |
| *(tidak ada)* | `id_booking` | ➕ Tambah (FK nullable ke bookings) |
| `title` | `judul` | 🔄 Rename |
| `message` | `pesan` | 🔄 Rename |
| `type` | `tipe_status` | 🔄 Rename |
| `is_read` | `is_read` | ✅ Sama |
| `link` | *(tidak ada)* | ⚠️ Pertahankan sementara (dipakai aktif di view) |
| `created_at`, `updated_at` | `created_at`, `updated_at` | ✅ Sama |

#### Tabel `pembayarans` (BELUM ADA di DB)

| Kolom ERD 09 | Tindakan |
|---|---|
| `id` | ➕ Buat baru |
| `id_booking` FK UNIQUE | ➕ Buat baru |
| `metode` ENUM | ➕ Buat baru |
| `jumlah` DECIMAL | ➕ Buat baru |
| `status` ENUM(5 nilai) | ➕ Buat baru |
| `bukti_bayar` | ➕ Buat baru |
| `gateway_order_id` | ➕ Buat baru |
| `snap_token` | ➕ Buat baru |
| `gateway_response` JSON | ➕ Buat baru |
| `waktu_bayar` | ➕ Buat baru |
| `diverifikasi_oleh` FK | ➕ Buat baru |
| `catatan_verifikasi` | ➕ Buat baru |
| `created_at`, `updated_at` | ➕ Buat baru |

---

### 3.2 Poin Terbuka yang Perlu Keputusan User

#### Poin A: Kolom `status` vs `is_aktif` di `lapangans`

| Opsi | Skema | Dampak |
|---|---|---|
| **A** — Pertahankan ENUM | `status ENUM('Tersedia','Perbaikan','Tutup')` | Tidak ada perubahan. Granularitas `Perbaikan` ≠ `Tutup` terjaga. |
| **B** — Ganti ke BOOLEAN | `is_aktif BOOLEAN` | Semua lapangan `Tersedia` → `is_aktif=1`. `Perbaikan` dan `Tutup` hilang. Granularitas berkurang. |
| **C** — Keduanya | Tambah `is_aktif BOOLEAN` + pertahankan `status` ENUM | ERD 09 terpenuhi + backward compatible. Dua kolom sedikit redundan. |

**Data saat ini**: Semua 1 lapangan = `Tersedia` → migrasi ke opsi apapun aman dari sisi data.
**Rekomendasi**: Opsi **C** (keduanya) untuk memenuhi ERD 09 sekaligus mempertahankan operasional `Perbaikan`/`Tutup`.

#### Poin B: Kolom `category` di `lapangans`

Karena aplikasi sudah dipastikan **hanya Badminton**, kolom `category ENUM('Badminton')` dengan nilai hardcoded tidak lagi diperlukan.
**Rekomendasi**: Hapus kolom `category` dari tabel `lapangans`.

#### Poin C: `hari_operasional` — tipe JSON vs VARCHAR

- DB saat ini: JSON array `["Senin","Selasa",...]`
- ERD 09: `VARCHAR(50)` seperti `'Setiap hari'` atau `'Sen–Jum'`
- Data aktual: semua 7 hari operasional
**Rekomendasi**: Pertahankan tipe JSON (lebih fleksibel untuk render checkbox hari). Update kamus data ERD untuk menyesuaikan dengan implementasi.

---

### 3.3 Urutan Migration Rekonsiliasi (Rencana)

> **PENTING**: Migration berikut adalah RENCANA, belum akan dijalankan sebelum ada persetujuan.

```
Migration 1: 2026_11_30_001_reconcile_users_table
  - Rename: name → nama
  - Rename: phone → no_telepon
  - Drop: avatar
  - Pastikan: role, is_active, remember_token, email_verified_at tetap ada

Migration 2: 2026_11_30_002_reconcile_lapangans_table
  - Rename: user_id → id_pengelola
  - Rename: name → nama_lapangan
  - Rename: price_per_hour → harga_sewa
  - Rename: description → deskripsi
  - Rename: image → foto_lapangan
  - Drop: category (hanya Badminton, tidak perlu lagi)
  - Add: is_aktif BOOLEAN DEFAULT TRUE (untuk memenuhi ERD 09, Opsi C)
  - Pertahankan: status ENUM, location, hari_operasional JSON

Migration 3: 2026_11_30_003_reconcile_bookings_table
  - Rename: booking_code → kode_booking
  - Rename: user_id → id_pelanggan
  - Rename: lapangan_id → id_lapangan
  - Rename: booking_date → tanggal
  - Rename: start_time → jam_mulai
  - Rename: end_time → jam_selesai
  - Rename: duration_hours → total_durasi
  - Rename: total_price → total_harga
  - Rename: expires_at → batas_bayar
  - Rename: notes → catatan
  - Ubah: status VARCHAR(50) → ENUM(5 nilai resmi) + standarisasi data
  - Pertahankan: payment_status, payment_method, payment_proof, paid_at
    (akan dihapus SETELAH tabel pembayarans tersedia dan data dimigrasikan)

Migration 4: 2026_11_30_004_create_pembayarans_table
  - Buat tabel baru pembayarans sesuai ERD 09
  - Backfill data dari bookings (payment_status, payment_method, payment_proof, paid_at)
    ke kolom baru pembayarans untuk booking yang sudah ada

Migration 5: 2026_11_30_005_reconcile_notifikasis_table
  - Rename: user_id → id_user
  - Rename: title → judul
  - Rename: message → pesan
  - Rename: type → tipe_status
  - Add: id_booking BIGINT UNSIGNED NULLABLE FK → bookings(id) ON DELETE SET NULL
  - Pertahankan: link (dipakai aktif di view)

[OPSIONAL — setelah pembayarans terbukti berjalan]
Migration 6: 2026_11_30_006_cleanup_bookings_payment_columns
  - Drop: payment_status dari bookings
  - Drop: payment_method dari bookings
  - Drop: payment_proof dari bookings
  - Drop: paid_at dari bookings
```

---

### 3.4 Dampak Data per Migration

| Migration | Tabel | Jumlah Baris Terdampak | Risiko Data |
|---|---|---|---|
| 1 — users | `users` | 6 baris | RENDAH — rename kolom, drop NULL |
| 2 — lapangans | `lapangans` | 1 baris | RENDAH — rename + tambah kolom |
| 3 — bookings | `bookings` | 4 baris | SEDANG — rename + ubah tipe ENUM (perlu konversi nilai status) |
| 4 — pembayarans | `pembayarans` | 0 → 4 baris baru | RENDAH — tabel baru + backfill dari bookings |
| 5 — notifikasis | `notifikasis` | 6 baris | RENDAH — rename kolom + tambah FK |
| 6 — cleanup bookings | `bookings` | 4 baris | SEDANG — drop 4 kolom (data sudah dipindah ke pembayarans) |

#### Detail Konversi Status `bookings.status` (Migration 3):

| Nilai Saat Ini di DB | Konversi ke ENUM | Jumlah Baris |
|---|---|---|
| `'Confirmed'` | `'Confirmed'` ✅ | 3 baris |
| `'Pending'` | `'Pending'` ✅ | 1 baris |
| `'Cancelled'` | `'Cancelled'` ✅ | 0 baris (sudah terhapus dengan data non-Badminton) |

Semua nilai status yang ada di DB sudah sesuai dengan ENUM target — **tidak ada konversi data yang diperlukan**.

#### Detail Backfill ke `pembayarans` (Migration 4):

Dari 4 booking yang ada:

| booking_code | payment_status | payment_method | Backfill ke pembayarans.status |
|---|---|---|---|
| BKG-20261110-001 | Lunas | NULL | `Terverifikasi` |
| BKG-20261110-002 | Belum Bayar | NULL | `Pending` |
| BKG-TEST-MANUAL-497 | Lunas | Transfer Bank (BCA) | `Terverifikasi` |
| BKG-20261127-AOPIK | Lunas | QRIS Digital Payment (Instant) | `Terverifikasi` |

> **Catatan**: `'Lunas'` tidak ada di ENUM `pembayarans.status`. Nilai ini akan dikonversi ke `'Terverifikasi'` saat backfill.

---

### 3.5 Daftar File Kode yang Perlu Diupdate Setelah Migration

| File | Perubahan yang Diperlukan |
|---|---|
| `app/Models/Booking.php` | Rename `$fillable` sesuai nama kolom baru; hapus `payment_*`, `paid_at` setelah migration 6 |
| `app/Models/Lapangan.php` | Rename kolom di `$fillable`; update `$casts` untuk `hari_operasional` |
| `app/Models/User.php` | Hapus `'avatar'` dari `$fillable` |
| `app/Models/Notifikasi.php` | Rename `$fillable` (`user_id`→`id_user`, dll) |
| `app/Console/Commands/AutoCompleteBookings.php` | Fix kolom: `booking_date`→`tanggal`, `end_time`→`jam_selesai`; fix status: `'Selesai'`→`'Completed'`; fix notifikasi fields |
| `app/Console/Commands/AutoExpireBookings.php` | Fix kolom: `expires_at`→`batas_bayar`; hapus `payment_status = 'Gagal'`; pindah ke update `pembayarans.status = 'Expired'`; fix notifikasi fields |
| `app/Http/Controllers/Pelanggan/BookingController.php` | Rename semua kolom; fix status values; pindah logika payment ke `Pembayaran` model |
| `app/Http/Controllers/Pelanggan/CheckoutController.php` | Rename `expires_at`→`batas_bayar`; pindah payment fields ke tabel `pembayarans` |
| `app/Http/Controllers/Pengelola/VerifikasiController.php` | Query ke `pembayarans` bukan `bookings`; fix status values |
| `app/Http/Controllers/Pengelola/KelolaLapanganController.php` | Rename kolom: `name`→`nama_lapangan`, `price_per_hour`→`harga_sewa`, dll |
| Semua view blade | Rename accessor kolom sesuai nama baru |

---

## RINGKASAN KEPUTUSAN YANG DIPERLUKAN

Sebelum migration dapat dijalankan, diperlukan keputusan untuk:

| # | Topik | Opsi | Rekomendasi |
|---|---|---|---|
| 1 | `lapangans.status` vs `is_aktif` | A: Pertahankan ENUM / B: Ganti BOOLEAN / C: Keduanya | **C: Keduanya** |
| 2 | `lapangans.category` | Hapus (hanya Badminton) / Pertahankan | **Hapus** |
| 3 | `lapangans.hari_operasional` | JSON (pertahankan) / VARCHAR (sesuai ERD) | **JSON (pertahankan)** |
| 4 | `notifikasis.link` | Pertahankan / Ganti dengan `id_booking` FK | **Pertahankan sementara** |
| 5 | Urutan eksekusi migration | Satu per satu dengan persetujuan / Semua sekaligus | **Satu per satu** |
