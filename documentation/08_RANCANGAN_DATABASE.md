# PERANCANGAN BASIS DATA SISTEM (DATABASE DESIGN)
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen: `documentation/08_RANCANGAN_DATABASE.md`**

---

## 1. Analisis Entitas Berdasarkan Class Diagram dan SRS
Berdasarkan dokumen *Class Diagram UML*, *Object Diagram*, *State Machine*, dan kebutuhan SRS serta layar mockup Figma, sistem membutuhkan 5 tabel utama yang saling berelasi:
1. **`users`**: Merepresentasikan generalisasi entitas `User` (Pelanggan, Pengelola, Admin) lengkap dengan peran (*role*), kredensial login, dan status akun.
2. **`lapangans`**: Merepresentasikan data fisik venue lapangan badminton, spesifikasi lantai (*karpet vinyl*), jam operasional harian, tarif sewa per jam, serta pemilik mitra pengelola (`id_pengelola`).
3. **`bookings`**: Merepresentasikan reservasi slot jadwal lapangan oleh pelanggan, nomor kode booking unik (#0001), tanggal pemesanan, jam mulai, jam selesai, status pemesanan (termasuk status `Expired`), dan batas waktu pembayaran 15 menit.
4. **`pembayarans`**: Merepresentasikan transaksi keuangan digital via Payment Gateway (Virtual Account, E-Wallet) maupun transfer bank manual (unggah bukti bayar JPG/PNG/PDF maks 5MB) beserta status verifikasi.
5. **`notifikasis`**: Merepresentasikan riwayat notifikasi *in-app* pengguna sesuai tampilan Figma Halaman 6, mencatat status keterbacaan (*read/unread*), dan tautan ke transaksi booking terkait.

---

## 2. Rincian Spesifikasi Tabel Basis Data

### 2.1 Tabel `users`
- **Fungsi**: Menyimpan seluruh data akun pengguna (Pelanggan, Pengelola Lapangan, dan Admin Sistem).
- **Aturan Keamanan**: Password wajib di-hash menggunakan bcrypt/argon2 (NFR-07). RBAC diterapkan via kolom `role` (NFR-08).

| Nama Kolom | Tipe Data | Constraint / Atribut | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifikator unik pengguna (`idUser`). |
| `nama` | VARCHAR(100) | NOT NULL | Nama lengkap pengguna (Figma Hal 2). |
| `email` | VARCHAR(150) | NOT NULL, UNIQUE | Alamat email unik untuk login (FR-1). |
| `password` | VARCHAR(255) | NOT NULL | Password terenkripsi hash bcrypt (NFR-07). |
| `role` | ENUM('pelanggan', 'pengelola', 'admin') | NOT NULL, DEFAULT 'pelanggan' | Peran pengguna dalam sistem (RBAC NFR-08). |
| `no_telepon` | VARCHAR(20) | NULLABLE | Nomor kontak (untuk integrasi WhatsApp/notif). |
| `is_active` | BOOLEAN | NOT NULL, DEFAULT TRUE | Status aktif akun (fitur nonaktifkan Admin Figma Hal 10). |
| `created_at` | TIMESTAMP | NULLABLE | Waktu registrasi pengguna. |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu pembaruan data pengguna. |

---

### 2.2 Tabel `lapangans`
- **Fungsi**: Menyimpan master data unit lapangan olahraga badminton.
- **Aturan Bisnis**: Pengelola hanya dapat mengelola data lapangan miliknya sendiri (`id_pengelola = user.id`) sesuai NFR-17.

| Nama Kolom | Tipe Data | Constraint / Atribut | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifikator unik unit lapangan (`idLapangan`). |
| `id_pengelola`| BIGINT UNSIGNED | NOT NULL, FOREIGN KEY (`users.id`) | Relasi ke user pemilik ber-role `pengelola` (NFR-17). |
| `nama_lapangan`| VARCHAR(100) | NOT NULL | Nama unit lapangan (misal: "Lapangan A", "Lapangan B"). |
| `tipe_lantai` | VARCHAR(50) | NOT NULL, DEFAULT 'Karpet vinyl' | Spesifikasi permukaan lantai (Figma Hal 3). |
| `is_indoor` | BOOLEAN | NOT NULL, DEFAULT TRUE | Indikator jenis lapangan indoor/outdoor (Figma Hal 3). |
| `harga_sewa` | DECIMAL(12, 2) | NOT NULL | Tarif sewa per jam (misal: 60000.00) (FR-7). |
| `jam_buka` | TIME | NOT NULL, DEFAULT '08:00:00' | Jam awal operasional lapangan. |
| `jam_tutup` | TIME | NOT NULL, DEFAULT автоматически '23:00:00' | Jam akhir operasional lapangan. |
| `hari_operasional`| VARCHAR(50)| NOT NULL, DEFAULT 'Setiap hari' | Keterangan hari buka (misal: 'Sen–Jum', 'Setiap hari'). |
| `foto_lapangan`| VARCHAR(255) | NULLABLE | Path gambar visual unit lapangan (Figma Hal 3). |
| `deskripsi` | TEXT | NULLABLE | Informasi fasilitas tambahan lapangan. |
| `is_aktif` | BOOLEAN | NOT NULL, DEFAULT TRUE | Status kesiapan operasional lapangan. |
| `created_at` | TIMESTAMP | NULLABLE | Waktu entri data lapangan. |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu pembaruan spesifikasi/tarif sewa. |

---

### 2.3 Tabel `bookings`
- **Fungsi**: Menyimpan transaksi pemesanan slot waktu lapangan oleh pelanggan.
- **Aturan Bisnis**: Mencegah *double booking* (FR-11), timer pembatalan otomatis 15 menit (NFR-19), dan pembatalan minimal 2 jam sebelum main (NFR-16).

| Nama Kolom | Tipe Data | Constraint / Atribut | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifikator unik pemesanan (`idBooking`). |
| `kode_booking`| VARCHAR(20) | NOT NULL, UNIQUE | Kode referensi pemesanan (misal: '#0001', Figma Hal 12). |
| `id_pelanggan`| BIGINT UNSIGNED | NOT NULL, FOREIGN KEY (`users.id`) | Relasi ke akun pelanggan penyewa. |
| `id_lapangan` | BIGINT UNSIGNED | NOT NULL, FOREIGN KEY (`lapangans.id`) | Relasi ke unit lapangan yang dipesan. |
| `tanggal` | DATE | NOT NULL | Tanggal jadwal pemakaian lapangan (Figma Hal 3). |
| `jam_mulai` | TIME | NOT NULL | Waktu awal sesi sewa (misal: '18:00:00'). |
| `jam_selesai` | TIME | NOT NULL | Waktu akhir sesi sewa (misal: '20:00:00'). |
| `total_durasi`| INT UNSIGNED | NOT NULL, DEFAULT 1 | Durasi pemesanan dalam satuan jam. |
| `total_harga` | DECIMAL(12, 2) | NOT NULL | Akumulasi total tagihan sewa (misal: 120000.00). |
| `status` | ENUM('Pending', 'Expired', 'Confirmed', 'Cancelled', 'Completed') | NOT NULL, DEFAULT 'Pending' | Daur hidup status pemesanan (State Machine & SRS). |
| `batas_bayar` | TIMESTAMP | NOT NULL | Batas waktu pelunasan transaksi (15 Menit - NFR-19). |
| `catatan` | TEXT | NULLABLE | Catatan khusus dari pelanggan. |
| `created_at` | TIMESTAMP | NULLABLE | Waktu tiket pemesanan diterbitkan. |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu perubahan status booking. |

---

### 2.4 Tabel `pembayarans`
- **Fungsi**: Menyimpan pencatatan transaksi keuangan baik melalui Payment Gateway digital maupun transfer bank manual.
- **Aturan Bisnis**: Validasi upload bukti transfer (JPG, PNG, PDF maks 5MB - NFR-02 & Bab 6) dan pembaruan status otomatis (FR-13) / manual (FR-14).

| Nama Kolom | Tipe Data | Constraint / Atribut | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifikator unik pembayaran (`idPembayaran`). |
| `id_booking` | BIGINT UNSIGNED | NOT NULL, UNIQUE, FOREIGN KEY (`bookings.id`) | Relasi one-to-one ke tiket booking. |
| `metode` | ENUM('Virtual Account', 'E-Wallet', 'Transfer Manual') | NOT NULL | Saluran pembayaran yang dipilih (Figma Hal 4). |
| `jumlah` | DECIMAL(12, 2) | NOT NULL | Nominal tagihan pembayaran yang harus dibayar. |
| `status` | ENUM('Pending', 'Menunggu Verifikasi', 'Terverifikasi', 'Ditolak', 'Expired') | NOT NULL, DEFAULT 'Pending' | Status pemrosesan pembayaran. |
| `bukti_bayar` | VARCHAR(255) | NULLABLE | Path berkas bukti transfer manual (JPG/PNG/PDF $\le 5$MB). |
| `gateway_order_id` | VARCHAR(100) | NULLABLE | Order ID unik integrasi Midtrans / Xendit. |
| `snap_token` | VARCHAR(255) | NULLABLE | Token transaksi instan untuk widget popup Payment Gateway. |
| `gateway_response` | JSON | NULLABLE | Log respon mentah JSON dari webhook payment gateway. |
| `waktu_bayar` | TIMESTAMP | NULLABLE | Waktu pelunasan / saat bukti diunggah pelanggan. |
| `diverifikasi_oleh`| BIGINT UNSIGNED | NULLABLE, FOREIGN KEY (`users.id`) | Relasi ke akun pengelola yang memverifikasi. |
| `catatan_verifikasi`| TEXT | NULLABLE | Alasan jika bukti transfer ditolak oleh pengelola. |
| `created_at` | TIMESTAMP | NULLABLE | Waktu pencatatan tagihan dibuat. |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu verifikasi / pembaruan callback. |

---

### 2.5 Tabel `notifikasis`
- **Fungsi**: Menyimpan rekam jejak notifikasi *in-app* untuk pengguna (Figma Halaman 6).
- **Aturan Bisnis**: Mengirimkan notifikasi saat status booking berubah (FR-17).

| Nama Kolom | Tipe Data | Constraint / Atribut | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifikator unik notifikasi (`idNotifikasi`). |
| `id_user` | BIGINT UNSIGNED | NOT NULL, FOREIGN KEY (`users.id`) | Penerima notifikasi (Pelanggan / Pengelola). |
| `id_booking` | BIGINT UNSIGNED | NULLABLE, FOREIGN KEY (`bookings.id`) | Tiket pemesanan yang bersangkutan. |
| `judul` | VARCHAR(150) | NOT NULL | Judul notifikasi (misal: "Menunggu pembayaran", Figma Hal 6). |
| `pesan` | TEXT | NOT NULL | Detail deskripsi notifikasi. |
| `tipe_status`| VARCHAR(50) | NOT NULL | Tipe penanda: `Pending`, `Confirmed`, `Completed`, `Cancelled`. |
| `is_read` | BOOLEAN | NOT NULL, DEFAULT FALSE | Status dibaca (tombol "Tandai dibaca" Figma Hal 6). |
| `created_at` | TIMESTAMP | NULLABLE | Waktu notifikasi terbit. |
| `updated_at` | TIMESTAMP | NULLABLE | Waktu dibaca. |

---

## 3. Relasi Antar Tabel dan Integritas Referensial
1. **`users (1)` mengelola `(0..*) lapangans`**:
   - `lapangans.id_pengelola` mereferensikan `users.id` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`).
   - Memastikan pengelola tidak dapat dihapus jika masih memiliki unit lapangan aktif.
2. **`users (1)` melakukan `(0..*) bookings`**:
   - `bookings.id_pelanggan` mereferensikan `users.id` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`).
   - Menjaga integritas riwayat transaksi pelanggan.
3. **`lapangans (1)` dipesan pada `(0..*) bookings`**:
   - `bookings.id_lapangan` mereferensikan `lapangans.id` (`ON DELETE RESTRICT`, `ON UPDATE CASCADE`).
4. **`bookings (1)` dibayar melalui `(0..1) pembayarans`**:
   - `pembayarans.id_booking` mereferensikan `bookings.id` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`).
   - Setiap pemesanan memiliki tepat satu rekam pembayaran.
5. **`users (1)` menerima `(0..*) notifikasis`**:
   - `notifikasis.id_user` mereferensikan `users.id` (`ON DELETE CASCADE`, `ON UPDATE CASCADE`).
6. **`bookings (0..1)` memicu `(0..*) notifikasis`**:
   - `notifikasis.id_booking` mereferensikan `bookings.id` (`ON DELETE SET NULL`, `ON UPDATE CASCADE`).

---

## 4. Mekanisme Proteksi Anti-Double Booking (FR-11 & NFR-05)
Untuk menjamin tidak terjadi tabrakan pemesanan pada slot waktu yang sama oleh lebih dari satu pelanggan, diterapkan strategi pengamanan ganda (*Two-Tier Concurrency Protection*):

### Tingkat 1: Database Composite Index & Filtering Aktif
Pencegahan tabrakan didasarkan pada index gabungan pada tabel `bookings`:
```sql
CREATE INDEX idx_lapangan_tanggal_jam ON bookings (id_lapangan, tanggal, jam_mulai, jam_selesai, status);
```
Sebuah slot jadwal dinyatakan **TERISI** jika terdapat record dengan tanggal dan rentang jam bersinggungan yang memiliki status aktif:
`status IN ('Pending', 'Confirmed')`.
Slot berstatus `Expired` atau `Cancelled` otomatis dilepaskan kembali dan dianggap kosong untuk umum.

### Tingkat 2: Pessimistic Row-Level Locking & Atomic Transaction
Pada layer backend Laravel, proses pembuatan reservasi dibungkus dalam transaksi atomik dengan *pessimistic lock*:
```php
DB::transaction(function () use ($request, $user) {
    // Kunci baris slot pada tanggal & lapangan bersangkutan
    $isSlotBooked = Booking::where('id_lapangan', $request->id_lapangan)
        ->where('tanggal', $request->tanggal)
        ->where(function ($query) use ($request) {
            $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                  ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai]);
        })
        ->whereIn('status', ['Pending', 'Confirmed'])
        ->lockForUpdate() // PESSIMISTIC LOCK (mencegah pembacaan thread lain secara bersamaan)
        ->exists();

    if ($isSlotBooked) {
        throw new \Exception("Slot jadwal telah terisi oleh pelanggan lain.");
    }

    // Insert record booking baru status 'Pending'
    return Booking::create([ ... ]);
});
```

---

## 5. Daur Hidup Transaksi & Perancangan Status (State Machine)
Sesuai rancangan *State Machine Diagram* dan *SRS NFR-19*, status pada tabel `bookings` dikelola secara ketat:
1. **`Pending`**: Status bawaan saat pelanggan memilih slot dan menekan tombol *Booking Sekarang*. Timer 15 menit mulai dihitung mundurkan (`batas_bayar = NOW() + INTERVAL 15 MINUTE`). Slot berstatus *Abu: terisi* di mata pelanggan lain.
2. **`Expired`**: Otomatis dialihkan oleh scheduler sistem jika `NOW() > batas_bayar` dan pembayaran belum diverifikasi/lunas. Slot waktu kembali menjadi *Putih: tersedia*.
3. **`Confirmed`**: Dialihkan seketika webhook payment gateway sukses diterima (FR-13) atau bukti transfer manual disetujui mitra pengelola (FR-14).
4. **`Cancelled`**: Dialihkan jika dibatalkan oleh pelanggan ($\ge 2$ jam sebelum main - NFR-16) atau bukti transfer ditolak pengelola.
5. **`Completed`**: Dialihkan otomatis saat sesi bermain di venue telah lewat dari waktu `tanggal` + `jam_selesai`.

---

## 6. Asumsi Perancangan Basis Data yang Dicatat
1. **Aturan Multi-Slot Bersambung**: Sistem berasumsi bahwa dalam 1 transaksi reservasi, slot jam yang dipilih pelanggan adalah jam berurutan (misal: 18.00–19.00 dan 19.00–20.00 disimpan sebagai `jam_mulai = 18:00:00` dan `jam_selesai = 20:00:00`). Pemesanan slot jam terpisah mengharuskan pelanggan melakukan transaksi baru.
2. **Penanganan Refund**: Pembatalan booking oleh pelanggan (`Cancelled`) melepaskan ketersediaan slot. Penanganan pengembalian dana dicatat statusnya pada tabel `pembayarans` untuk diproses manual atau via portal payment gateway mitra.
3. **Format Unggah Bukti**: Direktori penyimpanan bukti transfer dialokasikan pada disk lokal publik Laravel: `storage/app/public/bukti_pembayaran/` yang di-link ke `public/storage/bukti_pembayaran/`.
