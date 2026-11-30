# Analisis dan Pemetaan Sistem
## Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web

**Acuan utama:** `references/srs/SOFTWARE REQUIREMENTS SPECIFICATION_KEL 7_fix.pdf`  
**Framework yang sudah ada:** Laravel 12 (`laravel/framework` ^12.0), PHP ^8.2, lokasi `C:\ApkLapangan\application`  
**Status dokumen:** Hasil pemeriksaan. Belum ada keputusan desain untuk butir yang tidak selaras. Implementasi database belum dilanjutkan.

Dokumen referensi asli tidak diubah. Perintah yang mengubah basis data tidak dijalankan. Isi skema fisik MySQL tidak dibaca pada tahap ini. Pemetaan tabel memakai Class Diagram, rancangan di `documentation/08_RANCANGAN_DATABASE.md` dan `documentation/09_ERD.md`, berkas migration, serta model Eloquent.

---

## 1. Daftar Dokumen yang Berhasil Diperiksa

### 1.1 Folder `references/`

| Berkas | Isi yang terbaca |
|---|---|
| `references/srs/SOFTWARE REQUIREMENTS SPECIFICATION_KEL 7_fix.pdf` | SRS 13 halaman. Bab 1–6, Appendix A–C. FR-1 s.d. FR-17, NFR-01 s.d. NFR-19. |
| `references/figma/figma_rpl.pdf` | 12 halaman UI. |
| `references/draw io/UseCase_BookingLapangan_P3_Kelompok7.drawio.pdf` | Use case: Pelanggan, Pengelola, Admin, Payment Gateway. |
| `references/draw io/ActivityDiagram_BookingLapangan_P4_Kelompok7-Halaman-2.drawio.drawio.pdf` | Activity Booking, Sequence Booking, Activity Bayar Manual, Sequence Bayar Manual. |
| `references/draw io/StateMachine_BookingLapangan_P5_Kelompok7drawio (1).pdf` | Status Pending, Confirmed, Cancelled, Expired, Completed. |
| `references/draw io/ClassDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf` | User, Pelanggan, Pengelola, Admin, Lapangan, Booking, Pembayaran. |
| `references/draw io/ObjectDiagram_BookingLapangan_P6_Kelompok7.drawio (1).pdf` | Contoh objek p1, pg1, l1, b1, b2, pb1. |
| `references/draw io/DeploymentDiagram_BookingLapangan_P7_Kelompok7.drawio.pdf` | Perangkat pengguna, application server, database server, payment gateway, email, WhatsApp opsional. |

### 1.2 Folder `documentation/`

Berkas yang dibaca untuk mencocokkan rancangan dengan SRS dan kode:

- `01_ANALISIS_KEBUTUHAN_SRS.md`
- `02_ANALISIS_DIAGRAM_UML.md`
- `03_MATRIKS_FITUR_DAN_ROLE.md`
- `04_KOMPARASI_FIGMA_VS_SRS_DAN_GAP_ANALYSIS.md`
- `05_ROADMAP_IMPLEMENTASI_RPL_1_SAMPAI_15.md`
- `06_AUDIT_ANALISIS.md`
- `07_ARSITEKTUR_SOFTWARE.md`
- `08_RANCANGAN_DATABASE.md`
- `09_ERD.md`
- `10_STRUKTUR_MODUL.md`
- `11_RANCANGAN_MIGRATION.md`
- `12_DOKUMENTASI_INSTALASI_DAN_KONFIGURASI.md`
- `13_IMPLEMENTASI_MODUL_AUTENTIKASI_DAN_RBAC.md`
- `14_IMPLEMENTASI_MODUL_BOOKING_PEMBAYARAN_DAN_OPERASIONAL.md`
- `15_LAPORAN_HASIL_PENGUJIAN_SISTEM.md`
- `LAPORAN_ANALISIS_DAN_PERENCANAAN_PROYEK.md`

Jika ada selisih antara dokumen turunan dan PDF sumber, PDF sumber yang dipakai.

### 1.3 Folder `assets/` dan `testing/`

Kedua folder ada di workspace dan kosong. Tidak ada berkas gambar, ikon, atau skenario uji di dalamnya.

### 1.4 Struktur Laravel yang dicocokkan

- `application/composer.json` — Laravel 12.
- `application/routes/web.php`, `application/routes/console.php`, `application/bootstrap/app.php`
- `application/app/Http/Controllers/**`, `application/app/Models/**`, `application/app/Http/Middleware/RoleMiddleware.php`
- `application/app/Console/Commands/AutoExpireBookings.php`, `AutoCompleteBookings.php`
- `application/database/migrations/**` (6 berkas migration)
- `application/resources/views/**` (17 berkas Blade)
- `application/config/session.php` dan `SESSION_LIFETIME` di `.env`
- `application/tests/` hanya `ExampleTest.php` bawaan Laravel

---

## 2. Ringkasan Kebutuhan Sistem

Sistem adalah aplikasi web mandiri untuk pemesanan lapangan badminton antara penyewa dan pengelola, dengan pengawasan admin. SRS Bab 2.4 dan Deployment Diagram menetapkan lingkungan Laravel atau Node.js, basis data MySQL atau PostgreSQL, dan peramban Chrome, Firefox, Edge. Proyek yang sudah ada memakai Laravel 12.

### 2.1 Fungsi produk (SRS Bab 1.4 dan 2.2)

1. Pendaftaran, login, dan logout.
2. Pencarian lapangan berdasarkan jadwal kosong.
3. Booking dengan pemilihan tanggal dan jam.
4. Pembayaran online: transfer, e-wallet, dan virtual account.
5. Pembatalan dan penjadwalan ulang.
6. Manajemen data lapangan oleh admin dan pengelola.
7. Notifikasi status booking.
8. Riwayat transaksi dan laporan.

### 2.2 Kebutuhan fungsional (SRS Bab 4)

| Kode | Kebutuhan | Aktor |
|---|---|---|
| FR-1 | Verifikasi pengguna dengan email dan password. | Semua peran |
| FR-2 | Menolak login jika data salah. | Semua peran |
| FR-3 | Registrasi akun pelanggan. | Pelanggan |
| FR-4 | Menambah data lapangan. | Pengelola |
| FR-5 | Mengedit data lapangan. | Pengelola |
| FR-6 | Menghapus data lapangan. | Pengelola |
| FR-7 | Mengatur jadwal ketersediaan dan harga sewa. | Pengelola |
| FR-8 | Pembayaran melalui payment gateway. | Pelanggan |
| FR-9 | Melihat jadwal ketersediaan secara real-time. | Pelanggan |
| FR-10 | Booking pada slot yang tersedia. | Pelanggan |
| FR-11 | Mencegah double booking pada slot yang sama. | Sistem |
| FR-12 | Pembayaran melalui payment gateway (butir yang sama dengan FR-8, di bab pembayaran). | Pelanggan |
| FR-13 | Memperbarui status pembayaran otomatis setelah pembayaran berhasil. | Sistem |
| FR-14 | Memverifikasi pembayaran manual beserta bukti unggahan. | Pengelola |
| FR-15 | Melihat riwayat transaksi. | Pelanggan |
| FR-16 | Melihat laporan booking harian/bulanan. | Pengelola |
| FR-17 | Mengirim notifikasi pada perubahan status Pending, Confirmed, Cancelled, Completed. | Sistem |

### 2.3 Kebutuhan nonfungsional dan aturan bisnis (SRS Bab 5 dan 6)

| Kode | Ketentuan |
|---|---|
| NFR-01 | Respons permintaan maksimal 3 detik pada kondisi normal. |
| NFR-02 | Unggah bukti pembayaran maksimal 5 detik. |
| NFR-03 | Minimal 500 pengguna aktif bersamaan. |
| NFR-04 | Backup data otomatis harian. |
| NFR-05 | Data booking tidak hilang bila sistem gagal. |
| NFR-06 | Data pembayaran tersimpan aman sampai terkonfirmasi. |
| NFR-07 | Password disimpan dengan hash bcrypt atau argon2. |
| NFR-08 | RBAC untuk Pelanggan, Pengelola, dan Admin. |
| NFR-09 | Logout otomatis setelah 30 menit tanpa aktivitas. |
| NFR-10 | Komunikasi memakai HTTPS. |
| NFR-11 | Antarmuka dapat dipakai tanpa pelatihan teknis khusus. |
| NFR-12 | Ketersediaan minimal 99%. |
| NFR-13 | Struktur kode modular. |
| NFR-14 | Penambahan lapangan dan pengguna tanpa perubahan arsitektur besar. |
| NFR-15 | Berjalan di Chrome, Firefox, dan Edge. |
| NFR-16 | Pembatalan hanya sebelum batas waktu, minimal 2 jam sebelum jadwal. |
| NFR-17 | Pengelola hanya mengelola lapangan miliknya. |
| NFR-18 | Admin memiliki akses penuh terhadap seluruh data. |
| NFR-19 | Booking yang belum dibayar dalam 15 menit menjadi status Expired. |
| Bab 6 | Bukti bayar JPG, PNG, atau PDF, maksimal 5 MB, tampilan multi-perangkat. |

### 2.4 Yang tercantum sebagai belum ditentukan (Appendix C)

Butir berikut ada di SRS sebagai daftar tertunda, bukan kebutuhan yang sudah dikunci:

- Integrasi notifikasi WhatsApp atau email otomatis.
- Integrasi peta lokasi (Google Maps).
- Sistem rating dan ulasan lapangan.

SRS Bab 2.6 juga mewajibkan dokumentasi pengguna: user manual, panduan booking dan pembayaran, serta FAQ. Halaman tersebut tidak ada di Figma.

### 2.5 Antarmuka eksternal (SRS Bab 3)

- Halaman login/registrasi, dashboard pelanggan, dashboard pengelola, pencarian dan pembayaran, riwayat transaksi.
- Server cloud atau lokal; klien komputer, laptop, atau smartphone.
- MySQL atau PostgreSQL, Laravel atau Node.js, payment gateway (contoh Midtrans atau Xendit), notifikasi email.
- HTTP/HTTPS, REST API, API payment gateway, notifikasi email atau WhatsApp (opsional).

---

## 3. Daftar Aktor dan Hak Akses

Empat aktor dari Use Case Diagram. Hak di bawah ini mengikuti SRS. Jika Figma atau dokumen turunan menambah aksi yang tidak tertulis di SRS, aksi itu dicatat di bagian ketidaksesuaian.

| Aktor | Hak menurut SRS dan use case | Batas menurut SRS |
|---|---|---|
| Pelanggan | Registrasi (FR-3). Login dan logout (FR-1, FR-2). Lihat jadwal (FR-9). Booking (FR-10). Bayar lewat payment gateway (FR-8, FR-12). Unggah bukti transfer sebagai perluasan pembayaran. Batalkan dan reschedule (fungsi produk dan NFR-16). Lihat riwayat (FR-15). Menerima notifikasi status (FR-17). | Batal minimal 2 jam sebelum jadwal (NFR-16). Tidak mengelola lapangan orang lain. |
| Pengelola | Login. Tambah, edit, hapus lapangan (FR-4, FR-5, FR-6). Atur jadwal dan harga (FR-7). Verifikasi pembayaran manual (FR-14). Laporan harian/bulanan (FR-16). | Hanya data lapangan miliknya (NFR-17). Registrasi publik di SRS hanya untuk pelanggan (FR-3). |
| Admin | Login. Kelola data pengguna (use case). Kelola data lapangan seluruh sistem (fungsi produk dan use case Kelola data lapangan). Memantau transaksi (Class Diagram `kelolaTransaksi`, Figma halaman 12). Akses penuh (NFR-18). | SRS tidak merinci apakah admin ikut memverifikasi bukti transfer. FR-14 menunjuk pengelola. |
| Payment Gateway | Menerima transaksi, memberi token bayar, mengirim callback sukses (Sequence Booking, FR-13). | Sistem luar. Bukan pengguna yang login. |

Use case yang terbaca dari diagram:

- Bersama: Login.
- Pelanggan: Registrasi, Lihat jadwal ketersediaan, Booking lapangan, Melakukan pembayaran, Upload bukti transfer, Batalkan/reschedule, Lihat riwayat transaksi, Notifikasi status booking.
- Relasi yang tertulis di diagram: `«include»` pada lihat jadwal dan pembayaran terhadap booking; `«extend»` pada unggah bukti dan pada tambah/edit/hapus terhadap kelola lapangan.
- Pengelola: Atur jadwal dan harga sewa, Verifikasi pembayaran manual, Kelola data lapangan, Laporan booking harian/bulanan.
- Admin: Kelola data pengguna, dan kelola data lapangan bersama pengelola.

State Machine menambahkan guard yang sama dengan SRS:

- `buatBooking()` saat slot tersedia menuju Pending, timer 15 menit, notifikasi.
- Belum bayar 15 menit menuju Expired (NFR-19).
- Bayar berhasil atau bukti terverifikasi menuju Confirmed (FR-13, FR-14).
- Pelanggan membatalkan minimal 2 jam sebelum jadwal menuju Cancelled, dari Pending maupun Confirmed (NFR-16).
- Reschedule memperbarui jadwal pada status yang sudah terbentuk.
- Jadwal selesai dipakai menuju Completed.

---

## 4. Daftar Modul Aplikasi dan Alur Proses

Modul di bawah ini diturunkan dari bab fitur SRS (4.1–4.5) dan diagram UML. Nama controller mengikuti berkas yang sudah ada, bukan nama rancangan di `07_ARSITEKTUR_SOFTWARE.md` yang sebagian tidak ada di kode.

### Modul 1 — Autentikasi dan akun

- **SRS:** FR-1, FR-2, FR-3, NFR-07, NFR-08, NFR-09, NFR-18.
- **Kode:** `AuthController`, `Admin\UserController`, `RoleMiddleware`.
- **Alur login:** pengguna mengisi email dan password, sistem memverifikasi hash, menolak jika salah, lalu mengarahkan sesuai role.
- **Alur registrasi:** hanya pelanggan mengisi nama, email, dan password (Figma halaman 2, FR-3).
- **Alur admin:** admin melihat, menambah, mengubah, dan menonaktifkan pengguna (Figma halaman 10).

### Modul 2 — Manajemen lapangan dan jadwal

- **SRS:** FR-4, FR-5, FR-6, FR-7, NFR-17, NFR-18.
- **Kode:** `Pengelola\KelolaLapanganController`, `Admin\GlobalLapanganController` (saat ini hanya daftar).
- **Alur pengelola:** tambah, edit, hapus lapangan miliknya, lalu atur jadwal ketersediaan dan harga.
- **Alur admin di Figma:** melihat lapangan semua pengelola, dengan aksi edit dan hapus.

### Modul 3 — Pencarian dan booking

- **SRS:** FR-9, FR-10, FR-11.
- **UML:** Activity Booking dan Sequence Booking (`cekJadwal`, `buatBooking`, simpan Pending).
- **Kode:** `Pelanggan\DashboardController`, `Pelanggan\BookingController`.
- **Alur:** pilih tanggal, sistem menampilkan slot kosong, pelanggan memilih slot, jika slot terisi kembali ke pilihan, jika kosong booking disimpan berstatus Pending.

### Modul 4 — Pembayaran dan verifikasi

- **SRS:** FR-8, FR-12, FR-13, FR-14, NFR-02, NFR-06, NFR-19, Bab 6.
- **UML:** jalur gateway (token lalu callback Confirmed) dan jalur manual (unggah bukti, validasi format dan ukuran, menunggu verifikasi, setujui menjadi Confirmed atau tolak menjadi Cancelled).
- **Kode:** `Pelanggan\CheckoutController`, `Pengelola\VerifikasiController`, `AutoExpireBookings`.
- **Alur gateway menurut sequence:** controller membuat transaksi ke payment gateway, gateway mengembalikan token, pelanggan membayar, callback mengubah status menjadi Confirmed.
- **Alur manual menurut activity:** unggah JPG/PNG/PDF maksimal 5 MB, pengelola memeriksa bukti, setujui atau tolak.

### Modul 5 — Riwayat, pembatalan, dan reschedule

- **SRS:** FR-15, fungsi produk pembatalan dan reschedule, NFR-16.
- **Kode:** `Pelanggan\RiwayatController`.
- **Alur:** pelanggan melihat riwayat. Pembatalan dan reschedule hanya jika masih minimal 2 jam sebelum jadwal. State Machine mengizinkan batal dari Pending dan dari Confirmed, serta reschedule yang memperbarui jadwal.

### Modul 6 — Notifikasi status

- **SRS:** FR-17. Status yang disebut di FR-17: Pending, Confirmed, Cancelled, Completed.
- **Figma halaman 6:** daftar notifikasi dan tombol tandai dibaca.
- **Kode:** `Pelanggan\NotifikasiController`, model `Notifikasi`, perintah `AutoExpireBookings` dan `AutoCompleteBookings`.

### Modul 7 — Laporan dan pengawasan transaksi

- **SRS:** FR-16, pemantauan transaksi admin (NFR-18, Class Diagram `kelolaTransaksi`).
- **Kode:** `Pengelola\LaporanController`, `Pengelola\DashboardController`, `Admin\TransaksiController`, `Admin\DashboardController`.
- **Alur pengelola:** ringkasan booking, pendapatan, slot terisi, filter harian dan bulanan (Figma halaman 9).
- **Alur admin:** daftar seluruh transaksi dengan filter status (Figma halaman 12).

---

## 5. Pemetaan Kebutuhan SRS ke Modul Laravel

Status dinilai dari berkas yang ada. “Ada berkas” berarti route dan controller sudah tertulis. Kelengkapan perilaku terhadap SRS tidak dinyatakan lulus uji, karena pengujian tidak dijalankan ulang pada tahap ini.

| Kode | Modul | Berkas Laravel yang ada | Route | Catatan kecocokan |
|---|---|---|---|---|
| FR-1, FR-2 | Autentikasi | `AuthController` | `GET/POST /login`, `POST /logout` | Ada. |
| FR-3 | Autentikasi | `AuthController` | `GET/POST /register` | Ada untuk pelanggan. |
| NFR-07 | Autentikasi | `User` cast `password => hashed` | — | Ada di model. |
| NFR-08 | Autentikasi | `RoleMiddleware`, alias `role` | prefix `pelanggan`, `pengelola`, `admin` | Ada. |
| NFR-09 | Autentikasi | `SESSION_LIFETIME=30` di `.env` | — | Nilai 30 menit ada. Middleware timeout terpisah yang disebut di dokumen arsitektur tidak ada. |
| NFR-18 (pengguna) | Autentikasi | `Admin\UserController` | `/admin/users` tambah, ubah, hapus, toggle aktif | Ada. Label FR di komentar migration tidak sesuai nomor SRS (lihat bagian 8). |
| FR-4, FR-5, FR-6, FR-7 | Lapangan | `Pengelola\KelolaLapanganController` | `GET/POST/PUT/DELETE /pengelola/lapangan` | Ada untuk pengelola. |
| NFR-17 | Lapangan | relasi `Lapangan.user_id` | — | Isolasi bergantung pada query controller. Perlu uji saat implementasi dikunci. |
| NFR-18 (lapangan) | Lapangan | `Admin\GlobalLapanganController@index` | `GET /admin/lapangan` | Daftar ada. Edit dan hapus di Figma halaman 11 belum punya route. |
| FR-9, FR-10, FR-11 | Booking | `Pelanggan\BookingController` | `GET /pelanggan/api/slots`, `POST /pelanggan/booking` | Ada. `store` memakai `lockForUpdate`. |
| FR-8, FR-12, FR-13 | Pembayaran | `CheckoutController@payDigital` | `POST /pelanggan/checkout/{id}/digital` | Berkas ada. Paket Midtrans/Xendit tidak ada di `composer.json`. Controller webhook tidak ada. Komentar kode menyebut simulasi QRIS. |
| FR-14, Bab 6 | Pembayaran | `CheckoutController@uploadTransfer`, `VerifikasiController` | transfer, setujui, tolak | Ada untuk jalur manual pengelola. |
| NFR-19 | Pembayaran | `AutoExpireBookings`, jadwal `booking:auto-expire` tiap menit | `routes/console.php` | Perintah ada. Butuh penjadwal sistem yang benar-benar berjalan. |
| FR-15, NFR-16 | Riwayat | `RiwayatController` | `/pelanggan/riwayat`, cancel, reschedule | Ada di kode. Tombolnya tidak tergambar di Figma halaman 5. |
| FR-17 | Notifikasi | `NotifikasiController`, model `Notifikasi` | `/pelanggan/notifikasi`, tandai semua dibaca | Ada in-app. Email dan WhatsApp ada di Appendix C sebagai tertunda. |
| FR-16 | Laporan | `Pengelola\LaporanController` | `GET /pengelola/laporan` | Ada. |
| NFR-18 (transaksi) | Laporan | `Admin\TransaksiController` | `GET /admin/transaksi` | Ada sebagai pemantauan. |
| NFR-04 | Operasional | — | — | Backup harian belum berupa artefak di kode. |
| NFR-10 | Operasional | — | — | HTTPS adalah konfigurasi server, belum berupa berkas aplikasi. |
| Bab 2.6 | Dokumentasi pengguna | — | — | User manual, panduan, dan FAQ belum ada halaman. |

Halaman tambahan yang ada di kode dan tidak disebut sebagai layar SRS/Figma: `welcome.blade.php` pada `GET /`, serta dashboard `pengelola/dashboard` dan `admin/dashboard`. SRS Bab 3.1 menyebut dashboard pelanggan dan dashboard pengelola, tanpa mockup dashboard terpisah di Figma.

---

## 6. Pemetaan ERD ke Tabel

### 6.1 Entitas menurut Class Diagram (acuan UML)

| Kelas UML | Atribut yang tertulis | Kardinalitas |
|---|---|---|
| User | idUser, nama, email, password (hash), role | Induk Pelanggan, Pengelola, Admin |
| Pelanggan, Pengelola, Admin | metode peran, tanpa atribut tambahan di diagram | Mewarisi User |
| Lapangan | idLapangan, namaLapangan, hargaSewa, jadwalTersedia, idPengelola | Pengelola 1 mengelola 1..* lapangan |
| Booking | idBooking, idPelanggan, idLapangan, tanggal, jamMulai, jamSelesai, status, batasBayar | Pelanggan 1 melakukan 0..* booking; booking 0..* dipesan pada 1 lapangan |
| Pembayaran | idPembayaran, idBooking, metode, jumlah, status, buktiBayar, waktuBayar | Booking 1 dibayar 0..1 pembayaran |

Deployment Diagram menyebut basis data: User, Lapangan, Booking, Pembayaran.

### 6.2 Rancangan tabel di `08_RANCANGAN_DATABASE.md` dan `09_ERD.md`

Rancangan ini menambah kolom yang dibutuhkan Figma, lalu tetap memisahkan pembayaran.

| Tabel rancangan | Kolom kunci | Relasi |
|---|---|---|
| `users` | id, nama, email, password, role, no_telepon, is_active | induk |
| `lapangans` | id, id_pengelola, nama_lapangan, tipe_lantai, is_indoor, harga_sewa, jam_buka, jam_tutup, hari_operasional, foto_lapangan, deskripsi, is_aktif | users 1 — 0..* lapangans |
| `bookings` | id, kode_booking, id_pelanggan, id_lapangan, tanggal, jam_mulai, jam_selesai, total_durasi, total_harga, status, batas_bayar, catatan | users dan lapangans |
| `pembayarans` | id, id_booking unik, metode, jumlah, status, bukti_bayar, gateway_order_id, snap_token, gateway_response, waktu_bayar, diverifikasi_oleh, catatan_verifikasi | bookings 1 — 0..1 pembayarans |
| `notifikasis` | id, id_user, id_booking, judul, pesan, tipe_status, is_read | users dan bookings |

`11_RANCANGAN_MIGRATION.md` mengunci urutan yang sama: users, lapangans, bookings, pembayarans, notifikasis. Tabel `lapangan_schedules` tidak ada di rancangan itu.

### 6.3 Yang tertulis di model dan migration Laravel saat ini

| Artefak kode | Isi | Selisih terhadap Class Diagram dan ERD 09 |
|---|---|---|
| Migration `0001_01_01_000000_create_users_table.php` | id, name, email, email_verified_at, password, remember_token, timestamps, plus password_reset_tokens dan sessions | Belum memuat role. Role ditambah migration lain. |
| Migration `2026_11_27_000003_add_is_active_to_users_table.php` | is_active, phone, avatar, role enum admin/pengelola/pelanggan | Nama kolom `name` dan `phone`, bukan `nama` dan `no_telepon`. Ada `avatar` yang tidak ada di ERD 09. |
| Model `User` | name, email, password, role, phone, avatar, is_active | Satu tabel untuk tiga peran. UML menggambar tiga subclass. |
| Model `Lapangan` tabel `lapangans` | user_id, name, category, price_per_hour, description, location, image, status, tipe_lantai, is_indoor, jam_buka, jam_tutup, hari_operasional | `category` memuat Badminton, Futsal, Basket, Tenis, Mini Soccer. Kolom itu tidak ada di SRS, Class Diagram, maupun ERD 09. |
| Migration `2026_11_27_000002_add_detail_columns_to_lapangans_table.php` | tipe_lantai, is_indoor, jam_buka, jam_tutup, hari_operasional | Mengubah tabel `lapangans`, tetapi berkas migration yang membuat tabel `lapangans` tidak ada di repositori. |
| Model `LapanganSchedule` tabel `lapangan_schedules` | lapangan_id, day_of_week, start_time, end_time, price, is_available, notes | Tidak ada di Class Diagram dan tidak ada di ERD 09. Migration pembuat tabel ini tidak ada. |
| Model `Booking` tabel `bookings` | booking_code, user_id, lapangan_id, booking_date, start_time, end_time, duration_hours, total_price, status, payment_status, payment_method, payment_proof, paid_at, expires_at, notes | Atribut pembayaran digabung di booking. Kelas dan tabel `Pembayaran` / `pembayarans` tidak ada. |
| Model `Notifikasi` dan migration `2026_11_27_000001_create_notifikasis_table.php` | user_id, title, message, type, is_read, link | ERD 09 memakai id_booking, judul, pesan, tipe_status. Kolom `id_booking` tidak ada. |
| Model `Pembayaran` | tidak ada | Class Diagram dan ERD 09 memilikinya. |

Relasi Eloquent yang sudah ditulis:

- `users` 1 — banyak `lapangans` lewat `user_id`
- `users` 1 — banyak `bookings` lewat `user_id`
- `lapangans` 1 — banyak `lapangan_schedules`
- `lapangans` 1 — banyak `bookings`
- `users` 1 — banyak `notifikasis`
- Tidak ada relasi ke `pembayarans`

Keputusan apakah pembayaran tetap digabung, apakah `lapangan_schedules` dipertahankan, dan apakah nama kolom mengikuti ERD 09 atau model yang sudah ada, belum diambil.

---

## 7. Pemetaan Figma ke Halaman Aplikasi

| Hal. | Isi yang terbaca dari PDF Figma | View yang ada | URL yang ada | SRS terkait |
|---|---|---|---|---|
| 1 | Masuk: email, password, tombol Masuk, tautan Daftar | `auth/login.blade.php` | `/login` | FR-1, FR-2 |
| 2 | Daftar: nama lengkap, email, password, Buat Akun | `auth/register.blade.php` | `/register` | FR-3 |
| 3 | Pilih jadwal: tanggal, kartu lapangan “Karpet vinyl · Indoor”, slot 16.00–23.00, warna putih/abu/ungu, ringkasan 18.00–20.00 Rp120.000, Booking Sekarang | `pelanggan/dashboard.blade.php` | `/pelanggan/dashboard` | FR-9, FR-10, FR-11 |
| 4 | Pembayaran: Virtual Account, E-Wallet, Transfer Manual, unggah JPG/PNG/PDF maks 5 MB, timer 14:59, Bayar Sekarang | `pelanggan/checkout.blade.php` | `/pelanggan/checkout/{id}` | FR-8, FR-12, FR-14, NFR-19 |
| 5 | Riwayat: tab Semua, Aktif, Selesai; kolom Lapangan, Jadwal, Total, Status | `pelanggan/riwayat.blade.php` | `/pelanggan/riwayat` | FR-15 |
| 6 | Notifikasi: menunggu bayar, dikonfirmasi, selesai, dibatalkan, tombol Tandai dibaca | `pelanggan/notifikasi.blade.php` | `/pelanggan/notifikasi` | FR-17 |
| 7 | Kelola lapangan: Tambah, tabel jadwal dan harga, Edit, Hapus. Menu: Kelola Lapangan, Verifikasi, Laporan | `pengelola/lapangan.blade.php` | `/pengelola/lapangan` | FR-4 s.d. FR-7 |
| 8 | Verifikasi: pratinjau bukti, Setujui, Tolak | `pengelola/verifikasi.blade.php` | `/pengelola/verifikasi` | FR-14 |
| 9 | Laporan: total booking, pendapatan, slot terisi, grafik Sen–Min, Harian dan Bulanan | `pengelola/laporan.blade.php` | `/pengelola/laporan` | FR-16 |
| 10 | Kelola pengguna: cari, Tambah Pengguna, Edit, Nonaktifkan | `admin/users.blade.php` | `/admin/users` | NFR-08, NFR-18 |
| 11 | Semua lapangan: pengelola, harga, Edit, Hapus | `admin/lapangan.blade.php` | `/admin/lapangan` | NFR-18 |
| 12 | Semua transaksi: filter Semua, Pending, Expired; status termasuk Expired | `admin/transaksi.blade.php` | `/admin/transaksi` | NFR-18, NFR-19 |

View lain yang tidak punya lembar Figma: `welcome.blade.php`, `pengelola/dashboard.blade.php`, `admin/dashboard.blade.php`, `layouts/app.blade.php`, `layouts/auth.blade.php`.

---

## 8. Daftar Ketidaksesuaian

Butir berikut dicatat untuk keputusan Anda. Tidak ada pilihan yang dikunci di dokumen ini.

1. **Tabel pembayaran.** Class Diagram, Object Diagram, Deployment Diagram, `08`, `09`, dan `11` memisahkan `Pembayaran` / `pembayarans` dengan relasi satu booking ke nol atau satu pembayaran. Model `Booking` menyimpan `payment_status`, `payment_method`, `payment_proof`, dan `paid_at` di tabel booking. Model `Pembayaran` tidak ada.

2. **Nama kolom.** ERD 09 memakai `nama`, `no_telepon`, `id_pengelola`, `nama_lapangan`, `harga_sewa`, `kode_booking`, `id_pelanggan`, `tanggal`, `jam_mulai`, `jam_selesai`, `batas_bayar`. Model memakai `name`, `phone`, `user_id`, `price_per_hour`, `booking_code`, `booking_date`, `start_time`, `end_time`, `expires_at`.

3. **Jadwal lapangan punya dua bentuk di kode.** ERD 09 dan migration `000002` menaruh `jam_buka`, `jam_tutup`, dan `hari_operasional` di `lapangans`. Model `LapanganSchedule` menunjuk tabel `lapangan_schedules` yang tidak ada di Class Diagram maupun ERD 09. Class Diagram hanya punya `jadwalTersedia: String`.

4. **Migration pembuat tabel domain belum lengkap.** Yang ada: users bawaan Laravel, penambah kolom users, penambah kolom `lapangans`, dan pembuat `notifikasis`. Berkas yang membuat `lapangans`, `bookings`, dan `lapangan_schedules` tidak ada di `application/database/migrations`. `11_RANCANGAN_MIGRATION.md` merencanakan lima tabel dengan nama kolom versi ERD 09, dan berkas itu belum menjadi migration yang dijalankan.

5. **Kategori olahraga di luar SRS.** Controller lapangan mewajibkan category `Badminton`, `Futsal`, `Basket`, `Tenis`, atau `Mini Soccer`. SRS, UML, dan Figma hanya membahas badminton.

6. **Atribut visual lapangan.** Figma halaman 3 menampilkan “Karpet vinyl · Indoor” dan harga per jam. Class Diagram belum punya tipe lantai, indoor/outdoor, dan foto. ERD 09 menambah `tipe_lantai`, `is_indoor`, dan `foto_lapangan`. Model memakai `image`, `tipe_lantai`, dan `is_indoor`, plus `location`, `status`, dan `category`.

7. **Notifikasi.** FR-17 mewajibkan notifikasi perubahan status. Class Diagram hanya punya metode `kirimNotifikasi()` pada Booking. Figma halaman 6 butuh daftar dan tandai dibaca. ERD 09 merancang `notifikasis` dengan `id_booking`. Migration yang ada tidak punya `id_booking` dan memakai `title`, `message`, `type`, `link`.

8. **Status Expired.** FR-17 menyebut Pending, Confirmed, Cancelled, Completed. NFR-19, State Machine, dan Figma halaman 12 memakai Expired. Perlu keputusan apakah Expired masuk ke daftar notifikasi FR-17.

9. **Batal dan reschedule di layar riwayat.** SRS, use case, Class Diagram, dan State Machine mewajibkan batal serta reschedule dengan batas 2 jam. Figma halaman 5 hanya menampilkan tabel dan status, tanpa tombol aksi. Route cancel dan reschedule sudah ada di kode.

10. **Form tambah dan edit.** Figma halaman 7 dan 10 punya tombol Tambah, Edit, Hapus, dan Nonaktifkan. PDF Figma tidak memuat lembar formulirnya.

11. **Aksi admin pada lapangan.** Figma halaman 11 punya Edit dan Hapus. Route admin lapangan hanya `GET /admin/lapangan`.

12. **Rentang jam contoh tidak sama.** Figma halaman 3 menampilkan slot 16.00–23.00. Object Diagram menulis jadwal 08:00–22:00 dengan harga 50000. Figma halaman 7 menulis 08.00–23.00 setiap hari dan 16.00–23.00 untuk Senin–Jumat, dengan harga 60000 dan 50000. SRS tidak mengunci satu jam buka global.

13. **Penolakan bukti di sequence.** Activity Bayar Manual dan Figma halaman 8 punya Setujui dan Tolak. Tolak mengubah status menjadi Cancelled. Sequence Bayar Manual hanya menggambar jalur sukses sampai `set Confirmed`.

14. **Payment gateway.** FR-8, FR-12, FR-13, Sequence Booking, dan Deployment Diagram mensyaratkan gateway (contoh Midtrans atau Xendit) dengan callback. `composer.json` tidak memuat SDK gateway. Tidak ada controller webhook. Metode `payDigital` di kode berkomentar sebagai simulasi QRIS.

15. **Email dan WhatsApp.** Bab 3 menyebut notifikasi email, dan WhatsApp opsional. Appendix C menandai integrasi WhatsApp/email otomatis sebagai belum ditentukan. Figma hanya menampilkan notifikasi di dalam aplikasi.

16. **Dokumentasi pengguna.** SRS Bab 2.6 mewajibkan user manual, panduan booking dan pembayaran, serta FAQ. Tidak ada halaman Figma maupun view untuk ketiga dokumen itu.

17. **Appendix C yang lain.** Peta Google Maps serta rating dan ulasan belum ditentukan. Keduanya tidak boleh diperlakukan sebagai fitur wajib sebelum Anda menetapkannya.

18. **Pengembalian dana.** NFR-16 mengatur batas waktu batal. SRS tidak menjelaskan apakah uang dikembalikan, bagaimana caranya, atau apakah hanya slot yang dilepas.

19. **Slot jam yang tidak berurutan.** Figma halaman 3 mencontohkan 18.00 dan 19.00 menjadi satu rentang 18.00–20.00. Class Diagram menyimpan jam mulai dan jam selesai pada satu booking. SRS tidak menjelaskan pilihan jam yang terputus pada hari yang sama.

20. **Password di Object Diagram.** Contoh tertulis `"(Kojay24)"` dan `"(Rafi24)"`. NFR-07 mewajibkan hash bcrypt atau argon2. Diagram itu contoh objek, bukan bentuk simpanan.

21. **Nomor FR pada komentar migration.** Migration `000003` menyebut “SRS FR-14” untuk menonaktifkan akun. FR-14 di SRS adalah verifikasi pembayaran manual. Menonaktifkan akun ada di Figma halaman 10. Migration `000002` menyebut “SRS FR-10” untuk tipe lantai. FR-10 di SRS adalah booking slot yang tersedia.

22. **Matriks peran dokumen turunan.** `03_MATRIKS_FITUR_DAN_ROLE.md` memberi admin hak verifikasi bukti bayar. FR-14 dan use case verifikasi menunjuk pengelola. NFR-18 memberi admin akses penuh tanpa merinci aksi verifikasi. SRS tetap acuan utama.

23. **Nama komponen di dokumen arsitektur.** `07_ARSITEKTUR_SOFTWARE.md` dan `10_STRUKTUR_MODUL.md` memakai nama seperti `PaymentController`, `CourtController`, dan `PaymentWebhookController`. Kode yang ada memakai `CheckoutController`, `KelolaLapanganController`, `VerifikasiController`, dan tidak punya webhook.

24. **Laporan uji dan folder uji.** `15_LAPORAN_HASIL_PENGUJIAN_SISTEM.md` ada. Folder `testing/` kosong. `application/tests` hanya contoh bawaan Laravel. Tahap ini tidak menjalankan ulang pengujian.

25. **Redaksi SRS.** Duplikasi subbab 3.3 dan 3.4 sama-sama berjudul Software Interfaces. FR-8 dan FR-12 isinya sama. Ada salah ketik: “Functional Rquirements”, “notofikasi”, “gateaway”, “transfrer”, “minimmal”, “Maintaninability”, “Product Perpective”. Isi kebutuhan tetap dibaca dari kalimatnya.

26. **Pewarisan kelas dan satu tabel pengguna.** UML menggambar Pelanggan, Pengelola, dan Admin sebagai subclass User. ERD 09 dan model memakai satu tabel `users` dengan kolom `role`. Ini perbedaan representasi yang perlu Anda sahkan sebelum migration dikunci.

---

## 9. Rekomendasi Urutan Implementasi

Urutan ini mengikuti ketergantungan SRS. Langkah basis data tidak dimulai sebelum Anda memutuskan butir bagian 8 yang menyangkut skema.

1. **Putuskan skema yang akan dipakai.** Minimal: pembayaran terpisah atau tergabung, nama kolom, perlu atau tidaknya `lapangan_schedules`, kategori di luar badminton, dan kolom `id_booking` pada notifikasi.
2. **Susun migration sesuai keputusan itu.** Migration pembuat `lapangans` dan `bookings` belum ada. Migration yang sudah ada tidak diubah pada tahap analisis ini.
3. **Kunci autentikasi dan RBAC** (FR-1, FR-2, FR-3, NFR-07, NFR-08, NFR-09) setelah kolom pengguna disahkan.
4. **Kunci data lapangan milik pengelola** (FR-4 s.d. FR-7, NFR-17), lalu daftar lapangan admin sesuai keputusan aksi edit/hapus.
5. **Kunci jadwal real-time dan booking anti-double** (FR-9, FR-10, FR-11) setelah aturan slot berurutan disahkan.
6. **Kunci pembayaran.** Jalur manual (FR-14, Bab 6) dapat berdiri sendiri. Jalur gateway dan callback (FR-8, FR-12, FR-13) menunggu keputusan integrasi sungguhan atau penundaan.
7. **Kunci timer 15 menit menjadi Expired** (NFR-19) dan transisi selesai menjadi Completed sesuai State Machine.
8. **Kunci riwayat, batal, dan reschedule** (FR-15, NFR-16) setelah keputusan tampilan tombol terhadap Figma halaman 5.
9. **Kunci notifikasi in-app** (FR-17, Figma halaman 6). Email, WhatsApp, peta, dan rating tetap di luar lingkup sampai Appendix C Anda tetapkan.
10. **Kunci laporan pengelola dan pemantauan transaksi admin** (FR-16, NFR-18).
11. **Uji penerimaan** setelah skema dan fitur di atas stabil. Backup harian (NFR-04) dan HTTPS (NFR-10) disiapkan di lingkungan jalan, terpisah dari migration tabel.

Analisis berhenti di sini. Implementasi database menunggu persetujuan Anda.
