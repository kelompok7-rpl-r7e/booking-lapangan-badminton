# ANALISIS KOMPARASI FIGMA VS SRS DAN GAP ANALYSIS
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**

---

## 1. Matriks Penelusuran (Traceability Matrix): Figma vs SRS vs UML

| Hal. Figma | Nama Halaman di Figma | Aktor | Kebutuhan SRS Terkait | Diagram UML Terkait | Status Kesesuaian |
| :---: | :--- | :--- | :--- | :--- | :---: |
| **1** | Halaman Masuk (Login) | Semua Aktor | FR-1, FR-2, NFR-07, NFR-08 | Use Case `Login`, Class `User.login()` | **Sesuai Penuh** |
| **2** | Halaman Daftar (Registrasi) | Pelanggan | FR-3 | Use Case `Registrasi`, Class `User.register()` | **Sesuai Penuh** |
| **3** | Pilih Jadwal Main & Ringkasan Booking | Pelanggan | FR-9, FR-10, FR-11 | Use Case `Lihat jadwal`, `Booking`, Activity Booking | **Sesuai Penuh** |
| **4** | Pembayaran (VA, E-Wallet, Transfer Manual, Upload) | Pelanggan | FR-8, FR-12, FR-14, NFR-02, NFR-19 | Use Case `Melakukan pembayaran`, Activity & Sequence Booking | **Sesuai Penuh** |
| **5** | Riwayat Booking (Semua, Aktif, Selesai) | Pelanggan | FR-15, NFR-16 | Use Case `Lihat riwayat transaksi`, State Machine | **Parsial** *(Tombol Aksi Reschedule/Batal belum ada di tabel)* |
| **6** | Notifikasi Status Booking | Pelanggan | FR-17 | Use Case `Notifikasi status booking`, State Machine | **Parsial** *(Class Diagram belum memiliki model entitas Notifikasi)* |
| **7** | Kelola Lapangan (Daftar, Tambah, Edit, Hapus) | Pengelola | FR-4, FR-5, FR-6, FR-7, NFR-17 | Use Case `Kelola data lapangan`, Class `Pengelola` | **Parsial** *(Mockup Form/Modal Tambah-Edit belum ada)* |
| **8** | Verifikasi Pembayaran (Kartu Bukti, Setujui, Tolak) | Pengelola | FR-14 | Use Case `Verifikasi pembayaran manual`, Activity Bayar Manual | **Sesuai Penuh** |
| **9** | Laporan Booking (Ringkasan, Harian, Bulanan, Grafik) | Pengelola | FR-16 | Use Case `Laporan booking harian/bulanan`, Class `Pengelola` | **Sesuai Penuh** |
| **10** | Kelola Pengguna (Daftar, Cari, Edit, Nonaktifkan) | Admin | NFR-08, NFR-18 | Use Case `Kelola data pengguna`, Class `Admin.kelolaPengguna()`| **Parsial** *(Mockup Form/Modal Tambah-Edit belum ada)* |
| **11** | Semua Lapangan (Daftar, Cari, Edit, Hapus) | Admin | NFR-18 | Use Case `Kelola data lapangan`, Class `Admin.kelolaLapangan()` | **Sesuai Penuh** |
| **12** | Semua Transaksi (Monitoring Global & Filter Status) | Admin | NFR-18 | Class `Admin.kelolaTransaksi()` | **Sesuai Penuh** |

---

## 2. Identifikasi Ketidaksesuaian Antar Dokumen (Discrepancies & Gaps)

Berikut adalah daftar perbedaan, selisih informasi, dan inkonsistensi yang ditemukan saat mencocokkan dokumen SRS, Draw.io Diagram, dan Desain Figma:

### 2.1 Celah Aksi Pembatalan dan Reschedule pada Tampilan Riwayat Booking (Figma Hal 5 vs SRS NFR-16 & State Machine)
- **Kondisi Dokumen**:
  - SRS (Bab 2.2 & NFR-16), Use Case Diagram, State Machine Diagram, dan Class Diagram (`batalkanBooking()`, `rescheduleBooking()`) secara tegas menetapkan adanya fitur pembatalan dan reschedule pemesanan (dengan aturan minimal 2 jam sebelum jadwal main).
  - Pada Figma Halaman 5 (*Riwayat Booking*), tabel hanya menampilkan kolom: `Lapangan`, `Jadwal`, `Total`, dan label `Status` (`Pending`, `Confirmed`, `Completed`, `Cancelled`). Tidak terdapat tombol aksi interaktif langsung pada baris data.
- **Rekomendasi Solusi Teknis**:
  - Tanpa mengubah tata letak estetika Figma yang bersih, pada tahap implementasi baris riwayat yang berstatus `Confirmed` atau `Pending` diberikan menu aksi atau tombol aksi detail/dropdown yang memunculkan opsi "Batalkan Booking" dan "Reschedule Jadwal" yang hanya aktif jika waktu pemesanan memenuhi syarat $\ge 2$ jam sebelum jadwal main.

### 2.2 Ketiadaan Mockup Formulir Tambah/Edit Lapangan & Pengguna di Figma
- **Kondisi Dokumen**:
  - Pada Figma Halaman 7 (*Kelola Lapangan* oleh Pengelola) terdapat tombol utama `Tambah Lapangan` serta tombol aksi baris `Edit` dan `Hapus`.
  - Pada Figma Halaman 10 (*Kelola Pengguna* oleh Admin) terdapat tombol utama `Tambah Pengguna` serta tombol aksi `Edit` dan `Nonaktifkan`.
  - Dokumen Figma belum menyediakan lembar mockup untuk *form/modal popup* saat tombol-tombol tersebut diklik.
- **Rekomendasi Solusi Teknis**:
  - Mengimplementasikan formulir modal (*dialog popup*) yang mengadopsi bahasa desain Figma yang sama (warna primer `#4F46E5`, sudut membulat/rounded, form field minimalis) dengan atribut data yang sesuai persis dengan Class Diagram (`Lapangan`: nama, harga sewa, jam operasional; `User`: nama, email, password, role).

### 2.3 Perbedaan Rentang Jam Operasional Lapangan
- **Kondisi Dokumen**:
  - Pada Figma Halaman 3 (*Pilih jadwal main*), slot jam yang tercantum adalah `16.00` hingga `23.00`.
  - Pada Object Diagram (`references/draw io/ObjectDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf`), slot operasional tercantum `08:00-22:00`.
  - Pada Figma Halaman 7 (*Kelola Lapangan*), jam operasional tercantum `Setiap hari · 08.00–23.00` dan `Sen-Jum · 16.00–23.00`.
- **Rekomendasi Solusi Teknis**:
  - Desain Figma Halaman 3 merupakan representasi dinamis. Slot tombol jam tidak boleh di-hardcode, melainkan dirender secara otomatis berdasarkan konfigurasi `jadwalTersedia` (jam buka dan tutup) yang diatur oleh masing-masing Pengelola di database.

### 2.4 Cakupan Status Transaksi: SRS FR-17 vs State Machine vs Admin Figma
- **Kondisi Dokumen**:
  - Di SRS butir FR-17 tertulis: *"Sistem dapat mengirim notifikasi setiap terjadi perubahan status booking (Pending, Confirmed, Cancelled, Completed)"*. (Tidak menyebutkan kata `Expired`).
  - Namun di SRS butir NFR-19, State Machine Diagram, dan Figma Halaman 12 (*Semua Transaksi - Admin*), status **`Expired`** secara eksplisit ada dan digunakan sebagai filter tab.
- **Rekomendasi Solusi Teknis**:
  - Status pemesanan resmi sistem badminton memiliki 5 status valid:
    1. `Pending`: Menunggu proses pembayaran / verifikasi manual (timer 15 menit aktif).
    2. `Expired`: Waktu bayar 15 menit terlampaui tanpa pelunasan (otomatis).
    3. `Confirmed`: Pembayaran gateway sukses atau verifikasi transfer disetujui pengelola.
    4. `Cancelled`: Dibatalkan oleh pelanggan (min 2 jam) atau bukti transfer ditolak pengelola.
    5. `Completed`: Sesi bermain badminton telah selesai dilaksanakan.

### 2.5 Perbedaan Alur Penolakan Pembayaran pada Sequence Diagram vs Activity & Figma
- **Kondisi Dokumen**:
  - Pada Figma Halaman 8 (*Verifikasi Pembayaran*), Pengelola memiliki dua opsi tombol: `Setujui` dan `Tolak`.
  - Pada Activity Diagram Bayar Manual: jika `Sesuai? = Tidak`, sistem mengubah status menjadi `Cancelled` dan mengirim notifikasi pembatalan.
  - Namun pada Sequence Diagram Bayar Manual (`references/draw io/ActivityDiagram_BookingLapangan_P4_Kelompok7-Halaman-2.drawio.drawio.pdf`), hanya dimodelkan alur sukses (*happy path*): `14: verifikasi -> 15: verifikasi() -> 16: set Confirmed`. Skenario penolakan (*alternative path*) belum digambarkan di sequence.
- **Rekomendasi Solusi Teknis**:
  - Pada backend controller, logika `verifikasi(status)` harus menerima parameter boolean/enum: jika disetujui mengeset status `Confirmed`, jika ditolak mengeset status `Cancelled` dan melepaskan slot jadwal.

### 2.6 Notifikasi Sistem: In-App UI vs Eksternal (WhatsApp / Email)
- **Kondisi Dokumen**:
  - Di SRS Bab 3.4 & Deployment Diagram disebutkan integrasi eksternal Layanan Notifikasi Email dan WhatsApp (opsional). Pada SRS Appendix C (TBD List) dicantumkan *"Integrasi notifikasi WhatsApp / email otomatis"*.
  - Di Figma Halaman 6, notifikasi dirancang berupa halaman interaktif internal (*In-App Notification Center*) lengkap dengan filter dan tombol "Tandai dibaca".
- **Rekomendasi Solusi Teknis**:
  - Prioritas utama implementasi modul notifikasi dibangun pada internal sistem (*In-App Notification* via database notification) sebagaimana mockup Figma Halaman 6. Integrasi Mailer (SMTP email) dan WhatsApp Webhook API disiapkan sebagai *listener/event observer* sesuai rancangan Deployment Diagram.

### 2.7 Atribut Spesifikasi Lapangan (Figma Hal 3 & 7 vs Class Diagram)
- **Kondisi Dokumen**:
  - Di Figma Halaman 3 tercantum keterangan subtitle *"Karpet vinyl · Indoor"* serta gambar visual kartu lapangan.
  - Namun pada Class Diagram `Lapangan`, atribut yang tercatat baru: `idLapangan`, `namaLapangan`, `hargaSewa`, `jadwalTersedia`, dan `idPengelola`. Belum ada atribut tipe permukaan lantai, jenis indoor/outdoor, dan path gambar.
- **Rekomendasi Solusi Teknis**:
  - Pada perancangan skema database dan model kelas `Lapangan`, atribut diperkaya dengan `tipe_lantai` (varchar), `is_indoor` (boolean), dan `foto_lapangan` (varchar) untuk mendukung data visual Figma.

### 2.8 Kebutuhan Model Entitas Basis Data untuk Notifikasi (Figma Hal 6 vs Class Diagram)
- **Kondisi Dokumen**:
  - Figma Halaman 6 menampilkan halaman notifikasi interaktif yang menyimpan riwayat notifikasi (`Menunggu pembayaran`, `Booking dikonfirmasi`, `Booking selesai`, `Booking dibatalkan`), timestamp, serta aksi "Tandai dibaca".
  - Di Class Diagram, notifikasi hanya direpresentasikan sebagai method `kirimNotifikasi()` pada kelas `Booking`, belum memiliki kelas entitas persistensi mandiri.
- **Rekomendasi Solusi Teknis**:
  - Pada perancangan basis data relasional (Tahap 5 Roadmap RPL), wajib dibuatkan tabel entitas `notifikasis` (`id_notifikasi`, `id_user`, `id_booking`, `judul`, `pesan`, `tipe_status`, `is_read`, `created_at`).

### 2.9 Representasi Multi-Slot Jam Pemesanan
- **Kondisi Dokumen**:
  - Di Figma Halaman 3, pelanggan memilih slot `18.00` dan `19.00` sehingga terbentuk pemesanan rentang waktu `18.00–20.00` seharga Rp120.000.
  - Di Figma Halaman 5 dan 12, reservasi tersebut dicatat sebagai 1 transaksi tunggal.
  - Di Class Diagram `Booking` memiliki atribut `jamMulai: Time` dan `jamSelesai: Time`.
- **Rekomendasi Solusi Teknis**:
  - Pemesanan multi-slot jam berturutan disimpan dalam 1 baris record `Booking` tunggal dengan `jamMulai` diisi jam awal slot (18:00) dan `jamSelesai` diisi jam akhir slot (20:00). Validasi aplikasi harus mewajibkan slot yang dipilih bersambung (*consecutive hours*).

### 2.10 Representasi Password pada Object Diagram vs Standar Enkripsi SRS
- **Kondisi Dokumen**:
  - Pada Object Diagram, atribut password dituliskan secara eksplisit dalam tanda kurung, misalnya `password = "(Kojay24)"` dan `password = "(Rafi24)"`.
  - Pada SRS NFR-07 dan Class Diagram dinyatakan bahwa password wajib disimpan menggunakan algoritma hashing (*bcrypt / argon2*).
- **Rekomendasi Solusi Teknis**:
  - Representasi pada Object Diagram semata-mata merupakan contoh ilustratif data runtime pengujian (*sample dummy data*). Pada implementasi database fisik, seluruh password wajib di-hash menggunakan bcrypt.

### 2.11 Catatan Redaksional Dokumen SRS
- Terdapat duplikasi penomoran subbab: `3.3 Software Interfaces` dan `3.4 Software Interfaces`.
- Terdapat pengulangan butir fungsional pembayaran payment gateway pada `FR-8` dan `FR-12`.
- Terdapat kesalahan ketik minor (*typo*): subbab 4.3 "Functional Rquirements", subbab 4.5 FR-17 "notofikasi", NFR-12 "minimmal", dan NFR-13 "Maintaninability".
- *Kesimpulan*: Seluruh inkonsistensi redaksional tersebut telah dipetakan dan tidak menghalangi perancangan teknis arsitektur.
