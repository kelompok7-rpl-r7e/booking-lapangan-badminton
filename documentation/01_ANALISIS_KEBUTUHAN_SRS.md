# ANALISIS KEBUTUHAN SISTEM BERDASARKAN DOKUMEN SRS
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**

---

## 1. Informasi Dokumen & Konteks Proyek
- **Judul Proyek**: Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web
- **Instansi**: Program Studi Teknik Informatika, Fakultas Teknik dan Ilmu Komputer, Universitas Indraprasta PGRI (2026)
- **Penyusun (Kelompok 7)**:
  1. Muhammad Rafi Baihaqi (202343500462)
  2. Muhamad Rangga Yanuar (202343500439)
  3. Nurmansyah (202343500417)
- **Dokumen Acuan**: `SOFTWARE REQUIREMENTS SPECIFICATION_KEL 7_fix.pdf` (Standar IEEE 29148 / Karl Wiegers)
- **Referensi Standar**:
  - IEEE 29148: Systems and Software Engineering – Requirements Engineering
  - Sommerville, I., Software Engineering
  - Pressman, R., Software Engineering: A Practitioner’s Approach
  - Template SRS – Karl Wiegers

---

## 2. Ruang Lingkup Produk & Deskripsi Umum (Scope & Overall Description)
Sistem ini merupakan aplikasi berbasis web (*standalone system*) yang menjembatani transaksi antara penyewa (*Pelanggan*) dan penyedia lapangan (*Pengelola*) secara digital, serta diawasi oleh *Admin Sistem*. Sistem dapat dikembangkan terintegrasi dengan Payment Gateway pihak ketiga atau sistem informasi venue olahraga yang lebih besar.

### 2.1 Cakupan Fungsi Produk (Product Scope & Functions - SRS Bab 1.4 & 2.2)
1. Pendaftaran dan otentikasi login pengguna multi-peran (Pelanggan, Pengelola, Admin).
2. Pencarian dan pemilihan lapangan olahraga badminton berdasarkan jadwal ketersediaan kosong.
3. Pemesanan (*booking*) slot jadwal lapangan (pemilihan tanggal dan jam).
4. Pembayaran online (transfer manual, e-wallet, virtual account via payment gateway).
5. Pembatalan (*cancellation*) dan penjadwalan ulang (*reschedule*) pemesanan.
6. Manajemen data lapangan oleh Admin dan Pengelola.
7. Notifikasi otomatis status pemesanan (*in-app notification* dan kanal eksternal).
8. Riwayat transaksi pengguna dan pelaporan transaksi berkala.

### 2.2 Karakteristik Pengguna (User Classes and Characteristics - SRS Bab 2.3)
1. **Pelanggan (Penyewa)**: Mencari dan memesan lapangan, melakukan pembayaran, mengunggah bukti bayar, membatalkan/reschedule, melihat riwayat booking dan notifikasi.
2. **Pengelola Lapangan**: Mengelola data lapangan miliknya sendiri, mengatur jadwal operasional dan harga sewa, serta memverifikasi konfirmasi pembayaran manual.
3. **Admin Sistem**: Mengelola seluruh data pengguna (Pelanggan, Pengelola, Admin), data lapangan seluruh venue, dan memantau seluruh transaksi pada sistem.

### 2.3 Dokumentasi Pengguna (User Documentation - SRS Bab 2.6)
Sistem wajib menyediakan paket dokumentasi bagi pengguna akhir:
1. **User Manual Sistem**: Panduan komprehensif pengoperasian sistem untuk semua peran.
2. **Panduan Booking dan Pembayaran**: Alur tata cara pemilihan slot hingga pelunasan transaksi.
3. **FAQ Pengguna (Frequently Asked Questions)**: Bantuan mandiri untuk kendala umum.

### 2.4 Asumsi dan Ketergantungan (Assumptions & Dependencies - SRS Bab 2.7)
1. Pengguna memiliki akses koneksi jaringan internet aktif dan stabil.
2. Infrastruktur server web dan basis data beroperasi stabil selama 24/7.
3. Peramban web (*browser*) pengguna mendukung standar HTML5, CSS3, dan JavaScript modern.
4. Layanan pihak ketiga (*third-party Payment Gateway*) tersedia dan beroperasi stabil tanpa gangguan jaringan (*downtime*).

---

## 3. Kebutuhan Antarmuka Eksternal (External Interface Requirements - SRS Bab 3)

### 3.1 Antarmuka Pengguna (User Interfaces - SRS Bab 3.1)
- Halaman Login dan Registrasi akun.
- Dashboard Pelanggan (pencarian, visualisasi slot, dan status pemesanan).
- Dashboard Pengelola Lapangan (manajemen venue, verifikasi manual, dan laporan).
- Halaman Pencarian & Pembayaran (checkout multi-channel & timer batas bayar).
- Halaman Riwayat Transaksi & Pusat Notifikasi.

### 3.2 Antarmuka Perangkat Keras (Hardware Interfaces - SRS Bab 3.2)
- Sisi Server: Server Cloud (VPS/PaaS) atau Server Lokal dengan kapasitas memori dan prosesor yang memadai.
- Sisi Klien: Komputer desktop, laptop, tablet, atau smartphone yang terhubung ke jaringan internet.

### 3.3 Antarmuka Perangkat Lunak & Komunikasi (Software & Communication Interfaces - SRS Bab 3.3 & 3.4)
- **Basis Data**: RDBMS MySQL / PostgreSQL.
- **Framework Aplikasi**: Framework Laravel (PHP) / Node.js API (Arsitektur MVC).
- **Payment Gateway**: Midtrans / Xendit via REST API HTTPS & Webhook Callback.
- **Layanan Notifikasi**: Sistem notifikasi email (SMTP / Mail API) dan pesan WhatsApp otomatis (opsional).
- **Protokol Komunikasi**: Protokol HTTP / HTTPS terenkripsi SSL/TLS (NFR-10).

---

## 4. Kebutuhan Fungsional (Functional Requirements / FR - SRS Bab 4)

| Kode FR | Deskripsi Kebutuhan Fungsional | Aktor Terkait | Kriteria Verifikasi |
| :--- | :--- | :--- | :--- |
| **FR-1** | Sistem harus memverifikasi user berdasarkan email dan password. | Pelanggan, Pengelola, Admin | Uji autentikasi hash bcrypt/argon2. |
| **FR-2** | Sistem harus menolak login jika data yang dimasukkan salah. | Pelanggan, Pengelola, Admin | Muncul pesan error/validasi otentikasi gagal. |
| **FR-3** | Sistem harus menyediakan fitur registrasi akun pelanggan. | Pelanggan | Pengisian formulir nama, email, password baru. |
| **FR-4** | Pengelola dapat menambahkan data lapangan baru. | Pengelola | Form input nama lapangan, tarif/jam, jam operasional. |
| **FR-5** | Pengelola dapat mengedit data lapangan. | Pengelola | Pembaruan data fasilitas dan tarif sewa lapangan. |
| **FR-6** | Pengelola dapat menghapus data lapangan. | Pengelola | Penghapusan / *soft delete* data lapangan. |
| **FR-7** | Pengelola dapat mengatur jadwal ketersediaan dan harga sewa lapangan. | Pengelola | Konfigurasi slot operasional & tarif per jam. |
| **FR-8** | Pelanggan dapat melakukan pembayaran melalui payment gateway. | Pelanggan | Integrasi API snap token (VA / E-Wallet). |
| **FR-9** | Pelanggan dapat melihat jadwal ketersediaan lapangan secara real-time. | Pelanggan | Grid visualisasi slot kosong, terisi, dipilih. |
| **FR-10**| Pelanggan dapat melakukan booking pada slot jadwal yang tersedia. | Pelanggan | Pemilihan slot dan pembuatan record reservasi. |
| **FR-11**| Sistem harus mencegah terjadinya double booking pada slot jadwal yang sama. | Pelanggan, Sistem | Database unique / transaction lock pada slot jam & tanggal. |
| **FR-12**| Pelanggan dapat melakukan pembayaran melalui payment gateway. *(Penegasan pada modul 4.4)* | Pelanggan | Checkout multi-channel payment gateway. |
| **FR-13**| Sistem harus memperbarui status pembayaran secara otomatis setelah pembayaran berhasil. | Sistem, Pelanggan | Webhook callback mengubah status `Pending` -> `Confirmed`. |
| **FR-14**| Pengelola dapat memverifikasi pembayaran manual (transfer bank) beserta bukti unggahannya. | Pengelola | Preview bukti foto/PDF dan aksi Setujui/Tolak. |
| **FR-15**| Pelanggan dapat melihat riwayat transaksi. | Pelanggan | Tabel riwayat transaksi beserta status pemesanan. |
| **FR-16**| Pengelola dapat melihat laporan booking harian/bulanan. | Pengelola | Dashboard grafik booking per hari, pendapatan, okupansi. |
| **FR-17**| Sistem dapat mengirim notifikasi setiap terjadi perubahan status booking (`Pending`, `Confirmed`, `Cancelled`, `Completed`). | Sistem, Pelanggan | Notifikasi realtime in-app dan trigger eksternal. |

---

## 5. Kebutuhan Non-Fungsional (Non-Functional Requirements / NFR - SRS Bab 5)

### 5.1 Performance Requirements
- **NFR-01**: Sistem harus merespons setiap request maksimal **3 detik** dalam kondisi normal.
- **NFR-02**: Proses upload file bukti pembayaran harus selesai dalam waktu maksimal **5 detik**.
- **NFR-03**: Sistem harus mampu menangani minimal **500 user aktif secara bersamaan (concurrent users)** tanpa penurunan performa signifikan.

### 5.2 Safety & Reliability Requirements
- **NFR-04**: Sistem harus menyediakan mekanisme **backup data otomatis secara harian (daily automated backup)**.
- **NFR-05**: Sistem harus mencegah kehilangan data booking apabila terjadi kegagalan sistem (*failed booking recovery / database transaction ACID*).
- **NFR-06**: Sistem harus memastikan data pembayaran tersimpan dengan aman hingga terkonfirmasi.
- **NFR-12**: Sistem harus memiliki tingkat ketersediaan (*availability*) minimal **99% uptime**.

### 5.3 Security Requirements
- **NFR-07**: Sistem harus menggunakan **hashing password (bcrypt / argon2)** untuk menyimpan kata sandi.
- **NFR-08**: Sistem harus menerapkan **Role-Based Access Control (RBAC)** untuk membatasi hak akses antara Pelanggan, Pengelola, dan Admin.
- **NFR-09**: Sistem harus melakukan **logout otomatis (session timeout)** setelah **30 menit** tidak ada aktivitas.
- **NFR-10**: Seluruh komunikasi data harus menggunakan **HTTPS (SSL/TLS encryption)**.

### 5.4 Software Quality Attributes
- **NFR-11 (Usability)**: Antarmuka harus dapat digunakan oleh pengguna tanpa memerlukan pelatihan teknis khusus (*clean, user-friendly*).
- **NFR-13 (Maintainability)**: Struktur kode sistem harus **modular** (berbasis arsitektur MVC) agar mudah dipelihara dan dikembangkan.
- **NFR-14 (Scalability)**: Sistem harus mampu dikembangkan untuk menambah jumlah lapangan dan pengguna tanpa perubahan arsitektur besar.
- **NFR-15 (Portability)**: Sistem harus dapat berjalan di berbagai peramban modern (*Chrome, Firefox, Edge*) dan *responsive multi-device*.

---

## 6. Aturan Bisnis Sistem (Business Rules - SRS Bab 5.5)
- **NFR-16**: Pelanggan hanya dapat membatalkan booking sebelum batas waktu yang ditentukan, yaitu **minimal 2 jam sebelum jadwal main**.
- **NFR-17**: Pengelola hanya dapat mengakses dan mengelola data lapangan **miliknya sendiri** (isolasi data antar tenant pengelola).
- **NFR-18**: Admin memiliki **akses penuh (*super administrator*)** terhadap seluruh data entitas pada sistem.
- **NFR-19**: Booking yang belum dibayar dalam batas waktu **15 menit** otomatis dibatalkan oleh sistem dengan status **`Expired`**, dan slot jadwal dilepas kembali untuk umum.

---

## 7. Batasan Implementasi & Kebutuhan Tambahan (Constraints & Other Requirements)
- **Arsitektur Perangkat Lunak**: Arsitektur Model-View-Controller (MVC) / REST API.
- **Bahasa & Framework**: PHP (Laravel) / Node.js.
- **Format Upload Bukti Pembayaran**: Mendukung file berekstensi **JPG, PNG, dan PDF** dengan ukuran maksimal **5 MB** (SRS Bab 2.5 & Bab 6).
- **Responsivitas**: Desain antarmuka mendukung tampilan *multi-device* (Desktop, Laptop, Tablet, Smartphone).
- **Glosarium Istilah (Appendix A)**:
  - *FR*: Functional Requirement (kebutuhan fungsional).
  - *NFR*: Non-Functional Requirement (kebutuhan non-fungsional).
  - *Booking*: Proses reservasi waktu ketersediaan lapangan olahraga.
  - *Double Booking*: Kondisi kegagalan sistem ketika satu slot jadwal dipesan oleh lebih dari satu pelanggan.
- **Daftar Kebutuhan Tertunda (To Be Determined / TBD - Appendix C)**:
  1. Integrasi notifikasi WhatsApp / Email otomatis eksternal.
  2. Integrasi peta lokasi interaktif (*Google Maps API*).
  3. Sistem rating bintang dan ulasan testimoni lapangan setelah sesi bermain selesai (`Completed`).
