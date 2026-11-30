# LAPORAN RENCANA MIGRATION REKONSILIASI
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Tanggal**: 2026-11-30 | **Status**: SIAP REVIEW — Belum Dijalankan

---

## 1. DAFTAR FILE MIGRATION

### Migration Lama (Sudah Jalan — JANGAN Diubah)

| File | Tujuan | Status |
|---|---|---|
| `0001_01_01_000000_create_users_table.php` | Buat tabel users + password_reset_tokens + sessions | ✅ Sudah jalan |
| `0001_01_01_000001_create_cache_table.php` | Buat tabel cache, cache_locks | ✅ Sudah jalan |
| `0001_01_01_000002_create_jobs_table.php` | Buat tabel jobs, job_batches, failed_jobs | ✅ Sudah jalan |
| `2026_11_27_000001_create_notifikasis_table.php` | Buat tabel notifikasis (awal) | ✅ Sudah jalan |
| `2026_11_27_000002_add_detail_columns_to_lapangans_table.php` | Tambah tipe_lantai, is_indoor, jam_buka, jam_tutup, hari_operasional | ✅ Sudah jalan |
| `2026_11_27_000003_add_is_active_to_users_table.php` | Tambah is_active, phone, avatar, role ke users | ✅ Sudah jalan |

### Migration Baru (Siap Dijalankan — MENUNGGU PERSETUJUAN)

| File | Tujuan | Urutan |
|---|---|---|
| `2026_11_30_000001_reconcile_users_table.php` | Rename + drop kolom users | M1 |
| `2026_11_30_000002_reconcile_lapangans_table.php` | Rename + drop + tambah kolom lapangans | M2 |
| `2026_11_30_000003_reconcile_bookings_table.php` | Rename + ubah tipe status bookings | M3 |
| `2026_11_30_000004_create_pembayarans_table.php` | Buat tabel pembayarans + backfill data | M4 |
| `2026_11_30_000005_reconcile_notifikasis_table.php` | Rename + tambah id_booking FK notifikasis | M5 |

---

## 2. PERUBAHAN STRUKTUR PER TABEL

### 2.1 Tabel `users`

| Kolom Sebelum | Kolom Sesudah | Aksi |
|---|---|---|
| `id` | `id` | ✅ Tidak berubah |
| `name` | `nama` | 🔄 Rename |
| `email` | `email` | ✅ Tidak berubah |
| `email_verified_at` | `email_verified_at` | ✅ Dipertahankan |
| `password` | `password` | ✅ Tidak berubah |
| `phone` | `no_telepon` | 🔄 Rename |
| `avatar` | *(dihapus)* | ❌ Drop |
| `role` | `role` | ✅ Tidak berubah |
| `is_active` | `is_active` | ✅ Tidak berubah |
| `remember_token` | `remember_token` | ✅ Dipertahankan |
| `created_at`, `updated_at` | `created_at`, `updated_at` | ✅ Tidak berubah |

**Data terdampak**: 6 baris | **Risiko kehilangan data**: NOL (avatar semua NULL)

---

### 2.2 Tabel `lapangans`

| Kolom Sebelum | Kolom Sesudah | Aksi |
|---|---|---|
| `id` | `id` | ✅ Tidak berubah |
| `user_id` | `id_pengelola` | 🔄 Rename |
| `name` | `nama_lapangan` | 🔄 Rename |
| `category` | *(dihapus)* | ❌ Drop (hanya Badminton, tidak diperlukan) |
| `price_per_hour` | `harga_sewa` | 🔄 Rename |
| `description` | `deskripsi` | 🔄 Rename |
| `location` | `location` | ✅ Dipertahankan |
| `image` | `foto_lapangan` | 🔄 Rename |
| `status` ENUM(3) | `status` ENUM(3) | ✅ Tidak berubah |
| *(belum ada)* | `is_aktif` BOOLEAN DEFAULT TRUE | ➕ Tambah baru |
| `tipe_lantai` | `tipe_lantai` | ✅ Tidak berubah |
| `is_indoor` | `is_indoor` | ✅ Tidak berubah |
| `jam_buka` | `jam_buka` | ✅ Tidak berubah |
| `jam_tutup` | `jam_tutup` | ✅ Tidak berubah |
| `hari_operasional` JSON | `hari_operasional` JSON | ✅ Tidak berubah (tipe JSON dipertahankan) |
| `created_at`, `updated_at` | `created_at`, `updated_at` | ✅ Tidak berubah |

**Data terdampak**: 1 baris | **Risiko kehilangan data**: NOL

---

### 2.3 Tabel `bookings`

| Kolom Sebelum | Kolom Sesudah | Aksi |
|---|---|---|
| `id` | `id` | ✅ Tidak berubah |
| `booking_code` | `kode_booking` | 🔄 Rename |
| `user_id` | `id_pelanggan` | 🔄 Rename |
| `lapangan_id` | `id_lapangan` | 🔄 Rename |
| `booking_date` | `tanggal` | 🔄 Rename |
| `start_time` | `jam_mulai` | 🔄 Rename |
| `end_time` | `jam_selesai` | 🔄 Rename |
| `duration_hours` | `total_durasi` | 🔄 Rename |
| `total_price` | `total_harga` | 🔄 Rename |
| `status` VARCHAR(50) | `status` ENUM(5 nilai) | 🔄 Ubah tipe |
| `payment_status` | `payment_status` | ⚠️ Dipertahankan (akan dihapus di M6) |
| `payment_method` | `payment_method` | ⚠️ Dipertahankan (akan dihapus di M6) |
| `payment_proof` | `payment_proof` | ⚠️ Dipertahankan (akan dihapus di M6) |
| `paid_at` | `paid_at` | ⚠️ Dipertahankan (akan dihapus di M6) |
| `expires_at` | `batas_bayar` | 🔄 Rename |
| `notes` | `catatan` | 🔄 Rename |
| `created_at`, `updated_at` | `created_at`, `updated_at` | ✅ Tidak berubah |

**Data terdampak**: 4 baris | **Risiko kehilangan data**: NOL (semua nilai status sudah sesuai ENUM target)

#### Konversi ENUM status bookings:
| Nilai Lama | Ada di Data? | Konversi |
|---|---|---|
| `'Confirmed'` | ✅ 3 baris | → `'Confirmed'` (tidak berubah) |
| `'Pending'` | ✅ 1 baris | → `'Pending'` (tidak berubah) |
| `'Cancelled'` | Tidak ada | → `'Cancelled'` (tidak ada data) |
| Nilai lain | Tidak ada | → `'Cancelled'` (fallback keamanan) |

---

### 2.4 Tabel `pembayarans` (BARU)

Tabel baru dengan 13 kolom sesuai ERD 09:

| Kolom | Tipe | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT PK | Tidak | Auto increment |
| `id_booking` | BIGINT FK UNIQUE | Tidak | Relasi 1-to-1 ke bookings |
| `metode` | ENUM(3) | Tidak | Virtual Account / E-Wallet / Transfer Manual |
| `jumlah` | DECIMAL(12,2) | Tidak | Nominal tagihan |
| `status` | ENUM(5) | Tidak | Pending / Menunggu Verifikasi / Terverifikasi / Ditolak / Expired |
| `bukti_bayar` | VARCHAR(255) | Ya | Path file bukti transfer |
| `gateway_order_id` | VARCHAR(100) | Ya | ID transaksi Midtrans/Xendit |
| `snap_token` | VARCHAR(255) | Ya | Token popup payment gateway |
| `gateway_response` | JSON | Ya | Payload webhook mentah |
| `waktu_bayar` | TIMESTAMP | Ya | Waktu bayar / upload |
| `diverifikasi_oleh` | BIGINT FK | Ya | ID pengelola verifikator |
| `catatan_verifikasi` | TEXT | Ya | Alasan jika ditolak |
| `created_at`, `updated_at` | TIMESTAMP | Ya | Laravel timestamps |

**Backfill data dari bookings (4 baris)**:

| kode_booking | payment_status lama | metode lama | → pembayarans.status | → metode |
|---|---|---|---|---|
| BKG-20261110-001 | `Lunas` | NULL | `Terverifikasi` | `Transfer Manual` |
| BKG-20261110-002 | `Belum Bayar` | NULL | `Pending` | `Transfer Manual` |
| BKG-TEST-MANUAL-497 | `Lunas` | Transfer Bank (BCA) | `Terverifikasi` | `Transfer Manual` |
| BKG-20261127-AOPIK | `Lunas` | QRIS Digital Payment (Instant) | `Terverifikasi` | `E-Wallet` |

---

### 2.5 Tabel `notifikasis`

| Kolom Sebelum | Kolom Sesudah | Aksi |
|---|---|---|
| `id` | `id` | ✅ Tidak berubah |
| `user_id` | `id_user` | 🔄 Rename |
| *(belum ada)* | `id_booking` BIGINT FK NULL | ➕ Tambah baru |
| `title` | `judul` | 🔄 Rename |
| `message` | `pesan` | 🔄 Rename |
| `type` | `tipe_status` | 🔄 Rename |
| `is_read` | `is_read` | ✅ Tidak berubah |
| `link` | `link` | ✅ Dipertahankan |
| `created_at`, `updated_at` | `created_at`, `updated_at` | ✅ Tidak berubah |

**Data terdampak**: 6 baris | **Risiko kehilangan data**: NOL

---

## 3. URUTAN EKSEKUSI YANG BENAR

```
M1 → M2 → M3 → M4 → M5
```

> **Mengapa urutan ini?**
> - M1 (users) harus duluan karena M2 (lapangans) rename FK `user_id→id_pengelola` yang mereferensikan `users`
> - M2 (lapangans) harus sebelum M3 (bookings) karena bookings memiliki FK ke lapangans
> - M3 (bookings) harus sebelum M4 (pembayarans) karena pembayarans punya FK ke bookings
> - M5 (notifikasis) membutuhkan bookings sudah direkonsiliasi (FK id_booking ke bookings)

---

## 4. AUDIT PENGGUNAAN KOLOM `category` (Pra-Penghapusan)

Kolom `category` ditemukan di **10 lokasi** — semua hanya untuk display label:

| File | Baris | Penggunaan | Pengganti Setelah Drop |
|---|---|---|---|
| `GlobalLapanganController.php` | 16, 21-22 | Filter query `WHERE category = $category` | Hapus kondisi filter (hanya Badminton) |
| `BookingController.php` | 141 | `'category' => $lapangan->category` di JSON response | Ganti dengan `'category' => 'Badminton'` |
| `KelolaLapanganController.php` | 34, 90 | Validasi `'in:Badminton'` | Hapus validasi (tidak perlu input category) |
| `KelolaLapanganController.php` | 53, 104 | `'category' => $request->category` di create/update | Hapus dari array (kolom tidak ada) |
| `LaporanController.php` | 51 | `$court['category']` | Ganti dengan `'Badminton'` atau hapus key |
| `Lapangan.php` (Model) | 17 | `'category'` di `$fillable` | Hapus dari `$fillable` |
| `admin/lapangan.blade.php` | 15, 17, 58 | Dropdown filter + tabel kolom category | Hapus dropdown, hapus kolom tabel |
| `pelanggan/dashboard.blade.php` | 63, 199 | `{{ $lapangan->category }}` | Ganti dengan `Badminton` atau hapus |
| `pelanggan/riwayat.blade.php` | 48 | `{{ $b->lapangan->category ?? 'Badminton' }}` | Ganti dengan `Badminton` |
| `pengelola/dashboard.blade.php` | 86 | `{{ $lapangan->category }}` | Ganti dengan `Badminton` |
| `pengelola/lapangan.blade.php` | 26, 72, 106, 195 | Tabel + form input category | Hapus form input, hapus kolom tabel |
| `pengelola/laporan.blade.php` | 84 | `{{ $court['category'] }}` | Ganti dengan `Badminton` |

> **Kesimpulan**: Semua referensi adalah display-only. Tidak ada logic bisnis yang bergantung pada nilai `category`. Drop aman dilakukan bersamaan dengan update kode.

---

## 5. STRATEGI BACKUP DAN PEMULIHAN

### 5.1 Backup yang Sudah Ada
| File | Ukuran | Tanggal |
|---|---|---|
| `backups/2026-11-29_pre_reconciliation/booking_lapangan_backup.sql` | 86,512 bytes | 2026-11-29 |
| `backups/2026-11-29_pre_reconciliation/application_code_backup.zip` | 129,887 bytes | 2026-11-29 |

### 5.2 Backup Tambahan Sebelum Eksekusi Migration
Sebelum menjalankan migration apapun, lakukan:

```powershell
# 1. Backup database SQL terbaru
C:\xampp\mysql\bin\mysqldump.exe -h 127.0.0.1 -P 3306 -u root `
  --routines --triggers --single-transaction `
  --result-file="C:\ApkLapangan\backups\pre_migration_2026_11_30\booking_lapangan_pre_migration.sql" `
  booking_lapangan

# 2. Snapshot kode terbaru
Compress-Archive -Path "C:\ApkLapangan\application" `
  -DestinationPath "C:\ApkLapangan\backups\pre_migration_2026_11_30\application_pre_migration.zip"
```

### 5.3 Prosedur Pemulihan Jika Gagal
Jika migration gagal di tengah jalan:

```powershell
# Rollback migration yang gagal
cd C:\ApkLapangan\application
php artisan migrate:rollback --step=1

# Jika rollback juga gagal, restore dari backup SQL:
C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -P 3306 -u root booking_lapangan `
  < "C:\ApkLapangan\backups\pre_migration_2026_11_30\booking_lapangan_pre_migration.sql"
```

---

## 6. MATRIKS RISIKO

| Migration | Tabel | Baris Terdampak | Potensi Kehilangan Data | Reversibel? | Risiko |
|---|---|---|---|---|---|
| M1 — users | users | 6 | Avatar semua NULL → NOL | ✅ Ya (down()) | 🟢 Rendah |
| M2 — lapangans | lapangans | 1 | Category='Badminton' → NOL | ✅ Ya (down()) | 🟢 Rendah |
| M3 — bookings | bookings | 4 | Status sudah sesuai ENUM → NOL | ✅ Ya (down()) | 🟡 Sedang |
| M4 — pembayarans | pembayarans (baru) | 0 → 4 baru | Tabel baru → NOL | ✅ Ya (dropIfExists) | 🟢 Rendah |
| M5 — notifikasis | notifikasis | 6 | Rename saja → NOL | ✅ Ya (down()) | 🟢 Rendah |

> **Risiko M3 "Sedang"** karena melakukan ALTER TABLE MODIFY COLUMN pada tabel yang aktif digunakan. Jika ada nilai status di luar 5 nilai ENUM, data akan di-fallback ke `'Cancelled'` sebelum ALTER. Data aktual saat ini sudah bersih (hanya `Confirmed` dan `Pending`).

---

## 7. CHECKLIST PRA-EKSEKUSI

Sebelum menjalankan migration, pastikan:

- [ ] Backup SQL terbaru sudah dibuat dan diverifikasi ukurannya > 0 bytes
- [ ] Backup kode terbaru sudah dibuat
- [ ] MySQL XAMPP berjalan (cek: `mysql -h 127.0.0.1 -P 3306 -u root -e "SELECT 1"`)
- [ ] Tidak ada user yang sedang aktif menggunakan aplikasi
- [ ] File migration 000001–000005 sudah diperiksa ulang
- [ ] Laravel bisa terhubung ke database (`php artisan db:show`)

---

## 8. PERINTAH EKSEKUSI (URUT, SATU PER SATU)

```bash
cd C:\ApkLapangan\application

# M1: Rekonsiliasi users
php artisan migrate --path=database/migrations/2026_11_30_000001_reconcile_users_table.php

# M2: Rekonsiliasi lapangans
php artisan migrate --path=database/migrations/2026_11_30_000002_reconcile_lapangans_table.php

# M3: Rekonsiliasi bookings
php artisan migrate --path=database/migrations/2026_11_30_000003_reconcile_bookings_table.php

# M4: Buat pembayarans + backfill
php artisan migrate --path=database/migrations/2026_11_30_000004_create_pembayarans_table.php

# M5: Rekonsiliasi notifikasis
php artisan migrate --path=database/migrations/2026_11_30_000005_reconcile_notifikasis_table.php
```

> ⚠️ **JANGAN** gunakan `php artisan migrate` tanpa `--path` karena akan menjalankan semua migration sekaligus.

---

## 9. SETELAH MIGRATION BERHASIL

Langkah lanjutan yang perlu dilakukan (setelah setiap migration disetujui dan berhasil):

1. **Update Model** — rename kolom di `$fillable`, `$casts`, relasi Eloquent
2. **Update Controller** — rename kolom di query, create, update
3. **Update View** — ganti `$lapangan->category` dengan `'Badminton'`, rename accessor kolom
4. **Update Scheduler** — fix `AutoCompleteBookings` dan `AutoExpireBookings`
5. **Migration 6** (opsional, setelah M4 stabil) — drop payment_* columns dari bookings
