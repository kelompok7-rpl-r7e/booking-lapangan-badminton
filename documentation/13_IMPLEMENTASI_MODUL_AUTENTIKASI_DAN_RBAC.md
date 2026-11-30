# DOKUMENTASI IMPLEMENTASI MODUL AUTENTIKASI DAN RBAC
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen: `documentation/13_IMPLEMENTASI_MODUL_AUTENTIKASI_DAN_RBAC.md`**
**Tanggal: 27 November 2026**

---

## 1. Ringkasan Eksekutif
Modul Autentikasi dan *Role-Based Access Control* (RBAC) telah selesai diimplementasikan pada proyek Laravel 12 di dalam direktori `application\`. Modul ini merealisasikan kebutuhan:
- **FR-1**: Sistem memverifikasi pengguna berdasarkan email dan password terenkripsi.
- **FR-2**: Sistem menolak login jika kredensial tidak sesuai.
- **FR-3**: Sistem menyediakan formulir registrasi mandiri untuk peran pelanggan.
- **NFR-07**: Kata sandi disimpan dengan enkripsi hash *bcrypt*.
- **NFR-08**: Penerapan pembatasan akses ketat antara Pelanggan, Pengelola, dan Administrator Sistem.
- **Desain Figma Halaman 1 & 2**: Antarmuka visual presisi tinggi mengadopsi split banner ungu (`#EEF2FF` & `#4F46E5`).

---

## 2. Struktur Berkas yang Diimplementasikan

```
application/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php              <-- Logika Login, Register, Logout
│   │   │   ├── Pelanggan/DashboardController.php<-- Panel Pelanggan (Figma Hal 3 & 5)
│   │   │   ├── Pengelola/DashboardController.php<-- Panel Pengelola (Figma Hal 7 & 9)
│   │   │   └── Admin/DashboardController.php    <-- Panel Admin (Figma Hal 10 & 12)
│   │   └── Middleware/
│   │       └── RoleMiddleware.php              <-- Pengawal Akses RBAC 3 Peran
│   └── Models/
│       ├── User.php                            <-- Model User + Helper Peran (isAdmin, dll)
│       ├── Lapangan.php                        <-- Model Lapangan Badminton
│       ├── Booking.php                         <-- Model Reservasi & Status
│       └── LapanganSchedule.php                <-- Model Jadwal Slot Operasional
├── bootstrap/app.php                           <-- Registrasi Alias Middleware 'role'
├── resources/views/
│   ├── layouts/
│   │   ├── auth.blade.php                      <-- Template Split Screen Figma
│   │   └── app.blade.php                       <-- Master Layout Dashboard & Navbar
│   ├── auth/
│   │   ├── login.blade.php                     <-- Figma Halaman 1 (Masuk)
│   │   └── register.blade.php                  <-- Figma Halaman 2 (Daftar)
│   ├── pelanggan/dashboard.blade.php           <-- Figma Halaman 3 & 5
│   ├── pengelola/dashboard.blade.php           <-- Figma Halaman 7 & 9
│   └── admin/dashboard.blade.php               <-- Figma Halaman 10, 11, 12
└── routes/web.php                              <-- Rute Publik, Guest, & Guarded RBAC
```

---

## 3. Rincian Implementasi Teknis

### 3.1 Model & Entitas Pengguna (`app/Models/User.php`)
- Atribut yang dapat diisi (*fillable*): `name`, `email`, `password`, `role`, `phone`, `avatar`.
- Helper method pengecekan wewenang:
  - `isAdmin()`: Mengembalikan nilai `true` jika peran adalah `admin`.
  - `isPengelola()`: Mengembalikan nilai `true` jika peran adalah `pengelola`.
  - `isPelanggan()`: Mengembalikan nilai `true` jika peran adalah `pelanggan`.

### 3.2 Middleware RBAC (`app/Http/Middleware/RoleMiddleware.php`)
- Memvalidasi apakah pengguna telah terautentikasi dan memiliki salah satu dari peran yang diizinkan.
- Jika pengguna mencoba mengakses rute peran lain, sistem secara cerdas mengalihkan pengguna kembali ke dashboard yang sesuai dengan perannya disertai notifikasi peringatan.

### 3.3 Alur Pengalihan Rute Login Cerdas (`AuthController.php`)
Ketika login berhasil, sistem mengevaluasi peran pengguna dan mengalihkan ke dashboard terkait:
- `admin` $\rightarrow$ `/admin/dashboard`
- `pengelola` $\rightarrow$ `/pengelola/dashboard`
- `pelanggan` $\rightarrow$ `/pelanggan/dashboard`

---

## 4. Hasil Pengujian Fungsional (Verification Results)

Pengujian otomatis dieksekusi melalui skrip pengujian Laravel bootstrapping:
```bash
php scratch/test_auth.php
```
Hasil uji:
1. **Login Admin** (`admin@example.com` / `password123`): **BERHASIL** (Role: `admin`)
2. **Login Pengelola** (`pengelola@example.com` / `password123`): **BERHASIL** (Role: `pengelola`)
3. **Login Pelanggan** (`pelanggan@example.com` / `password123`): **BERHASIL** (Role: `pelanggan`)
4. **Validasi Kredensial Salah (FR-2)**: **DITOLAK SESUAI ATURAN (OK)**
5. **Registrasi Pelanggan Baru (FR-3)**: **BERHASIL** (Role default: `pelanggan`)
6. **Proteksi Middleware RBAC untuk Tamu**:
   - `GET /admin/dashboard` $\rightarrow$ **302 Redirect ke `/login`**
   - `GET /pengelola/dashboard` $\rightarrow$ **302 Redirect ke `/login`**
   - `GET /pelanggan/dashboard` $\rightarrow$ **302 Redirect ke `/login`**

---

## 5. Kredensial Akun Pengujian yang Tersedia
Untuk memudahkan pengujian langsung pada peramban web (`http://localhost:8000`):

| Peran (Role) | Alamat Email | Kata Sandi | Halaman Tujuan Setelah Login |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@example.com` | `password123` | `http://localhost:8000/admin/dashboard` |
| **Pengelola Venue** | `pengelola@example.com` | `password123` | `http://localhost:8000/pengelola/dashboard` |
| **Pelanggan Penyewa**| `pelanggan@example.com` | `password123` | `http://localhost:8000/pelanggan/dashboard` |
