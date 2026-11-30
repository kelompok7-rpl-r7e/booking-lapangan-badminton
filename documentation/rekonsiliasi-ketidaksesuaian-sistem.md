# Rencana Rekonsiliasi Ketidaksesuaian Sistem
## Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web

**Acuan Utama Kebutuhan Fungsional:** `references/srs/SOFTWARE REQUIREMENTS SPECIFICATION_KEL 7_fix.pdf`  
**Acuan Rancangan Database & ERD Disetujui:** `documentation/08_RANCANGAN_DATABASE.md`, `documentation/09_ERD.md`, `documentation/11_RANCANGAN_MIGRATION.md`  
**Acuan Diagram UML:** `references/draw io/*.pdf` (dianalisis di `documentation/02_ANALISIS_DIAGRAM_UML.md`)  
**Aplikasi Target:** `C:\ApkLapangan\application` (Laravel 12)  
**Status Dokumen:** Rencana Rekonsiliasi (Tahap Analisis 2.1). Tidak ada perubahan kode, tidak ada perubahan berkas migration, dan tidak ada perintah database yang dieksekusi.

---

## Ringkasan Tujuan Rekonsiliasi

Dokumen ini menyusun analisis dan rencana penyelarasan untuk 7 ketidaksesuaian antara dokumen rancangan yang telah disetujui (SRS, UML, Figma, Rancangan Database `08`, ERD `09`, dan Rancangan Migration `11`) dengan kondisi implementasi kode serta berkas migration yang ada saat ini di `C:\ApkLapangan\application`.

Prinsip rekonsiliasi:
1. SRS menjadi acuan utama ruang lingkup dan kebutuhan fungsional (`FR-1` s.d. `FR-17`, `NFR-01` s.d. `NFR-19`).
2. Struktur tabel, penamaan kolom, dan relasi mengacu pada `08_RANCANGAN_DATABASE.md`, `09_ERD.md`, dan `11_RANCANGAN_MIGRATION.md` yang telah disetujui.
3. Database `booking_lapangan` yang sudah memiliki data tidak boleh di-reset (`migrate:fresh`/`migrate:reset` dilarang); seluruh perubahan skema harus dirancang bertahap dan non-destruktif setelah rencana ini disetujui.

---

## 1. Rekonsiliasi Tabel Pembayaran (`pembayarans`)

### 1.1 Verifikasi Lintas Dokumen Rancangan
- **Class Diagram (`ClassDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf`):**
  - Mendefinisikan kelas **`Pembayaran`** terpisah dari kelas `Booking`.
  - Kardinalitas: `Booking (1) dibayar (0..1) Pembayaran`.
  - Atribut pada `Pembayaran`: `idPembayaran: int`, `idBooking: int`, `metode: String`, `jumlah: double`, `status: String`, `buktiBayar: File`, `waktuBayar: DateTime`.
  - Method: `prosesPembayaran()`, `perbaruiStatus()`, `unggahBukti()`, `verifikasi()`.
- **Object Diagram (`ObjectDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf`):**
  - Menunjukkan objek `pb1 : Pembayaran` berdiri sendiri dan terhubung ke `b1 : Booking` dengan atribut `idPembayaran = 1`, `idBooking = 1`, `metode = "Transfer Bank (Manual)"`, `jumlah = 50000`, `status = "Terverifikasi"`, `buktiBayar = "bukti_001.jpg"`, `waktuBayar = "2026-10-16 09:10"`.
- **Deployment Diagram (`DeploymentDiagram_BookingLapangan_P7_Kelompok7.drawio.pdf`):**
  - Node `Database Server` secara eksplisit mencatat skema relasional terdiri atas entitas `User`, `Lapangan`, `Booking`, dan `Pembayaran` (+ `Notifikasi`).
- **Rancangan Database (`08_RANCANGAN_DATABASE.md`), ERD (`09_ERD.md`), dan Migration (`11_RANCANGAN_MIGRATION.md`):**
  - Ketiga dokumen menetapkan tabel **`pembayarans`** sebagai entitas terpisah yang melayani transaksi Payment Gateway (`FR-8`, `FR-12`, `FR-13`) sekaligus verifikasi transfer manual (`FR-14`, Bab 6: JPG/PNG/PDF maks 5 MB).

### 1.2 Kondisi Implementasi Saat Ini vs Kebutuhan Rancangan
- **Implementasi Saat Ini:** Tidak ada model `Pembayaran` dan tidak ada tabel `pembayarans`. Atribut pembayaran (`payment_status`, `payment_method`, `payment_proof`, `paid_at`) digabungkan ke tabel dan model `Booking` (`app/Models/Booking.php`).
- **Kebutuhan yang Tidak Terpenuhi Jika Digabung:** Tidak ada kolom untuk metadata Payment Gateway (`gateway_order_id`, `snap_token`, `gateway_response`), tidak ada FK audit verifikator (`diverifikasi_oleh` -> `users.id`), tidak ada kolom khusus `catatan_verifikasi`, serta menyalahi desain Class Diagram, Object Diagram, Deployment Diagram, dan ERD `09`.

### 1.3 Rancangan Struktur Final Tabel `pembayarans` & Relasinya

**Relasi:**
- `bookings (1)` $\longrightarrow$ `(0..1) pembayarans` via `pembayarans.id_booking` (`UNIQUE`, `ON DELETE CASCADE`, `ON UPDATE CASCADE`).
- `users (1)` [Pengelola] $\longrightarrow$ `(0..*) pembayarans` via `pembayarans.diverifikasi_oleh` (`NULLABLE`, `ON DELETE SET NULL`, `ON UPDATE CASCADE`).

**Struktur Final Kolom `pembayarans` (Sesuai `08_RANCANGAN_DATABASE.md`, `09_ERD.md`, `11_RANCANGAN_MIGRATION.md`):**

| Kolom | Tipe Data | Constraint | Keterangan |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | `PK, AUTO_INCREMENT` | Identifikator unik pembayaran (`idPembayaran`) |
| `id_booking` | `BIGINT UNSIGNED` | `NOT NULL, UNIQUE, FK -> bookings(id)` | Menjamin maksimal 1 transaksi pembayaran per booking |
| `metode` | `ENUM('Virtual Account','E-Wallet','Transfer Manual')` | `NOT NULL` | Saluran bayar (Figma Hal 4, SRS Bab 2.2) |
| `jumlah` | `DECIMAL(12,2)` | `NOT NULL` | Nominal tagihan yang harus dibayar |
| `status` | `ENUM('Pending','Menunggu Verifikasi','Terverifikasi','Ditolak','Expired')` | `NOT NULL, DEFAULT 'Pending'` | Status pemrosesan transaksi pembayaran |
| `bukti_bayar` | `VARCHAR(255)` | `NULLABLE` | Path berkas JPG/PNG/PDF maks 5 MB (Bab 6) |
| `gateway_order_id` | `VARCHAR(100)` | `NULLABLE` | Order ID unik Payment Gateway |
| `snap_token` | `VARCHAR(255)` | `NULLABLE` | Token transaksi Payment Gateway |
| `gateway_response` | `JSON` | `NULLABLE` | Payload JSON webhook callback (`FR-13`) |
| `waktu_bayar` | `TIMESTAMP` | `NULLABLE` | Waktu bayar gateway atau unggah bukti manual |
| `diverifikasi_oleh` | `BIGINT UNSIGNED` | `NULLABLE, FK -> users(id)` | ID Pengelola yang memverifikasi (`FR-14`) |
| `catatan_verifikasi` | `TEXT` | `NULLABLE` | Alasan persetujuan/penolakan |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu tagihan dibuat |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan status |

**Rencana Rekonsiliasi:**
1. Buat tabel `pembayarans` dengan struktur final di atas beserta model Eloquent `App\Models\Pembayaran`.
2. Migrasi data pembayaran eksisting dari baris `bookings` (`payment_method`, `payment_status`, `payment_proof`, `paid_at`) ke tabel `pembayarans` agar data historis tidak hilang.
3. Tambah relasi `hasOne(Pembayaran::class, 'id_booking')` pada model `Booking` dan `belongsTo(Booking::class, 'id_booking')` pada model `Pembayaran`, kemudian hentikan penggunaan kolom pembayaran di `bookings`.

---

## 2. Rekonsiliasi Konsistensi Penamaan Kolom

### 2.1 Standar Penamaan yang Digunakan
Seluruh rancangan database yang telah disetujui (`08_RANCANGAN_DATABASE.md`, `09_ERD.md`, `11_RANCANGAN_MIGRATION.md`) menggunakan **konvensi penamaan Bahasa Indonesia (`snake_case`)** dan selaras dengan nama atribut pada Class Diagram (misal `nama`, `harga_sewa`, `tanggal`, `jam_mulai`, `jam_selesai`, `batas_bayar`, `metode`, `jumlah`, `bukti_bayar`, `waktu_bayar`).

Sementara itu, model, controller, dan sebagian migration yang sudah tertulis di `application/` menggunakan **konvensi Bahasa Inggris** (`name`, `phone`, `user_id`, `price_per_hour`, `booking_date`, `start_time`, `end_time`, `expires_at`, `title`, `message`).

### 2.2 Tabel Pemetaan Nama Kolom Lama (Kode) ke Nama Kolom Final (Rancangan Disetujui)

#### A. Tabel `users`
| Kolom Saat Ini (Kode / Migration) | Kolom Final (`08`/`09`/`11`) | Tipe Data Final | Keterangan Rekonsiliasi |
|---|---|---|---|
| `id` | `id` | `BIGINT UNSIGNED PK` | Sama |
| `name` | `nama` | `VARCHAR(100)` | Rename kolom & sesuaikan controller/view |
| `email` | `email` | `VARCHAR(150) UNIQUE` | Sama |
| `password` | `password` | `VARCHAR(255)` | Sama (hash bcrypt/argon2, NFR-07) |
| `role` | `role` | `ENUM('pelanggan','pengelola','admin')` | Sama (default `'pelanggan'`) |
| `phone` | `no_telepon` | `VARCHAR(20) NULLABLE` | Rename kolom & sesuaikan controller/view |
| `is_active` | `is_active` | `BOOLEAN DEFAULT TRUE` | Sudah direncanakan di `09_ERD.md` |
| `avatar` | *(tidak ada di ERD 09)* | — | Tidak terdapat di SRS/UML/ERD 09; evaluasi dihapus atau ditandai di luar skema inti |
| `email_verified_at` | *(bawaan Laravel)* | `TIMESTAMP NULLABLE` | Opsional bawaan kerangka Laravel (`0001_01_01_000000`) |
| `remember_token`, `created_at`, `updated_at` | `remember_token`, `created_at`, `updated_at` | Standar Laravel | Sama |

#### B. Tabel `lapangans`
| Kolom Saat Ini (Kode / Migration) | Kolom Final (`08`/`09`/`11`) | Tipe Data Final | Keterangan Rekonsiliasi |
|---|---|---|---|
| `id` | `id` | `BIGINT UNSIGNED PK` | Sama |
| `user_id` | `id_pengelola` | `BIGINT UNSIGNED FK -> users(id)` | Rename kolom |
| `name` | `nama_lapangan` | `VARCHAR(100)` | Rename kolom |
| `tipe_lantai` (ENUM di `000002`) | `tipe_lantai` | `VARCHAR(50) DEFAULT 'Karpet vinyl'` | Samakan tipe & default (`Karpet vinyl`) sesuai ERD 09 & Figma Hal 3 |
| `is_indoor` | `is_indoor` | `BOOLEAN DEFAULT TRUE` | Sama |
| `price_per_hour` | `harga_sewa` | `DECIMAL(12,2)` | Rename kolom |
| `jam_buka` | `jam_buka` | `TIME DEFAULT '08:00:00'` | Sama |
| `jam_tutup` | `jam_tutup` | `TIME DEFAULT '23:00:00'` | Sama |
| `hari_operasional` (JSON di `000002`) | `hari_operasional` | `VARCHAR(50) DEFAULT 'Setiap hari'` | Ubah dari JSON ke `VARCHAR(50)` sesuai `08`/`09`/`11` (lihat Bagian 3) |
| `image` | `foto_lapangan` | `VARCHAR(255) NULLABLE` | Rename kolom |
| `description` | `deskripsi` | `TEXT NULLABLE` | Rename kolom |
| `status` (`ENUM('Tersedia','Perbaikan','Tutup')`) | `is_aktif` | `BOOLEAN DEFAULT TRUE` | Konversi status operasional ke `is_aktif` sesuai `08`/`09`/`11` (`Tersedia` -> `true`, `Perbaikan`/`Tutup` -> `false`; catatan: jika status `Perbaikan` tetap perlu dibedakan di UI Pengelola, perlu persetujuan revisi ERD) |
| `category` | *(dihapus)* | — | Tidak ada di SRS, UML, Figma, dan ERD 09 (lihat Bagian 5) |
| `location` | *(tidak ada di ERD 09)* | — | Tidak terdapat di Class Diagram maupun ERD 09; evaluasi dihapus atau digabung ke `deskripsi` kecuali disetujui masuk ERD |
| `created_at`, `updated_at` | `created_at`, `updated_at` | `TIMESTAMP NULLABLE` | Sama |

#### C. Tabel `bookings`
| Kolom Saat Ini (Kode / Model) | Kolom Final (`08`/`09`/`11`) | Tipe Data Final | Keterangan Rekonsiliasi |
|---|---|---|---|
| `id` | `id` | `BIGINT UNSIGNED PK` | Sama |
| `booking_code` | `kode_booking` | `VARCHAR(20) UNIQUE` | Rename kolom |
| `user_id` | `id_pelanggan` | `BIGINT UNSIGNED FK -> users(id)` | Rename kolom |
| `lapangan_id` | `id_lapangan` | `BIGINT UNSIGNED FK -> lapangans(id)` | Rename kolom |
| `booking_date` | `tanggal` | `DATE` | Rename kolom |
| `start_time` | `jam_mulai` | `TIME` | Rename kolom |
| `end_time` | `jam_selesai` | `TIME` | Rename kolom |
| `duration_hours` | `total_durasi` | `INT UNSIGNED DEFAULT 1` | Rename kolom |
| `total_price` | `total_harga` | `DECIMAL(12,2)` | Rename kolom |
| `status` | `status` | `ENUM('Pending','Expired','Confirmed','Cancelled','Completed')` | Penyeragaman nilai status (lihat Bagian 6) |
| `expires_at` | `batas_bayar` | `TIMESTAMP` | Rename kolom |
| `notes` | `catatan` | `TEXT NULLABLE` | Rename kolom |
| `payment_method` | *(pindah ke `pembayarans.metode`)* | — | Dipindahkan ke tabel `pembayarans` |
| `payment_status` | *(pindah ke `pembayarans.status`)* | — | Dipindahkan ke tabel `pembayarans` |
| `payment_proof` | *(pindah ke `pembayarans.bukti_bayar`)* | — | Dipindahkan ke tabel `pembayarans` |
| `paid_at` | *(pindah ke `pembayarans.waktu_bayar`)* | — | Dipindahkan ke tabel `pembayarans` |
| `created_at`, `updated_at` | `created_at`, `updated_at` | `TIMESTAMP NULLABLE` | Sama |

#### D. Tabel `notifikasis`
| Kolom Saat Ini (Migration `000001` / Model) | Kolom Final (`08`/`09`/`11`) | Tipe Data Final | Keterangan Rekonsiliasi |
|---|---|---|---|
| `id` | `id` | `BIGINT UNSIGNED PK` | Sama |
| `user_id` | `id_user` | `BIGINT UNSIGNED FK -> users(id)` | Rename kolom |
| *(belum ada)* | `id_booking` | `BIGINT UNSIGNED NULLABLE FK -> bookings(id)` | Wajib ditambahkan sesuai ERD 09 & Migration 11 |
| `title` | `judul` | `VARCHAR(150)` | Rename kolom |
| `message` | `pesan` | `TEXT` | Rename kolom |
| `type` | `tipe_status` | `VARCHAR(50)` | Rename kolom & isi sesuai status booking (`FR-17`) |
| `is_read` | `is_read` | `BOOLEAN DEFAULT FALSE` | Sama |
| `link` | *(tidak ada di ERD 09)* | — | Digantikan oleh relasi `id_booking` untuk navigasi tiket terkait |
| `created_at`, `updated_at` | `created_at`, `updated_at` | `TIMESTAMP NULLABLE` | Sama |

---

## 3. Rekonsiliasi Jadwal Lapangan

### 3.1 Perbandingan Lintas Artefak
| Artefak | Representasi Jadwal Lapangan |
|---|---|
| **SRS (`FR-7`, `FR-9`, `FR-10`, `FR-11`)** | Pengelola mengatur jadwal ketersediaan & harga sewa (`FR-7`); Pelanggan melihat jadwal real-time (`FR-9`) dan memesan slot kosong (`FR-10`) tanpa double booking (`FR-11`). SRS tidak menetapkan jam buka tunggal untuk semua venue. |
| **Class Diagram** | Entitas `Lapangan` hanya memiliki atribut `jadwalTersedia: String`, `hargaSewa: double`, dan method `aturJadwal()`, `cekKetersediaan(): boolean`. Tidak ada entitas `LapanganSchedule`. |
| **Object Diagram** | `l1 : Lapangan` mencantumkan `hargaSewa = 50000` dan `jadwalTersedia = "08:00-22:00"`. |
| **Figma Hal 3 & Hal 7** | Hal 3 menampilkan slot per 1 jam (`16.00`–`23.00`) secara dinamis untuk tanggal terpilih. Hal 7 menampilkan ringkasan operasional `Setiap hari · 08.00–23.00` (`Rp60.000/jam`) dan `Sen-Jum · 16.00–23.00` (`Rp50.000/jam`). |
| **ERD `09_ERD.md` & `08` & `11` (Disetujui)** | Tidak ada tabel `lapangan_schedules`. Jadwal disimpan pada tabel `lapangans` (`jam_buka`, `jam_tutup`, `hari_operasional`, `harga_sewa`). Slot jam per 1 jam dibangun secara dinamis dari rentang `jam_buka`–`jam_tutup` lalu dicocokkan terhadap `bookings` (`Pending`, `Confirmed`). |
| **Implementasi Saat Ini (Kode)** | Campuran dua pendekatan: tabel `lapangans` sudah ditambah `jam_buka`, `jam_tutup`, `hari_operasional` (via migration `000002`), **tetapi** `Lapangan`, `BookingController@getSlots`, dan `KelolaLapanganController` bergantung pada model/tabel `LapanganSchedule` (`lapangan_schedules`) yang **tidak memiliki migration** dan **tidak ada di ERD `09`**. |

### 3.2 Struktur Jadwal & Relasi Final Berdasarkan Rancangan yang Disetujui
Mengikuti **Class Diagram**, **`08_RANCANGAN_DATABASE.md`**, **`09_ERD.md`**, dan **`11_RANCANGAN_MIGRATION.md`**:
1. **Entitas penyimpan jadwal:** Melekat langsung pada tabel **`lapangans`** melalui kolom `jam_buka` (`TIME`), `jam_tutup` (`TIME`), `hari_operasional` (`VARCHAR(50)`), `harga_sewa` (`DECIMAL(12,2)`), dan `is_aktif` (`BOOLEAN`).
2. **Relasi Lapangan dan Jadwal:** Tidak menggunakan tabel anak `lapangan_schedules` di rancangan final yang telah disetujui. Ketersediaan slot jam dihasilkan secara dinamis pada *service/controller layer* dari rentang `lapangans.jam_buka` s.d. `lapangans.jam_tutup` (per interval 1 jam) dengan mengecek irisan waktu (`jam_mulai < end AND jam_selesai > start`) pada tabel **`bookings`** yang berstatus `Pending` atau `Confirmed` (`FR-11`).
3. **Catatan Keputusan Terkait `FR-7` dan Figma Hal 7:**
   - Pada `lapangans` versi `09_ERD.md`, `hari_operasional` berbentuk ringkasan teks (`'Setiap hari'`, `'Sen-Jum'`) dan satu tarif `harga_sewa`. Pengaturan jadwal/harga oleh pengelola (`FR-7`) mengupdate `jam_buka`, `jam_tutup`, `hari_operasional`, `harga_sewa`, dan `is_aktif` pada lapangan tersebut.
   - Tabel `lapangan_schedules` di database saat ini harus **dihentikan pemakaiannya** (dan diarsipkan/dihapus pada fase rekonsiliasi) agar sesuai dengan ERD `09` yang disetujui — **kecuali** jika Anda secara eksplisit menyetujui revisi ERD untuk mendukung variasi jam buka/tutup atau harga berbeda per hari (`Senin` vs `Sabtu`) yang tidak tercakup oleh `jam_buka`/`jam_tutup` tunggal.

---

## 4. Audit Migration dan Kolom `users`

### 4.1 Audit Seluruh Berkas Migration di `application/database/migrations/`

| No | Nama Berkas Migration | Tabel / Aksi | Kesesuaian dengan Rancangan `11_RANCANGAN_MIGRATION.md` | Masalah / Risiko |
|---|---|---|---|---|
| 1 | `0001_01_01_000000_create_users_table.php` | `CREATE TABLE users`, `password_reset_tokens`, `sessions` | Hanya memuat `id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `timestamps`. | Belum memuat `role`, `no_telepon`/`phone`, `is_active`; nama kolom `name` bukan `nama`. |
| 2 | `0001_01_01_000001_create_cache_table.php` | `CREATE TABLE cache`, `cache_locks` | Tabel infrastruktur Laravel. | Aman (bawaan framework). |
| 3 | `0001_01_01_000002_create_jobs_table.php` | `CREATE TABLE jobs`, `job_batches`, `failed_jobs` | Tabel infrastruktur Laravel. | Aman (bawaan framework). |
| 4 | `2026_11_27_000001_create_notifikasis_table.php` | `CREATE TABLE notifikasis` (dengan cek `!Schema::hasTable`) | Memakai `user_id`, `title`, `message`, `type`, `is_read`, `link`. | Kolom berbahasa Inggris, tidak ada `id_booking` FK, tidak ada indeks `[id_user, is_read, created_at]`. |
| 5 | `2026_11_27_000002_add_detail_columns_to_lapangans_table.php` | `ALTER TABLE lapangans` menambah `tipe_lantai`, `is_indoor`, `jam_buka`, `jam_tutup`, `hari_operasional` | Komentar keliru menyebut `SRS FR-10` (FR-10 di SRS adalah booking slot). | **Berisiko gagal di DB baru** karena `create_lapangans_table` belum ada; tidak ada guard `Schema::hasColumn`; memakai `->after('description')`; `hari_operasional` bertipe `json()->default(...)` yang rawan error di MariaDB/MySQL lama. |
| 6 | `2026_11_27_000003_add_is_active_to_users_table.php` | `ALTER TABLE users` menambah `is_active`, `phone`, `avatar`, `role` | Komentar keliru menyebut `SRS FR-14` (FR-14 di SRS adalah verifikasi pembayaran manual). | **Terbukti gagal (`SQLSTATE[42S21] Duplicate column name 'phone'`)** karena tabel `users` pada DB existing sudah memiliki `phone` (serta `role` dan `avatar`), sementara migration ini tidak memakai `Schema::hasColumn`. |

### 4.2 Tabel yang Belum Memiliki File Migration
1. **`lapangans`** — Tabel sudah ada di DB existing (`12_DOKUMENTASI_INSTALASI_DAN_KONFIGURASI.md`), tetapi berkas migration pembuatnya (`create_lapangans_table`) belum pernah dibuat di `application/database/migrations/`.
2. **`bookings`** — Tabel sudah ada di DB existing (`12_DOKUMENTASI_INSTALASI_DAN_KONFIGURASI.md`), tetapi berkas migration pembuatnya (`create_bookings_table`) belum ada.
3. **`pembayarans`** — Belum ada di DB maupun di folder `migrations/` (wajib menurut ERD `09` & Migration Blueprint `11`).
4. *(Non-ERD)* **`lapangan_schedules`** — Tabel dipakai di kode/DB existing, tetapi tidak memiliki migration pembuat dan tidak ada dalam rancangan ERD `09`.

### 4.3 Kolom yang Berpotensi Duplikat
Pada tabel `users` dan `lapangans` di database `booking_lapangan` (DB existing yang sudah terisi sebelum Laravel diinstal):
- Di `users`: `phone`, `avatar`, dan `role` berpotensi duplikat jika `2026_11_27_000003` dijalankan tanpa pengecekan kolom. Kolom `is_active` perlu dipastikan ditambahkan secara aman jika belum ada.
- Di `lapangans`: `tipe_lantai`, `is_indoor`, `jam_buka`, `jam_tutup`, `hari_operasional` akan duplikat jika migration ulang dijalankan tanpa `Schema::hasColumn`, sementara `2026_11_27_000002` sudah tercatat `DONE` pada log eksekusi terakhir di DB existing.

### 4.4 Urutan Migration yang Aman

Karena terdapat database existing yang datanya **wajib dijaga** sekaligus kebutuhan agar project dapat dimigrasi bersih pada instalasi baru, urutan migration yang aman (sesuai ketergantungan Foreign Key pada `11_RANCANGAN_MIGRATION.md`) adalah:

1. **Tabel Infrastruktur Laravel:** `users` (dasar), `cache`, `jobs`.
2. **Rekonsiliasi Tabel `users`:** Pastikan seluruh kolom final (`nama`, `email`, `password`, `role`, `no_telepon`, `is_active`, indeks `role`) tersedia. Pada DB existing, lakukan pengecekan `Schema::hasColumn` sebelum `ADD` atau `RENAME` agar tidak terjadi `Duplicate column name`.
3. **Tabel `lapangans` (`create_if_not_exists` + rekonsiliasi kolom):** Pastikan FK `id_pengelola` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT ON UPDATE CASCADE`) serta indeks `[id_pengelola, is_aktif]` terpasang sebelum tabel anak dibuat.
4. **Tabel `bookings` (`create_if_not_exists` + rekonsiliasi kolom):** Bergantung pada `users` (`id_pelanggan`) dan `lapangans` (`id_lapangan`), disertai `idx_anti_double_booking`, `idx_auto_expiry_check`, dan `[id_pelanggan, status]`.
5. **Tabel `pembayarans` (tabel baru + backfill data):** Bergantung pada `bookings` (`id_booking` UNIQUE, `ON DELETE CASCADE`) dan `users` (`diverifikasi_oleh`, `ON DELETE SET NULL`). Setelah tabel dibuat, pindahkan data pembayaran dari kolom lama `bookings` sebelum kolom pembayaran lama di-drop.
6. **Tabel `notifikasis` (rekonsiliasi kolom & tambah `id_booking`):** Bergantung pada `users` (`id_user`, `ON DELETE CASCADE`) dan `bookings` (`id_booking`, `ON DELETE SET NULL`), serta indeks `[id_user, is_read, created_at]`.

> **Catatan Prosedural:** Untuk migration `000002` dan `000003` yang sudah dibuat sebelumnya, pada tahap implementasi database nanti migration tersebut harus direkonsiliasi/digantikan oleh skrip migrasi bertahap yang idempoten (`hasTable`/`hasColumn`) dan kompatibel lintas DB existing maupun DB kosong, **tanpa** menggunakan `migrate:fresh` atau menghapus data.

---

## 5. Rekonsiliasi Kategori Olahraga

### 5.1 Hasil Verifikasi SRS, UML, dan Figma
- **SRS:** Judul proyek adalah *"Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web"*. Bab 1.4, Bab 2.2, dan seluruh butir `FR-1` s.d. `FR-17` hanya menyebut lapangan **badminton**.
- **UML:** Use Case Diagram bertuliskan *"Aplikasi Booking Lapangan Badminton"*; Object Diagram mencontohkan *"Lapangan Badminton A"*; Class Diagram dan ERD `09` tidak memiliki atribut `category` / `kategori`.
- **Figma (12 Halaman):** Hanya menampilkan konteks badminton (`Karpet vinyl · Indoor`, `Lapangan A`, `Lapangan B`, `Lapangan C`).

### 5.2 Lokasi Kategori Olahraga Lain di Implementasi Saat Ini
Implementasi kode saat ini mencantumkan kategori di luar badminton (`Futsal`, `Basket`, `Tenis`, `Mini Soccer`) pada:
1. `app/Http/Controllers/Pengelola/KelolaLapanganController.php` (baris 34 & 90): validasi `'category' => 'required|in:Badminton,Futsal,Basket,Tenis,Mini Soccer'`.
2. `resources/views/pengelola/lapangan.blade.php` (baris 108–111 & 201–204): dropdown opsi `Futsal`, `Basket`, `Tenis`, `Mini Soccer` pada modal Tambah dan Edit.
3. `resources/views/admin/lapangan.blade.php` (baris 18–21): filter dropdown `Futsal`, `Basket`, `Tenis`, `Mini Soccer`.
4. `resources/views/pelanggan/dashboard.blade.php` (baris 54): label teks *"Pilihan Lapangan Badminton & Olahraga"*.
5. Kolom `category` pada model `App\Models\Lapangan` dan tabel `lapangans` di DB existing.

### 5.3 Rencana Rekonsiliasi (Tanpa Mengubah Dokumen Sumber)
Karena tidak ada kebutuhan kategori selain badminton di SRS, UML, Figma, maupun ERD `09`:
1. **Hapus opsi kategori non-badminton** (`Futsal`, `Basket`, `Tenis`, `Mini Soccer`) dari seluruh form, filter view, dan aturan validasi controller pada tahap implementasi selanjutnya.
2. **Penyelarasan skema:** Sesuai ERD `09` dan `11_RANCANGAN_MIGRATION.md`, tabel `lapangans` tidak memerlukan kolom `category` karena seluruh entitas adalah lapangan badminton (atau apabila kolom `category` dipertahankan untuk tampilan badge, nilainya dikunci hanya `'Badminton'`). Data existing pada DB yang bukan `'Badminton'` perlu dikonfirmasi sebelum ditransisikan.
3. **Sesuaikan teks UI:** Kembalikan teks *"Pilihan Lapangan Badminton & Olahraga"* menjadi *"Pilihan Lapangan Badminton"* agar konsisten dengan SRS dan Figma.

---

## 6. Rekonsiliasi Konsistensi Status (Booking vs Pembayaran)

### 6.1 Pemisahan Konsep: `bookings.status` vs `pembayarans.status`
- **`bookings.status`** menyatakan siklus hidup **pemesanan/reservasi slot waktu lapangan**.
- **`pembayarans.status`** (saat ini di kode: `bookings.payment_status`) menyatakan siklus hidup **transaksi keuangan dan verifikasi bukti bayar**.

### 6.2 Pemetaan Status Booking (`bookings.status`)

| Nilai Final Disetujui (State Machine, ERD `09`, Migration `11`) | Sumber Bukti Dokumen | Makna & Pemicu Transisi | Nilai di Kode Saat Ini & Kesenjangan |
|---|---|---|---|
| **`Pending`** | SRS `FR-17`, `NFR-19`, State Machine, Activity Booking, Object Diagram (`b2`), ERD `09` | Reservasi baru dibuat (`buatBooking()`). Timer batas bayar 15 menit aktif; slot dikunci sementara dari pengguna lain (`FR-11`). | `'Pending'` — **Sesuai** |
| **`Confirmed`** | SRS `FR-13`, `FR-14`, `FR-17`, State Machine, Sequence Booking/Bayar Manual, Object Diagram (`b1`), ERD `09` | Pembayaran gateway sukses via callback (`FR-13`) atau bukti transfer manual disetujui pengelola (`FR-14`). Dapat di-reschedule/dibatalkan selama $\ge 2$ jam sebelum main (`NFR-16`). | `'Confirmed'` — **Sesuai** |
| **`Cancelled`** | SRS `FR-17`, `NFR-16`, State Machine, Activity Bayar Manual, ERD `09` | Dibatalkan oleh pelanggan minimal 2 jam sebelum jadwal main (`NFR-16`), **atau** bukti pembayaran ditolak pengelola (`Activity Bayar Manual`). Slot dilepas kembali. | `'Cancelled'` — **Sesuai** |
| **`Expired`** | SRS `NFR-19`, State Machine, Activity Booking, Figma Hal 12, ERD `09` | Melewati batas waktu bayar 15 menit (`batas_bayar`) tanpa pembayaran/verifikasi. Slot dilepas kembali otomatis. *(Catatan: teks `FR-17` belum mencantumkan kata `Expired`, tetapi wajib ada menurut `NFR-19`, State Machine, dan Figma Hal 12).* | `'Expired'` — **Sesuai** |
| **`Completed`** | SRS `FR-17`, State Machine, Figma Hal 5/6 (sebagai "Selesai"), ERD `09`, Migration `11` | Jadwal bermain lapangan (`tanggal` + `jam_selesai`) telah selesai dilaksanakan dan melewati waktu saat ini. | **Tidak konsisten:** `AutoCompleteBookings.php`, `BookingController.php`, `RiwayatController.php`, dan `admin/transaksi.blade.php` memakai **`'Selesai'`**, sedangkan `RiwayatController` memfilter `['Completed', 'Selesai', ...]`. |

### 6.3 Pemetaan Status Pembayaran (`pembayarans.status`, di kode: `payment_status`)

| Nilai Final Disetujui (ERD `09`, Migration `11`, UML) | Sumber Bukti Dokumen | Makna & Hubungan ke `bookings.status` | Nilai di Kode Saat Ini & Kesenjangan |
|---|---|---|---|
| **`Pending`** | ERD `09`, Migration `11`, Figma Hal 4/12 | Record pembayaran baru dibuat setelah checkout/pemilihan metode, belum dibayar atau belum ada bukti unggahan. (`bookings.status` = `Pending`). | Kode memakai **`'Belum Bayar'`**. |
| **`Menunggu Verifikasi`** | Activity Bayar Manual, Sequence Bayar Manual, ERD `09`, Migration `11`, Figma Hal 8 | Pelanggan telah mengunggah bukti transfer manual (JPG/PNG/PDF $\le 5$ MB), menunggu review Pengelola (`FR-14`). (`bookings.status` tetap `Pending`). | `'Menunggu Verifikasi'` — **Sesuai** |
| **`Terverifikasi`** | Object Diagram (`pb1`), ERD `09`, Migration `11`, Activity Bayar Manual | Pembayaran gateway berhasil (`FR-13`) atau bukti transfer disetujui Pengelola (`FR-14`). Memicu `bookings.status` $\rightarrow$ **`Confirmed`**. | Kode memakai **`'Lunas'`**. |
| **`Ditolak`** | ERD `09`, Migration `11`, Activity Bayar Manual, Figma Hal 8 | Pengelola menolak bukti transfer manual karena nominal/data tidak sesuai. Memicu `bookings.status` $\rightarrow$ **`Cancelled`**. | `'Ditolak'` — **Sesuai** |
| **`Expired`** | ERD `09`, Migration `11`, SRS `NFR-19` | Waktu batas pembayaran 15 menit terlewati tanpa pelunasan. Memicu `bookings.status` $\rightarrow$ **`Expired`**. | **Tidak konsisten & tidak ada di dokumen:** `BookingController` & `CheckoutController` memakai **`'Batal'`**, sedangkan `AutoExpireBookings` memakai **`'Gagal'`**. |

### 6.4 Definisi Tegas Status yang Berselisih (`Completed`, `Selesai`, `Expired`, `Batal`, `Gagal`)

| Istilah | Kategori | Bukti Dokumen Sumber | Posisi pada Rancangan Final |
|---|---|---|---|
| **`Completed`** | Status Booking | SRS `FR-17`, State Machine, `08`/`09`/`11` | **Dipakai sebagai nilai resmi database** `bookings.status` ketika sesi bermain selesai. |
| **`Selesai`** | Label UI / Nilai non-standar di kode | Figma Hal 5 (nama tab filter), Hal 6 ("Booking selesai"), Hal 12 | **Dihapus sebagai nilai kolom `bookings.status`** (diganti `'Completed'`); kata *"Selesai"* hanya digunakan sebagai label antarmuka Bahasa Indonesia di tampilan pengguna (dan status tampilan slot lewat pada kalender jam). |
| **`Expired`** | Status Booking & Pembayaran | SRS `NFR-19`, State Machine, Activity Booking, Figma Hal 12, `08`/`09`/`11` | **Dipakai sebagai nilai resmi database** pada `bookings.status` maupun `pembayarans.status` saat melewati batas 15 menit belum dibayar. |
| **`Batal`** | Nilai buatan kode (`payment_status`) | Tidak ada di SRS/UML/ERD `09` (Figma Hal 6 memakai "dibatalkan" sebagai pesan teks) | **Dihapus dari database** (`payment_status = 'Batal'` pada `BookingController` dan `CheckoutController` diganti menjadi `pembayarans.status = 'Expired'` ketika timer habis, atau `Cancelled` pada booking jika dibatalkan). |
| **`Gagal`** | Nilai buatan kode (`AutoExpireBookings`) | Tidak ada di SRS/UML/ERD `09` | **Dihapus dari database** (`AutoExpireBookings` harus menyetel `bookings.status = 'Expired'` dan `pembayarans.status = 'Expired'`, sehingga selaras dan tidak terpecah antara `'Batal'` vs `'Gagal'`). |

---

## 7. Rekonsiliasi Tabel Notifikasi (`notifikasis`)

### 7.1 Perbandingan Class Diagram, ERD `09`, dan Implementasi Saat Ini
- **SRS (`FR-17`):** Sistem mengirim notifikasi setiap terjadi perubahan status booking (`Pending`, `Confirmed`, `Cancelled`, `Completed`, serta pengingat kedaluwarsa `Expired` dari `NFR-19`).
- **Figma (Halaman 6):** Membutuhkan daftar notifikasi persisten per pengguna dengan judul status, detail pesan, waktu kirim, dan aksi `"Tandai dibaca"`.
- **Class Diagram:** Belum memiliki kelas terpisah `Notifikasi`; notifikasi hanya tertulis sebagai method `+ kirimNotifikasi()` pada kelas `Booking`. (Telah diaudit di `02_ANALISIS_DIAGRAM_UML.md` bahwa persistensi tabel penunjang `notifikasis` wajib ada untuk mendukung Figma Hal 6).
- **ERD `09_ERD.md` & Migration Blueprint `11_RANCANGAN_MIGRATION.md` (Disetujui):**
  - Relasi dengan Pengguna: `users (1) menerima (0..*) notifikasis` via `id_user` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`).
  - Relasi dengan Booking: `bookings (0..1) memicu (0..*) notifikasis` via `id_booking` (`NULLABLE`, `ON DELETE SET NULL`, `ON UPDATE CASCADE`).
  - Kolom: `id`, `id_user`, `id_booking`, `judul`, `pesan`, `tipe_status`, `is_read`, `created_at`, `updated_at`.
- **Implementasi Saat Ini (`2026_11_27_000001_create_notifikasis_table.php` & `app/Models/Notifikasi.php`):**
  - Menggunakan kolom `user_id`, `title`, `message`, `type` (`info/success/warning/danger`), `is_read`, `link`.
  - **Tidak memiliki kolom `id_booking`** dan tidak memiliki relasi ke model `Booking`.

### 7.2 Rancangan Struktur Final Tabel `notifikasis` (Sesuai ERD `09` & `11_RANCANGAN_MIGRATION.md`)

**Relasi Eloquent yang Harus Dimiliki:**
- `Notifikasi::user()` $\rightarrow$ `belongsTo(User::class, 'id_user')` (dan `User::notifikasis()` $\rightarrow$ `hasMany(Notifikasi::class, 'id_user')`).
- `Notifikasi::booking()` $\rightarrow$ `belongsTo(Booking::class, 'id_booking')` (dan `Booking::notifikasis()` $\rightarrow$ `hasMany(Notifikasi::class, 'id_booking')`).

**Struktur Final Kolom `notifikasis`:**

| Kolom | Tipe Data | Constraint | Keterangan |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | `PK, AUTO_INCREMENT` | ID unik notifikasi |
| `id_user` | `BIGINT UNSIGNED` | `NOT NULL, FK -> users(id)` | Penerima notifikasi (`ON DELETE CASCADE`, `ON UPDATE CASCADE`) |
| `id_booking` | `BIGINT UNSIGNED` | `NULLABLE, FK -> bookings(id)` | Referensi tiket booking pemicu notifikasi (`ON DELETE SET NULL`, `ON UPDATE CASCADE`) |
| `judul` | `VARCHAR(150)` | `NOT NULL` | Judul ringkas notifikasi (misal: *"Menunggu pembayaran"*, *"Booking dikonfirmasi"*) |
| `pesan` | `TEXT` | `NOT NULL` | Konten rinci pemberitahuan |
| `tipe_status` | `VARCHAR(50)` | `NOT NULL` | Penanda status terkait (`Pending`, `Confirmed`, `Completed`, `Cancelled`, `Expired`) |
| `is_read` | `BOOLEAN` | `NOT NULL, DEFAULT FALSE` | Status keterbacaan untuk tombol *"Tandai dibaca"* (Figma Hal 6) |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu notifikasi diterbitkan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan/dibaca |

**Indeks:** Composite index `['id_user', 'is_read', 'created_at']` untuk mempercepat render pusat notifikasi dan penghitungan *unread badge*.

**Rencana Rekonsiliasi:**
1. Tambahkan kolom `id_booking` (`NULLABLE FK -> bookings(id)`) pada `notifikasis`.
2. Selaraskan penamaan kolom `user_id` $\rightarrow$ `id_user`, `title` $\rightarrow$ `judul`, `message` $\rightarrow$ `pesan`, `type` $\rightarrow$ `tipe_status` (memetakan nilai `info/success/warning/danger` ke badge tampilan berdasarkan `tipe_status` status booking), dan gantikan ketergantungan kolom `link` dengan route dinamis dari relasi `id_booking` (atau pertahankan sebagai *accessor* model).

---

## Ringkasan Rencana Eksekusi Tahap Berikutnya (Menunggu Persetujuan)

Apabila seluruh rancangan rekonsiliasi 7 poin di atas telah Anda setujui, urutan eksekusi bertahap pada tahap konstruksi berikutnya adalah:

1. **Fase A — Rekonsiliasi Skema & Migration Non-Destruktif:** Menyusun ulang migration agar idempoten untuk DB existing `booking_lapangan` maupun instalasi baru (`users`, `lapangans`, `bookings`, `pembayarans`, `notifikasis`) tanpa kehilangan data eksisting.
2. **Fase B — Penyelarasan Model & Relasi Eloquent:** Memperbarui `User`, `Lapangan`, `Booking`, `Notifikasi`, menambah model `Pembayaran`, serta menonaktifkan ketergantungan `LapanganSchedule` (kecuali ada persetujuan revisi ERD).
3. **Fase C — Penyelarasan Controller, Scheduler, & Validasi:** Menyesuaikan controller & command (`AutoExpireBookings`, `AutoCompleteBookings`) ke kolom Bahasa Indonesia, tabel `pembayarans`, status resmi (`Completed`, `Expired`, `Terverifikasi`, dll.), serta menghapus kategori selain `Badminton`.
4. **Fase D — Penyelarasan View Blade & Pengujian Regresi:** Memperbarui referensi atribut pada 17 berkas Blade sesuai kolom final dan memverifikasi seluruh alur `FR-1` s.d. `FR-17` dan `NFR-01` s.d. `NFR-19`.
