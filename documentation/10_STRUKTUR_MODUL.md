# PERANCANGAN STRUKTUR MODUL DAN INTERAKSI SISTEM
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen: `documentation/10_STRUKTUR_MODUL.md`**

---

## 1. Dekomposisi Modul Fungsional Aplikasi
Aplikasi Booking Lapangan Badminton dibagi menjadi 6 modul fungsional utama yang saling terisolasi secara *high cohesion, low coupling* sesuai arsitektur MVC Laravel:

```
+───────────────────────────────────────────────────────────────────────────────────+
|                        MODUL INTI APLIKASI LAPANGAN BADMINTON                     |
+───────────────────────────────────────────────────────────────────────────────────+
| 1. Modul Autentikasi & Pengguna (Auth & User Management)                          |
| 2. Modul Pengelolaan Lapangan (Court Management)                                  |
| 3. Modul Reservasi & Mesin Booking (Booking Engine & Anti-Double Booking)        |
| 4. Modul Pembayaran Digital & Verifikasi Manual (Payment & Auto-Expiry Scheduler) |
| 5. Modul Notifikasi Terintegrasi (In-App Notification Center & Observers)        |
| 6. Modul Laporan & Dashboard Analitik (Analytics & Reporting Engine)              |
+───────────────────────────────────────────────────────────────────────────────────+
```

---

## 2. Rincian dan Tanggung Jawab Setiap Modul

### 2.1 Modul 1: Autentikasi & Pengguna (Auth & User Management)
- **Tujuan**: Mengelola siklus hidup kredensial akun pengguna, otentikasi multi-peran, proteksi sesi, dan kontrol akses super administrator.
- **Komponen Controller**:
  - `AuthController`: Registrasi pelanggan baru (`register()`), login kredensial email-password (`login()`), dan logout pembersihan sesi (`logout()`).
  - `Admin\UserController`: Tampilan daftar pengguna sistem, fitur pencarian nama/email, formulir tambah akun, edit profil, dan sakelar penonaktifan akun (`toggleStatus()`).
- **Middleware**:
  - `RoleMiddleware`: Memvalidasi peran pengguna pada session token (`pelanggan`, `pengelola`, `admin`).
  - `SessionTimeoutMiddleware`: Melakukan pengecekan inaktivitas $\ge 30$ menit (NFR-09).
- **Rujukan Figma**: Halaman 1 (Masuk), Halaman 2 (Daftar), Halaman 10 (Kelola Pengguna Admin).

### 2.2 Modul 2: Pengelolaan Lapangan (Court Management)
- **Tujuan**: Mengelola data fisik lapangan badminton, spesifikasi karpet lantai, jam operasional, dan tarif sewa per jam.
- **Komponen Controller**:
  - `Pengelola\CourtController`: Menampilkan tabel lapangan milik pengelola sendiri (NFR-17), formulir tambah lapangan baru, edit spesifikasi & jam operasional, serta penghapusan lapangan.
  - `Admin\CourtMonitorController`: Menampilkan seluruh lapangan dari semua mitra pengelola (NFR-18) dan hak intervensi hapus/edit global.
- **Service Pendukung**:
  - `CourtScheduleService`: Menghitung jam slot aktif berdasarkan rentang `jam_buka` s/d `jam_tutup` dan hari operasional.
- **Rujukan Figma**: Halaman 7 (Kelola Lapangan Pengelola), Halaman 11 (Semua Lapangan Admin).

### 2.3 Modul 3: Reservasi & Mesin Booking (Booking Engine)
- **Tujuan**: Menyediakan visualisasi ketersediaan slot jam secara *real-time*, akumulasi biaya sewa, pemesanan multi-slot bersambung, dan proteksi anti-*double booking*.
- **Komponen Controller**:
  - `Pelanggan\BookingController`: Menampilkan kalender tanggal horizontal dan kartu lapangan, merender status slot jam (Putih, Abu-abu, Ungu), validasi form booking, membatalkan booking, dan reschedule jadwal.
  - `Pelanggan\HistoryController`: Menampilkan riwayat transaksi pengguna dengan filter (Semua, Aktif, Selesai).
- **Service Pendukung**:
  - `BookingLockService`: Mengeksekusi query *pessimistic locking* (`lockForUpdate()`) di dalam `DB::transaction()` untuk menjamin ketiadaan konflik slot pada detik yang sama (FR-11).
  - `ScheduleValidationService`: Memvalidasi bahwa pembatalan atau perubahan jadwal (reschedule) memenuhi aturan batas waktu minimal 2 jam sebelum jadwal main (NFR-16).
- **Rujukan Figma**: Halaman 3 (Pilih Jadwal Main & Ringkasan), Halaman 5 (Riwayat Booking).

### 2.4 Modul 4: Pembayaran Digital & Verifikasi Manual
- **Tujuan**: Memfasilitasi pembayaran otomatis via Payment Gateway, penerimaan berkas bukti transfer bank manual, verifikasi oleh pengelola, dan timer pembatalan otomatis 15 menit.
- **Komponen Controller**:
  - `Pelanggan\PaymentController`: Menampilkan halaman pilihan metode bayar, menginisiasi Snap Token Midtrans, dan memproses upload berkas bukti transfer manual.
  - `Pengelola\VerificationController`: Menampilkan galeri kartu bukti transfer (Figma Hal 8) dan memproses aksi tombol `Setujui` atau `Tolak`.
  - `Webhook\PaymentWebhookController`: Menerima sinyal callback HTTP POST dari Payment Gateway untuk pembaruan instan status pembayaran (`Confirmed`).
- **Service & Scheduler**:
  - `PaymentGatewayService`: Klien komunikasi REST API ke Midtrans / Xendit.
  - `CancelExpiredBookings (Command)`: Scheduler Laravel yang berjalan di background setiap menit untuk memeriksa dan mengubah status booking yang melewati batas 15 menit menjadi `Expired` (NFR-19).
- **Rujukan Figma**: Halaman 4 (Pembayaran & Timer 14:59), Halaman 8 (Verifikasi Pembayaran Pengelola).

### 2.5 Modul 5: Notifikasi Terintegrasi (Notification Center)
- **Tujuan**: Mengelola penerbitan dan visualisasi notifikasi status transaksi kepada pengguna secara transparan.
- **Komponen Controller**:
  - `Pelanggan\NotificationController`: Menampilkan daftar kartu notifikasi sesuai kategori status (`Pending`, `Confirmed`, `Completed`, `Cancelled`) dan mengeksekusi aksi "Tandai dibaca".
- **Service & Event Observers**:
  - `NotificationService`: Menulis record notifikasi ke tabel `notifikasis` seketika terjadi pembaruan status booking (FR-17).
  - `SendEmailNotificationListener`: Listener asinkron untuk pengiriman email tiket/konfirmasi (opsional).
- **Rujukan Figma**: Halaman 6 (Pusat Notifikasi Interaktif).

### 2.6 Modul 6: Laporan & Dashboard Analitik
- **Tujuan**: Menghitung metrik performa operasional venue badminton dan menyajikan visualisasi data transaksi sistem.
- **Komponen Controller**:
  - `Pengelola\ReportController`: Menghitung total booking, total omset pendapatan (Rp), persentase tingkat keterisian slot (%), dan merender grafik batang pemesanan harian (Sen-Min) atau bulanan.
  - `Admin\TransactionController`: Memantau seluruh transaksi pemesanan global sistem dengan tab penyaringan status: `Semua`, `Pending`, `Expired`, `Confirmed`, `Completed`, `Cancelled`.
- **Rujukan Figma**: Halaman 9 (Laporan Booking Pengelola), Halaman 12 (Semua Transaksi Admin).

---

## 3. Matriks Ketergantungan dan Alur Antar Modul (Inter-Module Dependency)

```mermaid
flowchart LR
    Modul_Auth["Modul 1:\nAutentikasi & Pengguna"]
    Modul_Court["Modul 2:\nPengelolaan Lapangan"]
    Modul_Booking["Modul 3:\nReservasi & Mesin Booking"]
    Modul_Payment["Modul 4:\nPembayaran & Auto-Expiry"]
    Modul_Notif["Modul 5:\nNotifikasi Terintegrasi"]
    Modul_Report["Modul 6:\nLaporan & Dashboard"]

    Modul_Auth -->|Memberikan Hak Akses RBAC| Modul_Court
    Modul_Auth -->|Memberikan Sesi User| Modul_Booking
    Modul_Auth -->|Otorisasi Verifikator| Modul_Payment

    Modul_Court -->|Menyediakan Katalog & Jam Buka| Modul_Booking
    Modul_Booking -->|Menerbitkan Tagihan & Kunci Slot| Modul_Payment

    Modul_Payment -->|Callback Sukses / Ditolak| Modul_Booking
    Modul_Payment -->|Memicu Event Notifikasi| Modul_Notif
    Modul_Booking -->|Memicu Event Notifikasi| Modul_Notif

    Modul_Booking -->|Menyuplai Data Transaksi| Modul_Report
    Modul_Payment -->|Menyuplai Data Omset Keuangan| Modul_Report
```

---

## 4. Protokol Komunikasi dan Pertukaran Data

1. **Komunikasi Frontend ke Controller**:
   - Menggunakan format **HTTP POST / GET** dengan proteksi token **`@csrf`** untuk submit formulir reguler.
   - Menggunakan format **Fetch API (AJAX JSON)** untuk interaksi tanpa reload halaman:
     - Pengecekan ketersediaan slot saat pergantian tanggal kalender (Figma Hal 3).
     - Polling status countdown timer dan status pembayaran otomatis (Figma Hal 4).
     - Tombol "Tandai dibaca" pada pusat notifikasi (Figma Hal 6).
2. **Komunikasi Controller ke External Payment Gateway**:
   - Protokol: **HTTPS REST API** dengan header otorisasi Server Key (*Basic Auth* terenkripsi Base64).
   - Format pertukaran: Request payload **JSON** dan Callback webhook **JSON**.
3. **Komunikasi Controller ke Penyimpanan Berkas**:
   - Menggunakan driver lokal Laravel Storage: `Storage::disk('public')->putFileAs(...)`.
   - File bukti transfer disimpan dengan penamaan unik berbasis UUID: `storage/app/public/bukti_pembayaran/{uuid}.{ext}` untuk mencegah penimpaan file (*file collision*).
