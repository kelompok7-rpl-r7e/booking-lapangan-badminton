# Aplikasi Booking Lapangan Olahraga Badminton

Sistem Informasi Pemesanan Lapangan Olahraga Badminton berbasis web yang dibangun menggunakan **Laravel 12**, **MySQL**, dan **Tailwind CSS**. Aplikasi ini dirancang dengan arsitektur **Multi-Role (RBAC)** untuk mempermudah pelanggan dalam memesan jadwal lapangan secara _real-time_, membantu pengelola dalam memverifikasi pembayaran serta menyusun laporan pendapatan, dan memberikan visibilitas penuh bagi administrator.

---

## Informasi Proyek

- **Nama Aplikasi:** Sistem Informasi Pemesanan Lapangan Olahraga Badminton
- **Pengembang:** Muhammad Rafi Baihaqi, Nurmansyah, Muhamad Rangga Yanuar
- **NPM / Kelas:** 202343500462 / R7E
- **Program Studi:** Teknik Informatika
- **Mata Kuliah:** Rekayasa Perangkat Lunak (RPL)

---

## Fitur Utama per Peran (Role)

### 1. Pelanggan (`role: pelanggan`)

- **Cek Jadwal Real-Time:** Memilih unit lapangan dan tanggal bermain untuk melihat ketersediaan slot jam secara langsung tanpa bentrok jadwal.
- **Pemesanan & Checkout Multi-Saluran:** Mendukung tiga metode pembayaran dalam satu antarmuka dinamis:
    1. **Transfer Manual (Bank):** Pilihan rekening bank tujuan (`BCA`, `Mandiri`, `BRI`), salin nomor rekening/nominal otomatis, dan unggah bukti pembayaran (`.jpg`, `.png`, `.pdf`).
    2. **Virtual Account (VA):** Pemilihan bank VA (`BCA VA`, `Mandiri VA`, `BNI VA`, `BRI VA`), generator nomor VA unik berbasis ID transaksi, dan konfirmasi instan.
    3. **E-Wallet / QRIS:** Pilihan penyedia (`QRIS`, `GoPay`, `OVO`, `DANA`, `ShopeePay`), tampilan kode QR dinamis beserta referensi transaksi, dan penyelesaian pembayaran instan.
- **Manajemen Riwayat Pesanan:** Fitur penjadwalan ulang (**Reschedule**) ke slot waktu kosong lainnya dan pembatalan pesanan (**Cancel**) untuk transaksi berstatus `Pending`.
- **Pusat Notifikasi:** Pembaruan status otomatis saat pembayaran diverifikasi atau ditolak oleh pengelola.

### 2. Pengelola Lapangan (`role: pengelola`)

- **Dashboard Operasional:** Ringkasan total unit lapangan yang dikelola, jumlah pemesanan masuk, antrean verifikasi, dan pendapatan terkonfirmasi.
- **Kelola Unit Lapangan:** Manajemen penuh (CRUD) data lapangan milik pengelola (`id_pengelola`), jenis lantai, tarif sewa per jam, serta status operasional.
- **Verifikasi Pembayaran:** Meninjau bukti pembayaran unggahan pelanggan dan melakukan persetujuan (**Konfirmasi**) maupun penolakan (**Tolak**).
- **Laporan Pendapatan Dinamis:** Rekapitulasi total pendapatan bersih, rincian status transaksi, dan filter periode berdasarkan bulan serta tahun.

### 3. Administrator (`role: admin`)

- **Monitoring Sistem Global:** Statistik keseluruhan pengguna, unit lapangan lintas pengelola, dan akumulasi transaksi.
- **Manajemen Pengguna:** Pengelolaan akun pengguna serta pengaturan status aktif/nonaktif akun.
- **Rekap Lapangan & Transaksi Global:** Pemantauan menyeluruh terhadap seluruh unit lapangan dan riwayat transaksi di dalam sistem.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel Framework 12.x
- **Frontend:** Blade Template Engine, Tailwind CSS, Vanilla JavaScript
- **Database:** MySQL (`booking_lapangan`)
- **Server Lokal:** Artisan Development Server / Laragon / XAMPP

---

## Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal:

1. **Ekstrak atau Clone Repositori**

    ```bash
    git clone https://github.com/kelompok7-rpl-r7e/booking-lapangan-badminton.git
    cd booking-lapangan-badminton/application
    ```

2. **Instal Dependensi PHP**

    ```bash
    composer install
    ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`, lalu sesuaikan pengaturan koneksi database MySQL Anda:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    Pastikan konfigurasi database pada file `.env` sesuai:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=booking_lapangan
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4. **Siapkan Database**
    - Buat database baru bernama `booking_lapangan` di phpMyAdmin / MySQL.
    - Impor file `database/booking_lapangan.sql` (jika tersedia) **atau** jalankan migrasi beserta seeder:
        ```bash
        php artisan migrate --seed
        ```

5. **Aktifkan Storage Link**
   Agar file bukti pembayaran dan foto lapangan dapat ditampilkan di browser:

    ```bash
    php artisan storage:link
    ```

6. **Jalankan Server Aplikasi**
    ```bash
    php artisan serve
    ```
    Buka aplikasi melalui browser pada alamat **`http://127.0.0.1:8000`**.

---

## Akun Demo Pengujian

| Peran (Role)  | Email                                             | Password              | URL Dashboard          |
| :------------ | :------------------------------------------------ | :-------------------- | :--------------------- |
| **Pengelola** | `pengelola@example.com`                           | `password123`         | `/pengelola/dashboard` |
| **Pelanggan** | _(Gunakan akun terdaftar / buat via `/register`)_ | _(Sesuai registrasi)_ | `/pelanggan/dashboard` |
| **Admin**     | _(Sesuai akun admin di tabel `users`)_            | _(Sesuai database)_   | `/admin/dashboard`     |

---

## 🧪 Pengujian & Dokumentasi

- **Pengujian Fungsional:** Telah diverifikasi menggunakan **23 skenario Black-Box Testing** (`BB-01` s.d. `BB-23`) dengan tingkat keberhasilan **100% Valid**.
- **Dokumentasi Lengkap:** Mencakup Dokumen Spesifikasi Kebutuhan Perangkat Lunak (SRS), Laporan Pengujian Black-Box, Desain UI/UX (Figma), Diagram Sistem (Draw.io), dan Video Demonstrasi.
