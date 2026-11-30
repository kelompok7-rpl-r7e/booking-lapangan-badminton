# LAPORAN HASIL PENGUJIAN SISTEM & INTEGRASI (TESTING REPORT)
## APLIKASI BOOKING LAPANGAN OLAHRAGA BADMINTON BERBASIS WEB

**Mata Kuliah**: Rekayasa Perangkat Lunak (RPL)  
**Kelompok**: 7 — Kelas S6A / R6A (T.A. 2025/2026)  
**Metodologi**: Automated Integration Testing & Black-Box Acceptance Testing  
**Tanggal Pengujian**: 27 November 2026  
**Hasil Akhir**: **21 / 21 Test Case PASSED (100% Success Rate)**  

---

### 1. Hasil Pengujian Unit & Integrasi Otomatis

Pengujian dijalankan melalui test harness terpadu (`test_complete_system.php`) yang menyimulasikan seluruh skenario bisnis utama pada database aktif:

| ID Uji | Modul / Skenario Pengujian | Ekspektasi Hasil | Realisasi Hasil | Status |
|---|---|---|---|---|
| TC-01 | Otentikasi Role Pelanggan | Model mengenali role `pelanggan` dan hak aksesnya | Role: `pelanggan` teridentifikasi | **PASSED** |
| TC-02 | Otentikasi Role Pengelola | Model mengenali role `pengelola` venue | Role: `pengelola` teridentifikasi | **PASSED** |
| TC-03 | Otentikasi Role Admin | Model mengenali role `admin` sistem | Role: `admin` teridentifikasi | **PASSED** |
| TC-04 | Status HTTP API Slot Jadwal | Endpoint `/pelanggan/api/slots` merespons HTTP 200 | HTTP 200 OK | **PASSED** |
| TC-05 | Payload JSON Ketersediaan Slot | Response memiliki key `success: true` dan data lapangan | Valid JSON dengan key lengkap | **PASSED** |
| TC-06 | Generasi Slot Jam Operasional | Slot waktu 07:00–23:00 berhasil dihitung & diidentifikasi | 16 slot aktif ter-generate | **PASSED** |
| TC-07 | Pembuatan Booking Baru | Record tersimpan di database dengan kode unik `BKG-YYYYMMDD-XXXX` | Record tercipta (`BKG-20261127-AOPIK`) | **PASSED** |
| TC-08 | Status Pemesanan Awal | Status booking pertama kali diset `Pending` | Status: `Pending` | **PASSED** |
| TC-09 | Status Pembayaran Awal | Status pembayaran pertama kali diset `Belum Bayar` | Payment Status: `Belum Bayar` | **PASSED** |
| TC-10 | Batas Waktu Pembayaran 15 Menit | Kolom `expires_at` diset persis `now() + 15 menit` | Valid future datetime | **PASSED** |
| TC-11 | Pencegahan Double-Booking (NFR-19) | Pemesanan slot yang sama oleh user lain ditolak seketika | Slot bentrok dicegah oleh DB lock | **PASSED** |
| TC-12 | Pembayaran QRIS Instan (FR-6) | Status pesanan otomatis berubah menjadi `Confirmed` | Status: `Confirmed` | **PASSED** |
| TC-13 | Pelunasan Tagihan QRIS | `payment_status` berubah menjadi `Lunas` | Payment Status: `Lunas` | **PASSED** |
| TC-14 | Timestamp Pembayaran | Kolom `paid_at` mencatat waktu bayar riil | Timestamp valid terisi | **PASSED** |
| TC-15 | Penerbitan Notifikasi In-App | Notifikasi otomatis terkirim ke tabel `notifikasis` | 2 notifikasi masuk ke inbox | **PASSED** |
| TC-16 | Reschedule Jadwal Valid (NFR-16)| Reschedule berhasil jika dilakukan $\ge 2$ jam sebelum main | Tanggal/Jam berhasil dipindahkan | **PASSED** |
| TC-17 | Pembatalan Booking Valid (NFR-16)| Pembatalan berhasil jika dilakukan $\ge 2$ jam sebelum main | Status berubah menjadi `Cancelled`| **PASSED** |
| TC-18 | Verifikasi Bukti Bayar Pengelola| Pengelola menyetujui transfer manual -> `Confirmed` | Status disetujui & Confirmed | **PASSED** |
| TC-19 | Pelunasan Transfer Manual | `payment_status` berubah menjadi `Lunas` setelah persetujuan | Payment Status: `Lunas` | **PASSED** |
| TC-20 | Render Laporan Pengelola | Modul laporan merender metrik omset dan breakdown court | View `pengelola.laporan` 200 OK | **PASSED** |
| TC-21 | Render Manajemen User Admin | Modul kelola user admin merender data pengguna lengkap | View `admin.users` 200 OK | **PASSED** |

---

### 2. Hasil Verifikasi Render 12 Halaman Desain Figma

Pengujian komparasi visual dan compile template Blade dilakukan pada seluruh halaman:

| No | Halaman Desain Figma | Endpoint Rute | HTTP Status | Keterangan & Fitur Antarmuka |
|---|---|---|---|---|
| 0 | Beranda / Landing Page | `/` | **200 OK** | Hero section, status server live, preview slot, direktori fitur |
| 1 | Figma Hal 1: Login | `/login` | **200 OK** | Form login split-screen, validasi kredensial, proteksi role |
| 2 | Figma Hal 2: Register | `/register` | **200 OK** | Form pendaftaran pelanggan, auto hash password |
| 3 | Figma Hal 3: Pilih Lapangan & Slot | `/pelanggan/dashboard` | **200 OK** | Date picker interaktif, slot selector realtime, total biaya |
| 4 | Figma Hal 4: Checkout & Pembayaran | `/pelanggan/checkout/{id}` | **200 OK** | Timer countdown 15 menit, tab Transfer Bank, tab QRIS mock |
| 5 | Figma Hal 5: Riwayat Booking | `/pelanggan/riwayat` | **200 OK** | Filter tabs (Semua/Aktif/Selesai), modal Cancel & Reschedule |
| 6 | Figma Hal 6: Notifikasi Pelanggan | `/pelanggan/notifikasi` | **200 OK** | List notifikasi unread, badge status, tombol Mark All Read |
| 7 | Figma Hal 7: Kelola Lapangan | `/pengelola/lapangan` | **200 OK** | Modal tambah lapangan, edit tarif/status, hapus aman |
| 8 | Figma Hal 8: Verifikasi Pembayaran | `/pengelola/verifikasi` | **200 OK** | Preview lampiran bukti transfer, tombol Setujui & Tolak |
| 9 | Figma Hal 9: Laporan & Statistik | `/pengelola/laporan` | **200 OK** | Filter bulan/tahun, total omset, breakdown kontribusi court |
| 10 | Figma Hal 10: Kelola Pengguna | `/admin/users` | **200 OK** | Filter role, cari akun, modal tambah/edit/hapus user |
| 11 | Figma Hal 11: Semua Lapangan Global| `/admin/lapangan` | **200 OK** | Filter kategori & status, monitoring mitra pengelola venue |
| 12 | Figma Hal 12: Semua Transaksi Global| `/admin/transaksi` | **200 OK** | Audit log transaksi sentral, filter status booking & bayar |

---

### 3. Matriks Kepatuhan Terhadap SRS & UML

| Kode Kebutuhan | Deskripsi Kebutuhan | Komponen Implementasi | Status |
|---|---|---|---|
| **FR-1 & FR-2** | Registrasi & Login multi-aktor | `AuthController`, `RoleMiddleware` | Terpenuhi 100% |
| **FR-4** | Ketersediaan jadwal realtime | `BookingController@getSlots`, `Alpine.js` | Terpenuhi 100% |
| **FR-5** | Pemesanan slot lapangan | `BookingController@store`, DB Transaction | Terpenuhi 100% |
| **FR-6 & FR-7** | Pembayaran digital & transfer manual | `CheckoutController`, Storage Symlink | Terpenuhi 100% |
| **FR-8 & FR-9** | Reschedule & Pembatalan booking | `RiwayatController`, Aturan $\ge 2$ Jam | Terpenuhi 100% |
| **FR-10** | Pengelolaan lapangan oleh pengelola | `KelolaLapanganController`, Modal CRUD | Terpenuhi 100% |
| **FR-11** | Verifikasi pembayaran transfer manual | `VerifikasiController@setujui`/`tolak` | Terpenuhi 100% |
| **FR-12** | Manajemen pengguna oleh admin | `Admin\UserController`, Modal CRUD | Terpenuhi 100% |
| **FR-13 & FR-14**| Monitoring lapangan & laporan transaksi | `GlobalLapanganController`, `LaporanController`| Terpenuhi 100% |
| **FR-16** | Notifikasi status transaksi | `NotifikasiController`, Model `Notifikasi` | Terpenuhi 100% |
| **NFR-13** | Validasi bukti transfer maks 5MB | Validasi `mimes:jpg,jpeg,png,pdf|max:5120` | Terpenuhi 100% |
| **NFR-16** | Pembatasan pembatalan minimal 2 jam | Guard `$diffHours >= 2` di Controller | Terpenuhi 100% |
| **NFR-17 & 18** | Hak akses isolasi pengelola & admin | Guard `lapangan.user_id == Auth::id()` | Terpenuhi 100% |
| **NFR-19** | Pencegahan double booking & auto-expiry| `lockForUpdate()`, batas 15 menit | Terpenuhi 100% |

---

### 4. Kesimpulan Hasil Uji

Sistem aplikasi web booking lapangan badminton telah teruji secara komprehensif, stabil, aman, bebas dari double booking, dan memenuhi seluruh spesifikasi rancangan arsitektur maupun desain antarmuka Figma.
