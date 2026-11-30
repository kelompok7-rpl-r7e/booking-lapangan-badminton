# MATRIKS FITUR SISTEM DAN ROLE-BASED ACCESS CONTROL (RBAC)
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**

---

## 1. Ringkasan Aktor dan Peran
Sistem mengimplementasikan Role-Based Access Control (RBAC) dengan pemisahan wewenang ketat (NFR-08) untuk tiga kelompok pengguna:
1. **Pelanggan (Customer / User Penyewa)**
2. **Pengelola (Venue / Court Manager)**
3. **Admin Sistem (Super Administrator)**

---

## 2. Rincian Fitur Per Role

### 2.1 Modul Fitur Pelanggan (Customer)
| No | Kode Fitur | Nama Fitur | Deskripsi Fungsional & Aturan Bisnis | Rujukan SRS / UML / Figma |
| :---: | :--- | :--- | :--- | :--- |
| 1 | **CUS-01** | Registrasi Akun Pelanggan | Pengguna baru mengisi Nama Lengkap, Email, Password untuk membuat akun penyewa. | FR-3, Use Case Registrasi, Figma Hal 2 |
| 2 | **CUS-02** | Login & Otentikasi Pelanggan | Masuk menggunakan email dan password dengan enkripsi hash (bcrypt/argon2). | FR-1, FR-2, NFR-07, Figma Hal 1 |
| 3 | **CUS-03** | Pencarian & Jadwal Ketersediaan Real-Time | Melihat kalender tanggal (horizontal date picker) dan kartu lapangan (tipe lantai, indoor/outdoor, tarif per jam). | FR-9, Use Case Lihat Jadwal, Figma Hal 3 |
| 4 | **CUS-04** | Pemilihan Slot Jam (Grid Selector) | Memilih satu atau beberapa jam sewa lapangan dengan indikator warna: Putih (tersedia), Abu (terisi), Ungu (dipilih). | FR-10, Figma Hal 3 |
| 5 | **CUS-05** | Proteksi Anti-Double Booking | Sistem memvalidasi ketersediaan slot saat pengguna menekan tombol "Booking Sekarang". Jika slot sudah terisi, booking ditolak. | FR-11, Activity Booking |
| 6 | **CUS-06** | Ringkasan Booking & Estimasi Biaya | Menampilkan ringkasan: Nama Lapangan, Tanggal Main, Rentang Jam (misal: 18.00–20.00), dan Total Tagihan. | Figma Hal 3 |
| 7 | **CUS-07** | Pembayaran via Payment Gateway | Membayar menggunakan Virtual Account atau E-Wallet dengan status yang terupdate otomatis via webhook callback. | FR-8, FR-12, FR-13, Figma Hal 4 |
| 8 | **CUS-08** | Pembayaran Manual Transfer Bank & Upload Bukti | Memilih transfer rekening manual dan mengunggah bukti bayar format JPG/PNG/PDF (maksimal 5MB). | FR-14, NFR-02, Use Case Upload Bukti, Figma Hal 4 |
| 9 | **CUS-09** | Countdown Timer Pembayaran 15 Menit | Timer mundur (14:59). Jika waktu habis sebelum pelunasan, booking otomatis dibatalkan (*Expired*). | NFR-19, State Machine, Figma Hal 4 |
| 10 | **CUS-10** | Pembatalan Pemesanan (*Cancel Booking*) | Pelanggan dapat membatalkan pesanan sebelum batas waktu yang ditentukan (minimal 2 jam sebelum waktu sewa). | NFR-16, Use Case Batalkan/Reschedule, State Machine |
| 11 | **CUS-11** | Penjadwalan Ulang (*Reschedule Booking*) | Pelanggan dapat mengubah tanggal atau jam booking yang telah terkonfirmasi (minimal 2 jam sebelum waktu sewa). | Use Case Batalkan/Reschedule, State Machine, Class Diagram |
| 12 | **CUS-12** | Riwayat Pemesanan (*Booking History*) | Menampilkan daftar seluruh transaksi booking dengan tab filter (Semua, Aktif, Selesai) dan badge status (Pending, Confirmed, Completed, Cancelled). | FR-15, Use Case Lihat Riwayat, Figma Hal 5 |
| 13 | **CUS-13** | Pusat Notifikasi (*In-App Notification*) | Menampilkan daftar notifikasi status booking (Menunggu pembayaran, dikonfirmasi, selesai, dibatalkan) dengan tombol "Tandai dibaca". | FR-17, Use Case Notifikasi, Figma Hal 6 |

---

### 2.2 Modul Fitur Pengelola Lapangan (Manager)
| No | Kode Fitur | Nama Fitur | Deskripsi Fungsional & Aturan Bisnis | Rujukan SRS / UML / Figma |
| :---: | :--- | :--- | :--- | :--- |
| 1 | **MGR-01** | Login Pengelola | Masuk ke antarmuka dashboard pengelola dengan kredensial terdaftar. | FR-1, FR-2, NFR-08 |
| 2 | **MGR-02** | Tambah Data Lapangan Baru | Menambahkan unit lapangan baru (nama lapangan, jenis karpet, deskripsi, foto). | FR-4, Class Diagram `tambahLapangan()`, Figma Hal 7 |
| 3 | **MGR-03** | Edit Data Lapangan | Memperbarui nama, fasilitas, dan spesifikasi unit lapangan. | FR-5, Class Diagram `editLapangan()`, Figma Hal 7 |
| 4 | **MGR-04** | Hapus Data Lapangan | Menghapus unit lapangan dari sistem pengelola. | FR-6, Class Diagram `hapusLapangan()`, Figma Hal 7 |
| 5 | **MGR-05** | Atur Jadwal Operasional & Harga Sewa | Menentukan jam buka-tutup (misal: 08.00–23.00) dan tarif sewa per jam untuk masing-masing lapangan. | FR-7, NFR-17, Class Diagram `aturJadwalHarga()`, Figma Hal 7 |
| 6 | **MGR-06** | Verifikasi Pembayaran Manual | Melihat kartu bukti transfer pelanggan (preview JPG/PNG/PDF), mengecek nominal, dan memilih tombol "Setujui" atau "Tolak". | FR-14, Activity Bayar Manual, Figma Hal 8 |
| 7 | **MGR-07** | Dashboard Statistik & Laporan Booking | Melihat ringkasan metrik: Total Booking, Total Pendapatan (Rp), dan Persentase Slot Terisi (%). | FR-16, Use Case Laporan, Figma Hal 9 |
| 8 | **MGR-08** | Filter Laporan Harian & Bulanan | Beralih antara tampilan laporan harian dan bulanan dengan visualisasi grafik batang (Booking per hari: Sen - Min). | FR-16, Figma Hal 9 |

---

### 2.3 Modul Fitur Admin Sistem (Super Administrator)
| No | Kode Fitur | Nama Fitur | Deskripsi Fungsional & Aturan Bisnis | Rujukan SRS / UML / Figma |
| :---: | :--- | :--- | :--- | :--- |
| 1 | **ADM-01** | Login Admin | Masuk ke antarmuka kontrol sistem terpusat. | FR-1, FR-2, NFR-08, NFR-18 |
| 2 | **ADM-02** | Kelola Data Pengguna (User Management) | Melihat seluruh pengguna sistem (Pelanggan, Pengelola, Admin) dalam bentuk tabel dengan badge peran. | Use Case Kelola Pengguna, Figma Hal 10 |
| 3 | **ADM-03** | Pencarian Pengguna (*Search User*) | Mencari akun pengguna berdasarkan nama atau alamat email. | Figma Hal 10 |
| 4 | **ADM-04** | Tambah Akun Pengguna Baru | Menambahkan pengguna baru secara manual dengan penentuan role langsung. | Figma Hal 10 |
| 5 | **ADM-05** | Edit Data Pengguna | Mengubah informasi profil, email, atau hak akses akun pengguna. | Figma Hal 10 |
| 6 | **ADM-06** | Nonaktifkan Akun Pengguna | Memblokir atau menonaktifkan akun yang melanggar aturan tanpa menghapus data histori transaksi. | Figma Hal 10 |
| 7 | **ADM-07** | Monitoring & Kelola Semua Lapangan | Meninjau seluruh lapangan badminton yang terdaftar dari seluruh pengelola di sistem, lengkap dengan nama pemilik pengelola dan harga sewa. | NFR-18, Figma Hal 11 |
| 8 | **ADM-08** | Edit & Hapus Lapangan Global | Hak intervensi admin untuk mengedit atau menghapus lapangan jika terdapat pelanggaran atau duplikasi data. | Class Diagram `kelolaLapangan()`, Figma Hal 11 |
| 9 | **ADM-09** | Monitoring Semua Transaksi Sistem | Melihat log seluruh booking dan pembayaran sistem dengan ID unik (#0001, #0002, dst). | Class Diagram `kelolaTransaksi()`, Figma Hal 12 |
| 10 | **ADM-10**| Filter Status Transaksi Global | Menyaring transaksi berdasarkan status: `Semua`, `Pending`, `Expired`, `Confirmed`, `Completed`, `Cancelled`. | Figma Hal 12 |

---

## 3. Matriks Matriks Akses Peran (CRUD Permissions Table)

| Modul Entitas | Aksi / Fitur | Pelanggan | Pengelola | Admin Sistem |
| :--- | :--- | :---: | :---: | :---: |
| **Autentikasi** | Registrasi Akun Mandiri | Ya | Tidak (Dibuatkan Admin) | Tidak (Seed/Admin) |
| | Login / Logout | Ya | Ya | Ya |
| **Data Pengguna** | Edit Profil Sendiri | Ya | Ya | Ya |
| | Kelola Semua Pengguna (CRUD) | Tidak | Tidak | **Ya (Penuh)** |
| **Data Lapangan** | Lihat Katalog & Jadwal Lapangan | **Ya (Read-Only)** | Ya | Ya |
| | Tambah/Edit/Hapus Lapangan Sendiri | Tidak | **Ya (Milik Sendiri)** | **Ya (Semua Lapangan)** |
| | Atur Tarif & Jam Operasional | Tidak | **Ya (Milik Sendiri)** | **Ya** |
| **Booking / Jadwal**| Reservasi Slot Lapangan | **Ya** | Tidak | Monitoring |
| | Batalkan Booking Sendiri (min. 2 jam)| **Ya** | Tidak | Intervensi Khusus |
| | Reschedule Jadwal (min. 2 jam) | **Ya** | Tidak | Intervensi Khusus |
| | Lihat Riwayat Booking Sendiri | **Ya** | Tidak | Tidak |
| | Monitoring Transaksi Seluruh Venue| Tidak | Lapangan Sendiri | **Ya (Semua Venue)** |
| **Pembayaran** | Bayar via Payment Gateway | **Ya** | Tidak | Monitoring |
| | Upload Bukti Transfer Manual | **Ya** | Tidak | Tidak |
| | Verifikasi Bukti Bayar Manual | Tidak | **Ya (Setujui/Tolak)** | **Ya** |
| **Laporan & Log** | Laporan Statistik & Omset | Tidak | **Ya (Venue Sendiri)**| **Ya (Agregat Global)** |
| | Pusat Notifikasi Interaktif | **Ya** | Ya | Ya |
