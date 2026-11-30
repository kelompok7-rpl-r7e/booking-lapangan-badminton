# ENTITY RELATIONSHIP DIAGRAM (ERD) DAN KAMUS DATA
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen: `documentation/09_ERD.md`**

---

## 1. Visualisasi Entity Relationship Diagram (Mermaid)

Diagram di bawah ini menggambarkan seluruh entitas basis data, atribut kunci (Primary Key, Foreign Key), tipe data, dan derajat kardinalitas relasi antar entitas yang diturunkan dari *Class Diagram* dan kebutuhan SRS:

```mermaid
erDiagram
    USERS ||--o{ LAPANGANS : "mengelola (NFR-17)"
    USERS ||--o{ BOOKINGS : "melakukan reservasi"
    USERS ||--o{ NOTIFIKASIS : "menerima notifikasi"
    USERS ||--o{ PEMBAYARANS : "memverifikasi manual"
    
    LAPANGANS ||--o{ BOOKINGS : "dipesan pada slot"
    
    BOOKINGS ||--o| PEMBAYARANS : "dibayar melalui"
    BOOKINGS ||--o{ NOTIFIKASIS : "memicu pembaruan status"

    USERS {
        bigint id PK "Auto Increment"
        string nama "Nama Lengkap"
        string email UK "Email Login Unik"
        string password "Hash Bcrypt/Argon2"
        enum role "pelanggan, pengelola, admin"
        string no_telepon "Kontak Opsional"
        boolean is_active "Status Akun Aktif"
        timestamp created_at "Waktu Buat"
        timestamp updated_at "Waktu Ubah"
    }

    LAPANGANS {
        bigint id PK "Auto Increment"
        bigint id_pengelola FK "Relasi ke Users.id"
        string nama_lapangan "Nama Lapangan"
        string tipe_lantai "Karpet vinyl"
        boolean is_indoor "True jika Indoor"
        decimal harga_sewa "Tarif per Jam"
        time jam_buka "Jam Awal Operasional"
        time jam_tutup "Jam Akhir Operasional"
        string hari_operasional "Setiap hari"
        string foto_lapangan "Path Gambar Unit"
        text deskripsi "Fasilitas Tambahan"
        boolean is_aktif "Status Lapangan"
        timestamp created_at "Waktu Buat"
        timestamp updated_at "Waktu Ubah"
    }

    BOOKINGS {
        bigint id PK "Auto Increment"
        string kode_booking UK "Kode Referensi #0001"
        bigint id_pelanggan FK "Relasi ke Users.id"
        bigint id_lapangan FK "Relasi ke Lapangans.id"
        date tanggal "Tanggal Sewa"
        time jam_mulai "Jam Sesi Mulai"
        time jam_selesai "Jam Sesi Selesai"
        int total_durasi "Durasi Jam Sewa"
        decimal total_harga "Akumulasi Biaya"
        enum status "Pending, Expired, Confirmed, Cancelled, Completed"
        timestamp batas_bayar "Timer 15 Menit"
        text catatan "Catatan Pelanggan"
        timestamp created_at "Waktu Terbit"
        timestamp updated_at "Waktu Ubah"
    }

    PEMBAYARANS {
        bigint id PK "Auto Increment"
        bigint id_booking FK, UK "Relasi One-to-One ke Bookings.id"
        enum metode "Virtual Account, E-Wallet, Transfer Manual"
        decimal jumlah "Nominal Tagihan"
        enum status "Pending, Menunggu Verifikasi, Terverifikasi, Ditolak, Expired"
        string bukti_bayar "Path File JPG/PNG/PDF <= 5MB"
        string gateway_order_id "ID Transaksi Midtrans"
        string snap_token "Token Pembayaran Popup"
        json gateway_response "Payload JSON Webhook"
        timestamp waktu_bayar "Waktu Bayar / Upload"
        bigint diverifikasi_oleh FK "Relasi ke Users.id (Pengelola)"
        text catatan_verifikasi "Alasan jika Ditolak"
        timestamp created_at "Waktu Buat"
        timestamp updated_at "Waktu Ubah"
    }

    NOTIFIKASIS {
        bigint id PK "Auto Increment"
        bigint id_user FK "Relasi ke Users.id Penerima"
        bigint id_booking FK "Relasi ke Bookings.id"
        string judul "Judul Notifikasi"
        text pesan "Konten Notifikasi"
        string tipe_status "Pending, Confirmed, Selesai, Batal"
        boolean is_read "Status Keterbacaan"
        timestamp created_at "Waktu Kirim"
        timestamp updated_at "Waktu Dibaca"
    }
```

---

## 2. Kamus Data Sistem (Data Dictionary)

### 2.1 Entitas: `USERS`
- **Deskripsi**: Menyimpan data identitas akun seluruh pemangku kepentingan aplikasi dengan mekanisme RBAC.
- **Kunci Primer (PK)**: `id`
- **Kunci Unik (UK)**: `email`

| Nama Atribut | Tipe Data Fisik | Nullable | Nilai Default | Keterangan & Validasi |
| :--- | :--- | :---: | :--- | :--- |
| `id` | BIGINT(20) UNSIGNED | Tidak | Auto Increment | ID unik pengguna sistem. |
| `nama` | VARCHAR(100) | Tidak | - | Nama lengkap pengguna (maks 100 karakter). |
| `email` | VARCHAR(150) | Tidak | - | Alamat email unik berformat RFC 5322. |
| `password` | VARCHAR(255) | Tidak | - | Hash bcrypt minimal 60 karakter (NFR-07). |
| `role` | ENUM('pelanggan','pengelola','admin') | Tidak | 'pelanggan' | Hak akses pengguna (RBAC NFR-08). |
| `no_telepon` | VARCHAR(20) | Ya | NULL | Nomor kontak telepon / WhatsApp. |
| `is_active` | TINYINT(1) / BOOLEAN | Tidak | 1 (True) | Status akun (1=Aktif, 0=Nonaktif). |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu akun terdaftar di sistem. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu profil terakhir kali diperbarui. |

---

### 2.2 Entitas: `LAPANGANS`
- **Deskripsi**: Menyimpan katalog unit lapangan badminton, tarif operasional, dan relasi kepemilikan pengelola venue.
- **Kunci Primer (PK)**: `id`
- **Kunci Asing (FK)**: `id_pengelola` $\rightarrow$ `users(id)`

| Nama Atribut | Tipe Data Fisik | Nullable | Nilai Default | Keterangan & Validasi |
| :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT(20) UNSIGNED | Tidak | Auto Increment | ID unik lapangan. |
| `id_pengelola` | BIGINT(20) UNSIGNED | Tidak | - | ID user pengelola lapangan (NFR-17). |
| `nama_lapangan`| VARCHAR(100) | Tidak | - | Nama unit (misal: "Lapangan A"). |
| `tipe_lantai` | VARCHAR(50) | Tidak | 'Karpet vinyl' | Spesifikasi lantai (Figma Hal 3). |
| `is_indoor` | TINYINT(1) / BOOLEAN | Tidak | 1 (True) | 1=Indoor, 0=Outdoor. |
| `harga_sewa` | DECIMAL(12,2) | Tidak | - | Tarif sewa per jam dalam Rupiah. |
| `jam_buka` | TIME | Tidak | '08:00:00' | Waktu mulai operasional sewa. |
| `jam_tutup` | TIME | Tidak | '23:00:00' | Waktu berakhir operasional sewa. |
| `hari_operasional`| VARCHAR(50) | Tidak | 'Setiap hari' | Keterangan hari operasional aktif. |
| `foto_lapangan`| VARCHAR(255) | Ya | NULL | Lokasi file gambar kartu lapangan. |
| `deskripsi` | TEXT | Ya | NULL | Keterangan fasilitas tambahan venue. |
| `is_aktif` | TINYINT(1) / BOOLEAN | Tidak | 1 (True) | Status aktif operasional lapangan. |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu entri data lapangan. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu perubahan data lapangan. |

---

### 2.3 Entitas: `BOOKINGS`
- **Deskripsi**: Menyimpan transaksi reservasi slot waktu lapangan oleh pelanggan beserta kontrol daur hidup status.
- **Kunci Primer (PK)**: `id`
- **Kunci Unik (UK)**: `kode_booking`
- **Kunci Asing (FK)**: 
  - `id_pelanggan` $\rightarrow$ `users(id)`
  - `id_lapangan` $\rightarrow$ `lapangans(id)`

| Nama Atribut | Tipe Data Fisik | Nullable | Nilai Default | Keterangan & Validasi |
| :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT(20) UNSIGNED | Tidak | Auto Increment | ID unik reservasi pemesanan. |
| `kode_booking` | VARCHAR(20) | Tidak | - | Kode unik transaksi (misal: '#0001'). |
| `id_pelanggan` | BIGINT(20) UNSIGNED | Tidak | - | Referensi pengguna pemesan. |
| `id_lapangan` | BIGINT(20) UNSIGNED | Tidak | - | Referensi unit lapangan yang disewa. |
| `tanggal` | DATE | Tidak | - | Tanggal sewa lapangan (YYYY-MM-DD). |
| `jam_mulai` | TIME | Tidak | - | Jam awal sewa (misal: '18:00:00'). |
| `jam_selesai` | TIME | Tidak | - | Jam akhir sewa (misal: '20:00:00'). |
| `total_durasi` | INT(10) UNSIGNED | Tidak | 1 | Durasi pemakaian (jam). |
| `total_harga` | DECIMAL(12,2) | Tidak | - | Total biaya sewa (durasi $\times$ harga_sewa). |
| `status` | ENUM('Pending','Expired','Confirmed','Cancelled','Completed') | Tidak | 'Pending' | Status pemesanan (State Machine). |
| `batas_bayar` | TIMESTAMP | Tidak | - | Batas waktu pelunasan (15 Menit). |
| `catatan` | TEXT | Ya | NULL | Permintaan khusus dari pelanggan. |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu reservasi dibuat. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu perubahan status reservasi. |

---

### 2.4 Entitas: `PEMBAYARANS`
- **Deskripsi**: Menyimpan log transaksi pembayaran gateway digital dan berkas transfer bank manual.
- **Kunci Primer (PK)**: `id`
- **Kunci Unik (UK)**: `id_booking`
- **Kunci Asing (FK)**:
  - `id_booking` $\rightarrow$ `bookings(id)`
  - `diverifikasi_oleh` $\rightarrow$ `users(id)`

| Nama Atribut | Tipe Data Fisik | Nullable | Nilai Default | Keterangan & Validasi |
| :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT(20) UNSIGNED | Tidak | Auto Increment | ID unik pembayaran. |
| `id_booking` | BIGINT(20) UNSIGNED | Tidak | - | Relasi one-to-one ke tiket booking. |
| `metode` | ENUM('Virtual Account','E-Wallet','Transfer Manual') | Tidak | - | Metode bayar yang dipilih (Figma Hal 4). |
| `jumlah` | DECIMAL(12,2) | Tidak | - | Total tagihan yang harus dibayar. |
| `status` | ENUM('Pending','Menunggu Verifikasi','Terverifikasi','Ditolak','Expired') | Tidak | 'Pending' | Status verifikasi pembayaran. |
| `bukti_bayar` | VARCHAR(255) | Ya | NULL | Lokasi file bukti transfer (maks 5MB). |
| `gateway_order_id`| VARCHAR(100) | Ya | NULL | ID unik transaksi Payment Gateway. |
| `snap_token` | VARCHAR(255) | Ya | NULL | Token transaksi instan Midtrans. |
| `gateway_response`| JSON | Ya | NULL | Payload respon JSON webhook gateway. |
| `waktu_bayar` | TIMESTAMP | Ya | NULL | Waktu transfer/upload dilakukan. |
| `diverifikasi_oleh`| BIGINT(20) UNSIGNED | Ya | NULL | ID pengelola yang memverifikasi. |
| `catatan_verifikasi`| TEXT | Ya | NULL | Keterangan jika verifikasi ditolak. |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu pencatatan tagihan. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu verifikasi / pembaruan. |

---

### 2.5 Entitas: `NOTIFIKASIS`
- **Deskripsi**: Menyimpan riwayat pemberitahuan aktivitas akun dan perubahan status pemesanan pengguna.
- **Kunci Primer (PK)**: `id`
- **Kunci Asing (FK)**:
  - `id_user` $\rightarrow$ `users(id)`
  - `id_booking` $\rightarrow$ `bookings(id)`

| Nama Atribut | Tipe Data Fisik | Nullable | Nilai Default | Keterangan & Validasi |
| :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT(20) UNSIGNED | Tidak | Auto Increment | ID unik notifikasi. |
| `id_user` | BIGINT(20) UNSIGNED | Tidak | - | ID user penerima notifikasi. |
| `id_booking` | BIGINT(20) UNSIGNED | Ya | NULL | Tiket booking terkait (opsional). |
| `judul` | VARCHAR(150) | Tidak | - | Judul ringkas notifikasi (Figma Hal 6). |
| `pesan` | TEXT | Tidak | - | Uraian lengkap pesan notifikasi. |
| `tipe_status` | VARCHAR(50) | Tidak | - | Kategori: Pending, Confirmed, Selesai, Batal. |
| `is_read` | TINYINT(1) / BOOLEAN | Tidak | 0 (False) | 0=Belum dibaca, 1=Sudah dibaca. |
| `created_at` | TIMESTAMP | Ya | NULL | Waktu notifikasi terbit. |
| `updated_at` | TIMESTAMP | Ya | NULL | Waktu dibaca ("Tandai dibaca"). |

---

## 3. Matriks Integritas Relasional dan Indeks Performa

Untuk memenuhi **NFR-01 (Waktu respons $\le 3$ detik)** dan **FR-11 (Pencegahan Double Booking)**, indeks database berikut wajib dibangun:

| Nama Indeks | Tabel | Kolom yang Diindeks | Tipe Indeks | Tujuan Kinerja |
| :--- | :--- | :--- | :--- | :--- |
| `users_email_unique` | `users` | `email` | UNIQUE | Kecepatan verifikasi otentikasi login. |
| `bookings_kode_booking_unique` | `bookings` | `kode_booking` | UNIQUE | Pencarian cepat kode tiket (#0001). |
| `idx_anti_double_booking` | `bookings` | `id_lapangan`, `tanggal`, `jam_mulai`, `jam_selesai`, `status` | COMPOSITE | Optimasi pencarian tabrakan slot waktu real-time. |
| `idx_bookings_batas_bayar` | `bookings` | `status`, `batas_bayar` | COMPOSITE | Optimasi scheduler pembatalan otomatis 15 menit. |
| `idx_notifikasi_user_read` | `notifikasis` | `id_user`, `is_read` | COMPOSITE | Optimasi render pusat notifikasi & counter unread. |
| `pembayarans_booking_unique` | `pembayarans` | `id_booking` | UNIQUE | Menjamin 1 booking hanya memiliki 1 record pembayaran. |
