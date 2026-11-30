# ROADMAP IMPLEMENTASI REKAYASA PERANGKAT LUNAK (RPL) 1 - 15
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**

---

Roadmap ini disusun terstruktur berdasarkan siklus hidup pengembangan perangkat lunak (Software Development Life Cycle / SDLC) standar kurikulum mata kuliah Rekayasa Perangkat Lunak (15 Pertemuan / Tahapan Kerja Proyek):

```
[Tahap 1-4: Analisis & Spesifikasi] ──> [Tahap 5-7: Perancangan Arsitektur & UI] ──> [Tahap 8: Review Tengah Proyek]
                                                                                              │
[Tahap 14-15: Pengujian & Rilis]   <── [Tahap 12-13: Pembayaran & Fitur Admin]  <── [Tahap 9-11: Core Engineering & Booking]
```

---

## Rincian Tahapan Roadmap RPL (Nomor 1 s/d 15)

### Tahap 1: Inisiasi Proyek & Analisis Kebutuhan Sistem (SRS & Scope)
- **Tujuan**: Memetakan latar belakang masalah pemesanan lapangan olahraga badminton konvensional, merumuskan batasan masalah, dan menyusun spesifikasi kebutuhan sistem.
- **Aktivitas Kunci**:
  - Mengkaji dokumen `SOFTWARE REQUIREMENTS SPECIFICATION (SRS)` Kelompok 7.
  - Memverifikasi ruang lingkup sistem (standalone web app, multi-peran: Pelanggan, Pengelola, Admin).
  - Menyusun daftar 17 Functional Requirements (FR-1 s/d FR-17) dan 15 Non-Functional Requirements (NFR-01 s/d NFR-15) serta 4 Business Rules (NFR-16 s/d NFR-19).
- **Luaran (Deliverables)**: Dokumen Final Analisis SRS, Ruang Lingkup Proyek & Daftar Pemangku Kepentingan.

---

### Tahap 2: Pemodelan Proses Bisnis & Use Case Diagram (Actor & System Boundary)
- **Tujuan**: Memodelkan interaksi fungsional antara pengguna (manusia & sistem luar) dengan batas aplikasi booking.
- **Aktivitas Kunci**:
  - Menganalisis 4 Aktor: Pelanggan, Pengelola Lapangan, Admin Sistem, dan Payment Gateway.
  - Mendefinisikan 14 Use Case dan relasi stereotipe:
    - `«include»`: Booking Lapangan -> Lihat Jadwal Ketersediaan; Booking Lapangan -> Melakukan Pembayaran.
    - `«extend»`: Melakukan Pembayaran -> Upload Bukti Transfer; Kelola Data Lapangan -> Tambah, Edit, Hapus.
  - Menyusun Use Case Specification (alur utama, alur alternatif, prakondisi, dan pascakondisi).
- **Luaran (Deliverables)**: Diagram Use Case UML standar dan dokumen narasi skenario Use Case.

---

### Tahap 3: Pemodelan Alur Aktivitas & Interaksi (Activity Diagram & Sequence Diagram)
- **Tujuan**: Menggambarkan aliran kerja operasional sistem dan pertukaran pesan antar objek software secara berurutan.
- **Aktivitas Kunci**:
  - Menyusun Activity Diagram untuk alur pemesanan digital (*Activity Booking*) dan jalur verifikasi manual (*Activity Bayar Manual*).
  - Menyusun Sequence Diagram interaksi MVC (*Pelanggan* -> *View* -> *Booking/Payment Controller* -> *Database Model* -> *Payment Gateway/Pengelola*).
  - Memodelkan alur penolakan bukti bayar (*alternative exception flow*) dan validasi berkas upload (maks 5MB, format JPG/PNG/PDF).
- **Luaran (Deliverables)**: Activity Diagram & Sequence Diagram lengkap (alur sukses, timeout, dan penolakan).

---

### Tahap 4: Pemodelan Transisi Status Sistem (State Machine Diagram)
- **Tujuan**: Memodelkan daur hidup (*life-cycle state*) dari entitas transaksi pemesanan lapangan (`Booking`).
- **Aktivitas Kunci**:
  - Mendefinisikan 5 status inti: `Pending`, `Expired`, `Confirmed`, `Cancelled`, `Completed`.
  - Mengonfigurasi *entry actions* dan *event guards*:
    - `timer 15 menit` memicu status `Expired` (NFR-19).
    - `pembayaran berhasil / bukti transfer diverifikasi` memicu status `Confirmed`.
    - `pembatalan/reschedule` dengan syarat guard minimal 2 jam sebelum waktu sewa (NFR-16).
    - `jadwal selesai digunakan` memicu transisi otomatis ke `Completed`.
- **Luaran (Deliverables)**: Dokumen State Machine Diagram dan tabel aturan transisi status booking.

---

### Tahap 5: Pemodelan Data & Struktur Statis (Class Diagram, Object Diagram & ERD)
- **Tujuan**: Merancang blueprint struktur kelas berorientasi objek (OOP) dan memetakan struktur data runtime.
- **Aktivitas Kunci**:
  - Merancang struktur generalisasi kelas: `User` diwarisi oleh `Pelanggan`, `Pengelola`, dan `Admin`.
  - Merancang kelas transaksional: `Booking`, `Lapangan`, `Pembayaran` beserta atribut dan metodenya.
  - Memvalidasi kardinalitas: `Pelanggan (1)` -- `(0..*) Booking`, `Pengelola (1)` -- `(1..*) Lapangan`, `Booking (0..*)` -- `(1) Lapangan`, `Booking (1)` -- `(0..1) Pembayaran`.
  - Mengkaji instansiasi runtime pada Object Diagram (snapshot data konkret).
  - Merancang skema Entity-Relationship Diagram (ERD) dan struktur tabel fisik basis data relasional.
- **Luaran (Deliverables)**: Class Diagram, Object Diagram, Data Dictionary, dan Skema ERD ternormalisasi (3NF).

---

### Tahap 6: Perancangan Arsitektur Sistem & Infrastruktur (Deployment Diagram)
- **Tujuan**: Menentukan topologi penyebaran perangkat keras, lingkungan eksekusi, protokol jaringan, dan integrasi pihak ketiga.
- **Aktivitas Kunci**:
  - Memetakan 3 Node utama: Perangkat Pengguna (Browser HTML5), Application Server (Laravel/Node.js MVC), dan Database Server (MySQL/PostgreSQL).
  - Menetapkan protokol komunikasi aman HTTPS (SSL/TLS - NFR-10) dan query relasional berparameter (SQL).
  - Merancang integrasi antarmuka eksternal: Payment Gateway REST API (Midtrans/Xendit callback) dan Mailer Service.
  - Merancang strategi backup data harian otomatis (NFR-04).
- **Luaran (Deliverables)**: Deployment Diagram Arsitektur Sistem dan Dokumen Spesifikasi Konfigurasi Server.

---

### Tahap 7: Perancangan Desain Antarmuka Pengguna (UI/UX Design - Figma Mockup)
- **Tujuan**: Mengembangkan desain antarmuka pengguna interaktif dengan mengacu pada 12 halaman desain Figma Kelompok 7.
- **Aktivitas Kunci**:
  - Membedah dan mengunci desain 12 Halaman Figma:
    - *Modul Umum*: Login (Halaman 1), Registrasi (Halaman 2).
    - *Modul Pelanggan*: Pemilihan Jadwal Slot & Ringkasan (Halaman 3), Pembayaran & Upload (Halaman 4), Riwayat Booking (Halaman 5), Notifikasi (Halaman 6).
    - *Modul Pengelola*: Kelola Lapangan (Halaman 7), Verifikasi Pembayaran (Halaman 8), Laporan & Grafik (Halaman 9).
    - *Modul Admin*: Kelola Pengguna (Halaman 10), Semua Lapangan (Halaman 11), Semua Transaksi (Halaman 12).
  - Merancang desain pelengkap yang belum ada di mockup (modal/form dialog tambah & edit lapangan, popup tambah/edit user, dan aksi batal/reschedule).
- **Luaran (Deliverables)**: Design System, UI Kit, Mockup High-Fidelity 12 Layar, dan Prototype Alur Interaksi.

---

### Tahap 8: Evaluasi Tengah Proyek (Mid-Term Project Review & Baseline Freeze)
- **Tujuan**: Melakukan audit komparasi silang (*cross-check*) menyeluruh antara dokumen SRS, Diagram UML, dan Desain Figma sebelum tahap pengodean dimulai.
- **Aktivitas Kunci**:
  - Melakukan verifikasi keterlacakan (*traceability check*) FR & NFR terhadap desain arsitektur dan antarmuka.
  - Memfinalisasi resolusi atas selisih dokumen (Gap Analysis).
  - Menetapkan *Baseline Architecture Freeze* sebagai acuan baku pengembangan kode program.
- **Luaran (Deliverables)**: Berita Acara Review Tengah Semester, Laporan Gap Analysis, dan Lembar Persetujuan Desain.

---

### Tahap 9: Setup Lingkungan Pengembangan & Fondasi Basis Data (Database & Auth RBAC)
- **Tujuan**: Menginisiasi repositori kode sumber, dependensi framework, migrasi database, dan fondasi keamanan.
- **Aktivitas Kunci**:
  - Inisialisasi struktur proyek MVC (Laravel / Node.js) sesuai NFR-13.
  - Membuat berkas migrasi database (`users`, `lapangan`, `bookings`, `pembayarans`, `notifikasis`).
  - Mengimplementasikan enkripsi password bcrypt/argon2 (NFR-07) dan middleware otentikasi Role-Based Access Control (RBAC) 3 peran (NFR-08).
  - Menyiapkan database seeder untuk data awal Administrator dan akun dummy pengujian.
- **Luaran (Deliverables)**: Repositori proyek siap pakai, migrasi & seeder database berhasil dieksekusi, middleware RBAC teruji.

---

### Tahap 10: Implementasi Modul Autentikasi & Manajemen Data Lapangan (CRUD Pengelola)
- **Tujuan**: Membangun modul login/registrasi pengguna serta manajemen lapangan oleh Pengelola.
- **Aktivitas Kunci**:
  - Mengembangkan tampilan antarmuka Login dan Registrasi persis sesuai mockup Figma Halaman 1 & 2.
  - Mengembangkan dashboard Pengelola: modul *Kelola Lapangan* (Figma Halaman 7).
  - Mengimplementasikan operasi CRUD lapangan (Tambah, Edit, Hapus) dengan aturan isolasi data: pengelola hanya dapat mengelola lapangannya sendiri (NFR-17).
  - Mengembangkan pengaturan rentang jadwal operasional dan tarif per jam.
- **Luaran (Deliverables)**: Fitur Login, Registrasi, dan CRUD Lapangan Pengelola selesai dan tervalidasi.

---

### Tahap 11: Implementasi Modul Reservasi & Mesin Anti-Double Booking (Pelanggan)
- **Tujuan**: Membangun antarmuka interaktif pemilihan jadwal lapangan dan logika pemesanan real-time bagi pelanggan.
- **Aktivitas Kunci**:
  - Mengembangkan halaman *Pilih Jadwal Main* (Figma Halaman 3) dengan kalender tanggal horizontal dan grid slot jam (indikator putih, abu-abu, ungu).
  - Membangun kalkulator otomatis ringkasan biaya booking (multi-slot jam sewa).
  - Mengimplementasikan mekanisme penguncian transaksi (*database pessimistic lock / atomic transaction*) untuk menjamin tidak terjadi *double booking* pada slot jam yang sama (FR-11).
  - Membuat record booking status `Pending` dan menginisiasi batas bayar 15 menit (NFR-19).
- **Luaran (Deliverables)**: Mesin pemesanan lapangan badminton real-time bebas konflik *double booking*.

---

### Tahap 12: Implementasi Modul Pembayaran Digital, Upload Manual & Auto-Expiry Scheduler
- **Tujuan**: Membangun sistem transaksi pembayaran ganda (Payment Gateway & Transfer Manual) beserta mekanisme timer pembatalan otomatis.
- **Aktivitas Kunci**:
  - Mengembangkan antarmuka *Pembayaran* (Figma Halaman 4) dengan countdown timer aktif (14:59).
  - Mengintegrasikan API Payment Gateway (Virtual Account & E-Wallet) dan endpoint webhook callback untuk update status otomatis (FR-13).
  - Mengembangkan fitur upload berkas bukti transfer manual dengan validasi server-side format (JPG, PNG, PDF) dan ukuran maksimal 5MB (FR-14, NFR-02).
  - Membangun antarmuka Pengelola: *Verifikasi Pembayaran* (Figma Halaman 8) dengan aksi tombol `Setujui` dan `Tolak`.
  - Mengimplementasikan background job / cron scheduler pembatalan otomatis booking yang melewati batas 15 menit menjadi `Expired` (NFR-19).
- **Luaran (Deliverables)**: Modul pembayaran gateway, upload bukti transfer manual, verifikasi pengelola, dan auto-expiry timer berfungsi penuh.

---

### Tahap 13: Implementasi Modul Riwayat, Notifikasi, Dashboard Laporan & Hak Akses Admin
- **Tujuan**: Melengkapi seluruh fitur pemantauan transaksi, pelaporan keuangan, dan modul kontrol administrator.
- **Aktivitas Kunci**:
  - Mengembangkan halaman *Riwayat Booking* Pelanggan dengan filter tab (Semua, Aktif, Selesai) dan fitur aksi Batal/Reschedule (Figma Halaman 5).
  - Mengembangkan halaman *Notifikasi Status Booking* Pelanggan (Figma Halaman 6).
  - Mengembangkan halaman *Laporan Booking* Pengelola (Figma Halaman 9) dengan grafik batang omset harian/bulanan.
  - Mengembangkan antarmuka kontrol Admin Sistem: *Kelola Pengguna* (Halaman 10), *Semua Lapangan* (Halaman 11), dan *Semua Transaksi Global* (Halaman 12).
- **Luaran (Deliverables)**: Seluruh modul pendukung (Pelanggan, Pengelola, Admin) terintegrasi secara fungsional.

---

### Tahap 14: Pengujian Sistem Menyeluruh (Black Box, Functional Testing & Validasi NFR)
- **Tujuan**: Memverifikasi stabilitas, kesesuaian fungsional, dan pemenuhan seluruh parameter non-fungsional aplikasi.
- **Aktivitas Kunci**:
  - Melakukan pengujian fungsional *Black Box Testing* untuk 17 Functional Requirements (FR-1 s/d FR-17).
  - Melakukan simulasi *concurrency testing* pencegahan double-booking pada detik yang sama.
  - Melakukan pengujian performa respons sistem $\le 3$ detik (NFR-01) dan upload $\le 5$ detik (NFR-02).
  - Melakukan pengujian keamanan: hashing password (NFR-07), session timeout 30 menit (NFR-09), proteksi CSRF, XSS, dan SQL Injection.
  - Melakukan User Acceptance Testing (UAT) berdasarkan skenario interaksi pengguna.
- **Luaran (Deliverables)**: Dokumen Test Cases, Laporan Hasil UAT, dan Matriks Hasil Pengujian Black Box.

---

### Tahap 15: Finalisasi Deployment, Dokumentasi Teknis, User Manual & Presentasi Proyek
- **Tujuan**: Menyiapkan rilis aplikasi ke server produksi/staging, melengkapi berkas pelaporan, dan menyiapkan bahan sidang presentasi.
- **Aktivitas Kunci**:
  - Melakukan konfigurasi web server (HTTPS SSL/TLS - NFR-10) dan database backup harian otomatis (NFR-04).
  - Menyusun dokumen *User Manual* untuk Pelanggan, Pengelola, dan Administrator (SRS Bab 2.6).
  - Menyusun slide presentasi proyek akhir Rekayasa Perangkat Lunak beserta demo video aplikasi.
  - Mempersiapkan repositori final dan serah terima dokumen proyek.
- **Luaran (Deliverables)**: Aplikasi Web Live Deployment, Buku Panduan Pengguna (User Manual), Laporan Akhir Proyek RPL, dan Slide Presentasi Ujian.
