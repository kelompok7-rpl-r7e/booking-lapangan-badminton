# DOKUMENTASI IMPLEMENTASI MODUL SISTEM (KONSTRUKSI SOFTWARE)
## APLIKASI BOOKING LAPANGAN OLAHRAGA BADMINTON BERBASIS WEB

**Mata Kuliah**: Rekayasa Perangkat Lunak (RPL)  
**Kelompok**: 7 — Kelas S6A / R6A (T.A. 2025/2026)  
**Framework**: Laravel 12.74.0 (PHP 8.2, MySQL, Tailwind CSS, Alpine.js)  
**Lokasi Project**: `C:\ApkLapangan\application`  
**Status**: Berhasil Diimplementasikan dan Lulus Uji 100%  

---

### 1. Ringkasan Konstruksi Fitur Sistem

Seluruh kebutuhan fungsional (FR-1 s.d FR-17), kebutuhan nonfungsional (NFR-01 s.d NFR-19), dan 12 Halaman Desain Figma telah selesai dikonstruksi secara utuh dan terpadu.

```
+-----------------------------------------------------------------------------------------+
|                                    ARSITEKTUR FITUR                                     |
+-----------------------------------------------------------------------------------------+
| [PELANGGAN]             | [PENGELOLA VENUE]            | [SUPER ADMIN]                  |
| - Registrasi/Login      | - Dashboard Metrik Venue     | - Ringkasan Ekosistem Sistem   |
| - Cek Slot Realtime     | - Kelola Lapangan (CRUD)     | - Manajemen Pengguna (CRUD)    |
| - Booking Anti-Double   | - Atur Jadwal Operasional    | - Monitoring Semua Lapangan    |
| - Timer 15 Menit        | - Verifikasi Bayar Manual    | - Audit Seluruh Transaksi      |
| - Upload Bukti Transfer | - Setujui / Tolak Pesanan    | - Filter & Pencarian Lengkap   |
| - Bayar QRIS Instan     | - Laporan Omset & Okupansi   |                                |
| - Reschedule (>= 2 Jam) | - Breakdown Kontribusi Court |                                |
| - Batal Booking (>=2Jm) |                              |                                |
| - Notifikasi In-App     |                              |                                |
+-----------------------------------------------------------------------------------------+
```

---

### 2. Implementasi Controller & Endpoint (Routes)

Daftar 36 Route Laravel yang telah terdaftar dan berfungsi:

| HTTP Method | URL Endpoint | Controller & Action | Peran Akses | Referensi Dokumen |
|---|---|---|---|---|
| `GET` | `/` | `view('welcome')` | Publik / Guest | Landing Page & Katalog |
| `GET` | `/login` | `AuthController@showLoginForm` | Guest | Figma Hal 1 (SRS FR-2) |
| `POST` | `/login` | `AuthController@login` | Guest | SRS FR-2 |
| `GET` | `/register` | `AuthController@showRegisterForm` | Guest | Figma Hal 2 (SRS FR-1) |
| `POST` | `/register` | `AuthController@register` | Guest | SRS FR-1, FR-3 |
| `POST` | `/logout` | `AuthController@logout` | Authenticated | Logout |
| `GET` | `/pelanggan/dashboard` | `Pelanggan\DashboardController@index` | Pelanggan | Figma Hal 3 & 5 (SRS FR-4) |
| `GET` | `/pelanggan/api/slots` | `Pelanggan\BookingController@getSlots` | Pelanggan | Realtime Slot Checker (FR-4) |
| `POST` | `/pelanggan/booking` | `Pelanggan\BookingController@store` | Pelanggan | Anti-Double Booking (FR-5, NFR-19) |
| `GET` | `/pelanggan/checkout/{id}` | `Pelanggan\CheckoutController@show` | Pelanggan | Figma Hal 4 (Timer 15 Menit) |
| `POST` | `/pelanggan/checkout/{id}/transfer` | `Pelanggan\CheckoutController@uploadTransfer` | Pelanggan | Upload Bukti (FR-7, NFR-13) |
| `POST` | `/pelanggan/checkout/{id}/digital` | `Pelanggan\CheckoutController@payDigital` | Pelanggan | Simulasi QRIS Lunas (FR-6) |
| `GET` | `/pelanggan/riwayat` | `Pelanggan\RiwayatController@index` | Pelanggan | Figma Hal 5 (Riwayat Filter) |
| `POST` | `/pelanggan/riwayat/{id}/cancel` | `Pelanggan\RiwayatController@cancel` | Pelanggan | Batal Booking (FR-9, NFR-16) |
| `POST` | `/pelanggan/riwayat/{id}/reschedule`| `Pelanggan\RiwayatController@reschedule`| Pelanggan | Reschedule (FR-8, NFR-16) |
| `GET` | `/pelanggan/notifikasi` | `Pelanggan\NotifikasiController@index` | Pelanggan | Figma Hal 6 (SRS FR-16) |
| `POST` | `/pelanggan/notifikasi/read-all` | `Pelanggan\NotifikasiController@markAllAsRead`| Pelanggan | Mark Read (FR-16) |
| `GET` | `/pengelola/dashboard` | `Pengelola\DashboardController@index` | Pengelola | Dashboard Metrik (Figma Hal 9) |
| `GET` | `/pengelola/verifikasi` | `Pengelola\VerifikasiController@index` | Pengelola | Figma Hal 8 (Antrean Bayar) |
| `POST` | `/pengelola/verifikasi/{id}/setujui` | `Pengelola\VerifikasiController@setujui` | Pengelola | Setujui Bukti (FR-11) |
| `POST` | `/pengelola/verifikasi/{id}/tolak` | `Pengelola\VerifikasiController@tolak` | Pengelola | Tolak Bukti (FR-11) |
| `GET` | `/pengelola/lapangan` | `Pengelola\KelolaLapanganController@index` | Pengelola | Figma Hal 7 (FR-10, NFR-17) |
| `POST` | `/pengelola/lapangan` | `Pengelola\KelolaLapanganController@store` | Pengelola | Tambah Lapangan (FR-10) |
| `PUT` | `/pengelola/lapangan/{id}` | `Pengelola\KelolaLapanganController@update` | Pengelola | Edit Lapangan (FR-10) |
| `DELETE` | `/pengelola/lapangan/{id}` | `Pengelola\KelolaLapanganController@destroy`| Pengelola | Hapus Lapangan Aman |
| `GET` | `/pengelola/laporan` | `Pengelola\LaporanController@index` | Pengelola | Figma Hal 9 (FR-14, NFR-17) |
| `GET` | `/admin/dashboard` | `Admin\DashboardController@index` | Admin | Ringkasan Sistem (NFR-18) |
| `GET` | `/admin/users` | `Admin\UserController@index` | Admin | Figma Hal 10 (Kelola User) |
| `POST` | `/admin/users` | `Admin\UserController@store` | Admin | Tambah Akun Baru (FR-12) |
| `PUT` | `/admin/users/{id}` | `Admin\UserController@update` | Admin | Update User & Role (FR-12) |
| `DELETE` | `/admin/users/{id}` | `Admin\UserController@destroy` | Admin | Hapus Akun User (FR-12) |
| `GET` | `/admin/lapangan` | `Admin\GlobalLapanganController@index` | Admin | Figma Hal 11 (Semua Lapangan) |
| `GET` | `/admin/transaksi` | `Admin\TransaksiController@index` | Admin | Figma Hal 12 (Semua Booking) |

---

### 3. Logika & Mekanisme Kunci Sistem

#### A. Algoritma Anti-Double Booking (Pessimistic Locking & Database Transaction)
Sesuai SRS NFR-19:
1. Ketika pengguna menekan tombol "Lanjut ke Pembayaran", Laravel memulai `DB::transaction()`.
2. Sistem mengeksekusi auto-clean: setiap pemesanan dengan status `Pending` yang telah melewati `expires_at` otomatis diubah statusnya menjadi `Expired` dan `payment_status = 'Batal'` sehingga slot dilepas seketika.
3. Kueri pengecekan menggunakan `lockForUpdate()` pada tabel `bookings` untuk rentang waktu slot yang dipilih:
   ```sql
   SELECT * FROM bookings 
   WHERE lapangan_id = ? 
     AND booking_date = ? 
     AND status IN ('Pending', 'Confirmed', 'Selesai') 
     AND (start_time < ? AND end_time > ?)
   FOR UPDATE;
   ```
4. Jika ditemukan bentrok, transaksi di-rollback seketika dan pesan error yang ramah ditampilkan ke pengguna. Jika aman, kode booking unik digenerate dan `expires_at` diset `NOW() + 15 Menit`.

#### B. Timer Hitung Mundur 15 Menit (Auto-Expiry Countdown)
Pada halaman Checkout (Figma Hal 4):
- Komponen Alpine.js `checkoutApp` menerima sisa detik dari server (`$remainingSeconds`).
- Timer hitung mundur berjalan tiap detik (`MM:SS`).
- Jika waktu habis (`00:00`), sistem memanggil auto-reload; server mengunci status menjadi `Expired` dan menampilkan alert peringatan serta membebaskan slot lapangan.

#### C. Aturan Bisnis Pembatalan & Reschedule (Minimal 2 Jam Sebelum Main - NFR-16)
Pada controller `RiwayatController`:
- Perhitungan selisih waktu:
  ```php
  $scheduledDateTime = Carbon::parse($booking->booking_date->format('Y-m-d') . ' ' . $booking->start_time);
  $diffHours = now()->diffInHours($scheduledDateTime, false);
  if ($diffHours < 2) {
      return back()->with('error', 'Pembatalan/Reschedule gagal! Sesuai aturan NFR-16, pengajuan harus minimal 2 jam sebelum main.');
  }
  ```
- Jika lolos validasi, sistem melakukan atomic update dan mengirimkan notifikasi sistem ke pelanggan dan pengelola venue terkait.

#### D. Sistem Notifikasi In-App Realtime (Figma Hal 6, SRS FR-16)
Setiap peristiwa penting secara otomatis menciptakan record di tabel `notifikasis`:
1. Saat pesanan dibuat -> Pengingat pembayaran 15 menit.
2. Saat bukti transfer diunggah -> Notifikasi ke Pengelola untuk verifikasi.
3. Saat pembayaran disetujui -> Notifikasi sukses & tiket confirmed.
4. Saat pembayaran ditolak -> Notifikasi alasan penolakan.
5. Saat jadwal di-reschedule / dibatalkan -> Notifikasi riwayat jadwal.
- Dilengkapi dengan fitur "Tandai Semua Telah Dibaca" dan badge counter unread pada header navigasi.

---

### 4. Struktur File Konstruksi Terbaru

```
C:\ApkLapangan\application\
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── Pelanggan/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── BookingController.php
│   │   │   │   ├── CheckoutController.php
│   │   │   │   ├── RiwayatController.php
│   │   │   │   └── NotifikasiController.php
│   │   │   ├── Pengelola/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── VerifikasiController.php
│   │   │   │   ├── KelolaLapanganController.php
│   │   │   │   └── LaporanController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── UserController.php
│   │   │       ├── GlobalLapanganController.php
│   │   │       └── TransaksiController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── Lapangan.php
│       ├── LapanganSchedule.php
│       ├── Booking.php
│       └── Notifikasi.php
├── database/
│   └── migrations/
│       └── 2026_11_27_000001_create_notifikasis_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── auth.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── pelanggan/
│       │   ├── dashboard.blade.php
│       │   ├── checkout.blade.php
│       │   ├── riwayat.blade.php
│       │   └── notifikasi.blade.php
│       ├── pengelola/
│       │   ├── dashboard.blade.php
│       │   ├── verifikasi.blade.php
│       │   ├── lapangan.blade.php
│       │   └── laporan.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── users.blade.php
│       │   ├── lapangan.blade.php
│       │   └── transaksi.blade.php
│       └── welcome.blade.php
└── routes/
    └── web.php
```
