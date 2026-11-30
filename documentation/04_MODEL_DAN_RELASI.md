# DOKUMENTASI MODEL ELOQUENT DAN RELASI DATABASE
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**  
**Tanggal**: 2026-11-30  
**Dokumen**: `documentation/04_MODEL_DAN_RELASI.md`

---

## 1. Daftar Model dan Tabel Database

| No | Model Class | Nama Tabel | Primary Key | Timestamps | File |
|---|---|---|---|---|---|
| 1 | `App\Models\User` | `users` | `id` | Ya | `app/Models/User.php` |
| 2 | `App\Models\Lapangan` | `lapangans` | `id` | Ya | `app/Models/Lapangan.php` |
| 3 | `App\Models\Booking` | `bookings` | `id` | Ya | `app/Models/Booking.php` |
| 4 | `App\Models\Pembayaran` | `pembayarans` | `id` | Ya | `app/Models/Pembayaran.php` |
| 5 | `App\Models\Notifikasi` | `notifikasis` | `id` | Ya | `app/Models/Notifikasi.php` |

> **Catatan**: Model `App\Models\LapanganSchedule` (`lapangan_schedules`) tetap dipertahankan apa adanya untuk kompatibilitas sementara dengan data legacy, dan tidak diduplikasi.

---

## 2. Daftar Relasi Eloquent dan Penjelasan Foreign Key

### 2.1 `User` (`users`)
| Method Relasi | Tipe Eloquent | Model Target | Foreign Key | Owner Key | Keterangan |
|---|---|---|---|---|---|
| `lapangans()` | `hasMany` | `Lapangan` | `lapangans.id_pengelola` | `users.id` | Pengelola memiliki banyak unit lapangan (NFR-17). |
| `bookings()` | `hasMany` | `Booking` | `bookings.id_pelanggan` | `users.id` | Pelanggan memiliki banyak transaksi booking. |
| `notifikasis()` | `hasMany` | `Notifikasi` | `notifikasis.id_user` | `users.id` | User menerima banyak notifikasi in-app. |
| `pembayaransDiverifikasi()` | `hasMany` | `Pembayaran` | `pembayarans.diverifikasi_oleh` | `users.id` | Pengelola memverifikasi pembayaran transfer manual. |

### 2.2 `Lapangan` (`lapangans`)
| Method Relasi | Tipe Eloquent | Model Target | Foreign Key | Owner Key | Keterangan |
|---|---|---|---|---|---|
| `pengelola()` | `belongsTo` | `User` | `lapangans.id_pengelola` | `users.id` | Lapangan dimiliki oleh 1 pengelola. |
| `bookings()` | `hasMany` | `Booking` | `bookings.id_lapangan` | `lapangans.id` | Lapangan memiliki banyak riwayat booking. |
| `schedules()` | `hasMany` | `LapanganSchedule` | `lapangan_schedules.lapangan_id` | `lapangans.id` | Relasi legacy sementara ke jadwal lapangan. |

### 2.3 `Booking` (`bookings`)
| Method Relasi | Tipe Eloquent | Model Target | Foreign Key | Owner Key | Keterangan |
|---|---|---|---|---|---|
| `pelanggan()` | `belongsTo` | `User` | `bookings.id_pelanggan` | `users.id` | Booking dimiliki oleh 1 pelanggan. |
| `user()` | `belongsTo` | `User` | `bookings.id_pelanggan` | `users.id` | Alias relasi pelanggan untuk kompatibilitas. |
| `lapangan()` | `belongsTo` | `Lapangan` | `bookings.id_lapangan` | `lapangans.id` | Booking mengacu pada 1 unit lapangan. |
| `pembayaran()` | `hasOne` | `Pembayaran` | `pembayarans.id_booking` | `bookings.id` | 1 booking memiliki 0 atau 1 transaksi pembayaran (ERD 09). |
| `notifikasis()` | `hasMany` | `Notifikasi` | `notifikasis.id_booking` | `bookings.id` | Booking memicu 0 atau banyak notifikasi status. |

### 2.4 `Pembayaran` (`pembayarans`)
| Method Relasi | Tipe Eloquent | Model Target | Foreign Key | Owner Key | Keterangan |
|---|---|---|---|---|---|
| `booking()` | `belongsTo` | `Booking` | `pembayarans.id_booking` | `bookings.id` | Pembayaran milik tepat 1 tiket booking (`UNIQUE`). |
| `verifikator()` | `belongsTo` | `User` | `pembayarans.diverifikasi_oleh` | `users.id` | Pengelola yang memverifikasi transfer manual (nullable). |

### 2.5 `Notifikasi` (`notifikasis`)
| Method Relasi | Tipe Eloquent | Model Target | Foreign Key | Owner Key | Keterangan |
|---|---|---|---|---|---|
| `user()` | `belongsTo` | `User` | `notifikasis.id_user` | `users.id` | Notifikasi dimiliki oleh 1 user penerima. |
| `booking()` | `belongsTo` | `Booking` | `notifikasis.id_booking` | `bookings.id` | Notifikasi terhubung ke 1 booking terkait (nullable). |

---

## 3. Konfigurasi Mass Assignment, Keamanan, dan Casting

### 3.1 `User`
- **`$fillable`**: `['nama', 'email', 'password', 'role', 'no_telepon', 'is_active']`
- **`$hidden`**: `['password', 'remember_token']`
- **`casts()`**:
  - `email_verified_at` → `datetime`
  - `password` → `hashed` *(hashing otomatis saat write)*
  - `is_active` → `boolean`

### 3.2 `Lapangan`
- **`$fillable`**: `['id_pengelola', 'nama_lapangan', 'harga_sewa', 'deskripsi', 'tipe_lantai', 'is_indoor', 'jam_buka', 'jam_tutup', 'hari_operasional', 'location', 'foto_lapangan', 'status', 'is_aktif']`
- **`casts()`**:
  - `harga_sewa` → `decimal:2`
  - `is_indoor` → `boolean`
  - `is_aktif` → `boolean`
  - `hari_operasional` → `array` *(JSON array hari operasional)*

### 3.3 `Booking`
- **`$fillable`**: `['kode_booking', 'id_pelanggan', 'id_lapangan', 'tanggal', 'jam_mulai', 'jam_selesai', 'total_durasi', 'total_harga', 'status', 'batas_bayar', 'catatan']`
- **`casts()`**:
  - `tanggal` → `date`
  - `total_durasi` → `integer`
  - `total_harga` → `decimal:2`
  - `batas_bayar` → `datetime`

### 3.4 `Pembayaran`
- **`$fillable`**: `['id_booking', 'metode', 'jumlah', 'status', 'bukti_bayar', 'gateway_order_id', 'snap_token', 'gateway_response', 'waktu_bayar', 'diverifikasi_oleh', 'catatan_verifikasi']`
- **`$hidden`**: `['gateway_response']` *(mencegah payload webhook mentah terekspos dalam JSON response)*
- **`casts()`**:
  - `jumlah` → `decimal:2`
  - `gateway_response` → `array` *(JSON webhook payload)*
  - `waktu_bayar` → `datetime`

### 3.5 `Notifikasi`
- **`$fillable`**: `['id_user', 'id_booking', 'judul', 'pesan', 'tipe_status', 'is_read', 'link']`
- **`casts()`**:
  - `is_read` → `boolean`

---

## 4. Hasil Pengujian Read-Only (Tanpa Mengubah Data)

Pengujian dilakukan menggunakan `php -l` dan script bootstrap Laravel (`test_models.php`) terhadap database live `booking_lapangan`:

1. **Syntax Check (`php -l`)**:
   - `User.php`, `Lapangan.php`, `Booking.php`, `Pembayaran.php`, `Notifikasi.php` → **0 syntax errors**.
2. **Pemanggilan Model & Jumlah Baris**:
   - `User::count()` = `7`
   - `Lapangan::count()` = `1`
   - `Booking::count()` = `4`
   - `Pembayaran::count()` = `4`
   - `Notifikasi::count()` = `6`
3. **Verifikasi Relasi Eloquent**:
   - `Pengelola->lapangans`: `1`, `Pengelola->pembayaransDiverifikasi`: `0`
   - `Pelanggan->bookings`: `3`, `Pelanggan->notifikasis`: `0`
   - `Lapangan->pengelola`: `Budi Santoso (Pengelola Arena)`, `Lapangan->bookings`: `4`
   - `Booking->pelanggan`: `Rizky Pratama`, `Booking->lapangan`: `Badminton Court Karpet Pro 1`, `Booking->pembayaran`: `Pending`
   - `Pembayaran->booking`: `BKG-20261110-002`
   - `Notifikasi->user`: `Budi Santoso (Pengelola Arena)`
4. **Verifikasi Casting & Keamanan**:
   - `User.is_active`: `boolean` (`true`)
   - `User.password` & `User.remember_token` tersembunyi di `toArray()` (`YES`)
   - `Lapangan.is_indoor` & `Lapangan.is_aktif`: `boolean`
   - `Lapangan.hari_operasional`: `array` (7 item)
   - `Booking.tanggal`: `Carbon` (`YES`), `Booking.total_durasi`: `integer`
   - `Pembayaran.waktu_bayar`: `Carbon` (`YES`)
   - `Notifikasi.is_read`: `boolean`

---

## 5. Daftar File yang Dibuat atau Diubah

| Status | File |
|---|---|
| Diubah | `application/app/Models/User.php` |
| Diubah | `application/app/Models/Lapangan.php` |
| Diubah | `application/app/Models/Booking.php` |
| Dibuat | `application/app/Models/Pembayaran.php` |
| Diubah | `application/app/Models/Notifikasi.php` |
| Dibuat | `documentation/04_MODEL_DAN_RELASI.md` |

---

## 6. Catatan / Ketidaksesuaian yang Ditemukan Saat Audit

1. **Kolom legacy di tabel `bookings`**: Tabel `bookings` saat ini masih memiliki 4 kolom pembayaran lama (`payment_status`, `payment_method`, `payment_proof`, `paid_at`) yang belum di-drop (menunggu tahap refactoring controller/view dan Migration M6). Pada model `Booking`, keempat kolom tersebut sudah tidak dimasukkan ke `$fillable` agar sesuai ERD 09.
2. **Controller, Scheduler, & View masih memakai nama kolom lama**: Karena Prompt 4 hanya mengonfigurasi Model & Relasi (belum menyentuh fitur/controller), pemanggilan kolom lama seperti `name`, `phone`, `user_id`, `booking_date`, `payment_status`, `title`, `message` di Controller/Scheduler/View perlu disesuaikan pada tahap berikutnya.
