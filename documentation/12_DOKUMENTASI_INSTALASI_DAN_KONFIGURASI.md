# DOKUMENTASI PROSES INSTALASI DAN KONFIGURASI PROYEK
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen: `documentation/12_DOKUMENTASI_INSTALASI_DAN_KONFIGURASI.md`**
**Tanggal: 27 November 2026**

---

## 1. Pendahuluan
Dokumen ini mencatat seluruh proses instalasi, inisialisasi lingkungan kerja, konfigurasi berkas `.env`, konektivitas basis data MySQL, dan pengujian server lokal untuk tahap awal konstruksi perangkat lunak (*Software Construction Phase*) **Aplikasi Booking Lapangan Olahraga Badminton**.

Sesuai aturan rekayasa perangkat lunak dan instruksi proyek:
- Folder aplikasi Laravel ditempatkan secara khusus di dalam sub-direktori `C:\ApkLapangan\application\`.
- Direktori root `C:\ApkLapangan\` tetap terjaga integritasnya untuk menyimpan berkas `documentation\`, `references\`, `assets\`, dan `testing\`.
- Tidak ada dokumen referensi SRS, Figma, atau analisis UML sebelumnya yang dihapus atau ditimpa.

---

## 2. Spesifikasi Lingkungan Pengembangan (Development Environment)

| Komponen Perangkat Lunak | Versi Terpasang | Status Verifikasi |
| :--- | :--- | :---: |
| **Sistem Operasi** | Microsoft Windows (x64) | Terverifikasi |
| **PHP Runtime** | PHP 8.2.12 (CLI) ZTS Visual C++ 2019 x64 | Terverifikasi (`C:\xampp\php\php.exe`) |
| **Package Manager PHP** | Composer 2.11.3 | Terverifikasi |
| **Framework Backend** | **Laravel Framework 12.74.0** (v12.0.0 Project) | Berhasil Terinstal di `application\` |
| **RDBMS Server** | MySQL / MariaDB (XAMPP Service) Port 3306 | Berjalan Aktif (`mysqld.exe` PID 20908) |
| **Node.js** | Node.js 26.13.1 | Terpasang |
| **Node Package Manager** | npm 11.20.0 | Terpasang |
| **Version Control** | Git 2.56.1 | Terpasang |

---

## 3. Langkah-Langkah Instalasi Project Laravel 12

### 3.1 Pembuatan Proyek Baru di Subfolder `application/`
Perintah eksekusi:
```bash
cd C:\ApkLapangan
composer create-project laravel/laravel:^12.0 application
```
Hasil:
- Paket resmi `laravel/laravel (v12.0.0)` berhasil diunduh dan diekstrak ke `C:\ApkLapangan\application`.
- Dependensi framework sebanyak 112 paket (termasuk `laravel/framework v12.74.0`) berhasil diinstal tanpa konflik.
- Kunci enkripsi aplikasi otomatis di-generate: `Application key set successfully`.

---

## 4. Konfigurasi Basis Data MySQL (`.env`)

### 4.1 Konfigurasi Berkas `.env`
Berkas `.env` pada `C:\ApkLapangan\application\.env` dikonfigurasikan agar terhubung langsung ke basis data MySQL lokal (port 3306) yang disediakan oleh layanan XAMPP:

```env
APP_NAME="ApkLapangan"
APP_ENV=local
APP_KEY=base64:UZjnsy8rF4oouR+oiGY4QNxTGMLA73z+QIhmGTmBE/E=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=booking_lapangan
DB_USERNAME=root
DB_PASSWORD=
```

### 4.2 Temuan Audit Basis Data Existing
Berdasarkan pengecekan awal pada layanan MySQL, ditemukan bahwa basis data `booking_lapangan` **telah memiliki tabel dan data yang sudah ada sebelumnya**:
- Tabel `users`: 5 baris data (role: admin, pengelola, pelanggan).
- Tabel `lapangans`: 5 baris data unit lapangan.
- Tabel `bookings`: 3 baris data pemesanan.
- Tabel sistem: `migrations`, `sessions`, `jobs`, `failed_jobs`, `cache`, `cache_locks`.

> [!CAUTION]
> **Peringatan Integritas Data**: Sesuai aturan *"Jangan menjalankan migration yang berpotensi menghapus data"*, perintah `php artisan migrate:fresh` atau `php artisan migrate:reset` **TIDAK BOLEH DIJALANKAN** karena akan menghapus (*drop*) data yang sudah ada di database `booking_lapangan`.

### 4.3 Verifikasi Konektivitas Database Laravel
Uji koneksi dari Laravel ke basis data MySQL dieksekusi dengan perintah:
```bash
php artisan tinker --execute="echo DB::table('users')->count();"
```
Hasil: **`5`** (Koneksi database MySQL `booking_lapangan` terverifikasi 100% aktif dan dapat diakses oleh Laravel).

---

## 5. Pembuatan Halaman Awal Aplikasi (Landing Page)
Berkas `C:\ApkLapangan\application\resources\views\welcome.blade.php` telah dirancang khusus mengacu pada konsep desain Figma Halaman 1-3:
- **Identitas & Branding**: Nama aplikasi `ApkLapangan` dengan badge "Badminton Web".
- **Headline Utama (Sesuai Figma Hal 1)**: *"Booking lapangan badminton, tanpa ribet. Cek jadwal kosong, pilih jam, bayar online. Semua dalam satu tempat."*
- **Visual Mockup Interaktif**: Komponen date picker horizontal (`Sel 17 Nov`), kartu unit lapangan `Lapangan A` (*Karpet vinyl · Indoor*), grid slot jam (indikator Putih: tersedia, Abu-abu: terisi, Ungu: dipilih), serta ringkasan biaya pemesanan 2 jam (Rp120.000).
- **Status Sistem Live**: Menampilkan versi Laravel (12.74), versi PHP (8.2.12), nama database aktif (`booking_lapangan`), dan port server.
- **Matriks Dukungan 3 Peran Pengguna (RBAC)**: Menampilkan fitur spesifik untuk Pelanggan, Pengelola Lapangan, dan Administrator Sistem.

---

## 6. Panduan Menjalankan Aplikasi di Peramban Web (Localhost)

### 6.1 Memulai Server Pengembangan Laravel
Buka terminal PowerShell dan jalankan perintah berikut dari direktori `application`:
```bash
cd C:\ApkLapangan\application
php artisan serve
```
Secara default, Laravel akan mengikat port 8000:
```
INFO  Server running on [http://127.0.0.1:8000].
```

### 6.2 Membuka Aplikasi Melalui Browser
Buka peramban modern (Google Chrome, Mozilla Firefox, atau Microsoft Edge) dan akses URL:
```
http://localhost:8000
```
atau
```
http://127.0.0.1:8000
```
Halaman awal `ApkLapangan` akan langsung tampil dengan layout responsif Tailwind CSS dan status koneksi database aktif.
