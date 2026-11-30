# PERANCANGAN ARSITEKTUR SOFTWARE
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen: `documentation/07_ARSITEKTUR_SOFTWARE.md`**

---

## 1. Pendekatan Arsitektur Sistem Berdasarkan SRS
Berdasarkan dokumen *Software Requirements Specification* (SRS Bab 2.1, 2.4, 2.5) dan Deployment Diagram UML, sistem dirancang sebagai aplikasi web berbasis arsitektur **Model-View-Controller (MVC)** yang modular, aman, dan terukur (*scalable*).

Aplikasi mengadopsi pola arsitektur berlapis (*Layered Architecture*) yang memisahkan tanggung jawab (*Separation of Concerns*) menjadi 5 lapisan utama:
1. **Presentation Layer (View)**: Bertanggung jawab merender antarmuka pengguna responsif (HTML5, CSS Tailwind, JavaScript) persis mengacu pada 12 halaman desain Figma.
2. **Application / Controller Layer**: Bertanggung jawab menerima request HTTP/HTTPS, memvalidasi input (*Form Request Validation*), dan mengarahkan alur kerja.
3. **Domain & Business Logic Layer (Services & Repositories)**: Bertanggung jawab mengeksekusi aturan bisnis (*business rules*) seperti mesin anti-*double booking*, kalkulasi multi-slot jam sewa, logika timer auto-expiry 15 menit, dan aturan batas pembatalan/reschedule minimal 2 jam.
4. **Data Access / Persistence Layer (Model - Eloquent ORM)**: Bertanggung jawab atas abstraksi data relasional, relasi antar entitas, enkripsi atribut sensitif, dan query ke basis data.
5. **Database & External Services Layer**: RDBMS MySQL / PostgreSQL, Payment Gateway Midtrans/Xendit (REST API + Webhook), Local File Storage (bukti bayar), dan Layanan Notifikasi (In-App & Mailer/WhatsApp).

---

## 2. Pemilihan Framework Backend: Laravel
Framework yang digunakan adalah **Laravel (PHP 8.2+)** dengan pertimbangan teknis:
- **Kesesuaian Standar SRS & Deployment Diagram**: SRS Bab 2.4 dan Deployment Diagram secara eksplisit menetapkan opsi utama arsitektur Laravel (PHP).
- **Arsitektur MVC Modular (NFR-13)**: Laravel secara bawaan memisahkan komponen Model, View, Controller, Middleware, dan Service.
- **Dukungan Keamanan Tingkat Tinggi (NFR-07, NFR-08, NFR-10)**:
  - Otentikasi kata sandi otomatis menggunakan algoritma hashing **bcrypt** atau **Argon2**.
  - Proteksi bawaan terhadap serangan **CSRF (Cross-Site Request Forgery)**, **XSS (Cross-Site Scripting)**, dan **SQL Injection** via *PDO prepared statements*.
  - Middleware bawaan untuk *Session Timeout* 30 menit (NFR-09) dan *Force HTTPS* (NFR-10).
- **Mekanisme Transaksi ACID & Locking (FR-11, NFR-05)**: Laravel Database Query Builder mendukung *Pessimistic Locking* (`lockForUpdate()`) dan *Atomic Database Transactions* (`DB::transaction()`) untuk mencegah insiden *double booking*.
- **Task Scheduling Terintegrasi (NFR-19)**: Laravel Scheduler memfasilitasi eksekusi background cron job per menit untuk membatalkan booking berstatus `Pending` yang melewati batas waktu 15 menit menjadi `Expired`.

---

## 3. Pemisahan Model, View, Controller (MVC)

```
       +-----------------------------------------------------------+
       |                  CLIENT / WEB BROWSER                     |
       +-----------------------------------------------------------+
                                     │  ▲
                     HTTP Request (HTTPS)│  │ Response HTML / JSON
                                     ▼  │
       +───────────────────────────────────────────────────────────+
       |                 ROUTING & MIDDLEWARE LAYER                |
       |  - Web Routes (web.php) / API Routes (api.php)             |
       |  - RoleMiddleware (pelanggan, pengelola, admin)           |
       |  - SessionTimeoutMiddleware (30 menit inaktivitas)        |
       +───────────────────────────────────────────────────────────+
                                     │
                                     ▼
       +───────────────────────────────────────────────────────────+
       |                      CONTROLLER LAYER                     |
       |  - AuthController        - BookingController              |
       |  - LapanganController    - PaymentController              |
       |  - NotificationController- ReportController               |
       +───────────────────────────────────────────────────────────+
                 │                                     ▲
                 ▼                                     │
       +─────────────────────────+           +─────────────────────+
       |   SERVICE & LOGIC LAYER |           |     VIEW LAYER      |
       | - BookingLockService    |           | - Blade Templates   |
       | - PaymentGatewayService |           | - Tailwind CSS UI   |
       | - AutoExpiryService     |           | - Vanilla JS / DOM  |
       +─────────────────────────+           +─────────────────────+
                 │                                     ▲
                 ▼                                     │
       +───────────────────────────────────────────────────────────+
       |                    MODEL & ORM LAYER                      |
       |  - User Model            - Lapangan Model                 |
       |  - Booking Model         - Pembayaran Model               |
       |  - Notifikasi Model                                       |
       +───────────────────────────────────────────────────────────+
                                     │  ▲
                              SQL Queries │  │ Result Set
                                     ▼  │
       +───────────────────────────────────────────────────────────+
       |                 DATABASE & FILE STORAGE                   |
       |  - MySQL / PostgreSQL Database Server                     |
       |  - Public Storage (/storage/app/public/bukti_bayar/)      |
       +───────────────────────────────────────────────────────────+
```

### 3.1 Komponen Model (Domain & Data)
- **`User`**: Mengelola otentikasi, enkripsi password, dan relasi peran (Pelanggan, Pengelola, Admin).
- **`Lapangan`**: Mengelola data fisik lapangan badminton, tarif per jam, jam operasional, spesifikasi lantai (*karpet vinyl*), dan foto.
- **`Booking`**: Mengelola status daur hidup pemesanan (`Pending`, `Expired`, `Confirmed`, `Cancelled`, `Completed`), rentang waktu sewa (`jam_mulai`, `jam_selesai`), dan timer 15 menit.
- **`Pembayaran`**: Mengelola data transaksi finansial (metode pembayaran, nominal, token gateway, file bukti transfer manual, status verifikasi).
- **`Notifikasi`**: Mengelola riwayat notifikasi in-app untuk pengguna (judul, pesan, tipe status, status terbaca `is_read`).

### 3.2 Komponen View (Presentasi Antarmuka)
- Dibangun menggunakan **Laravel Blade Templating Engine** dipadukan dengan **Tailwind CSS** untuk menghasilkan antarmuka presisi tinggi sesuai warna, tipografi, dan tata letak Figma:
  - *Layout Umum*: `layouts/app.blade.php`, `layouts/auth.blade.php`, `layouts/admin.blade.php`, `layouts/pengelola.blade.php`.
  - *Views Pelanggan*:
    - `auth/login.blade.php` (Figma Hal 1)
    - `auth/register.blade.php` (Figma Hal 2)
    - `pelanggan/jadwal.blade.php` (Figma Hal 3 - Date picker, Lapangan Card, Slot Jam)
    - `pelanggan/pembayaran.blade.php` (Figma Hal 4 - Multi-payment & Countdown Timer)
    - `pelanggan/riwayat.blade.php` (Figma Hal 5 - Filter Semua, Aktif, Selesai)
    - `pelanggan/notifikasi.blade.php` (Figma Hal 6 - Kartu Notifikasi & Tandai Dibaca)
  - *Views Pengelola*:
    - `pengelola/lapangan/index.blade.php` (Figma Hal 7)
    - `pengelola/verifikasi/index.blade.php` (Figma Hal 8)
    - `pengelola/laporan/index.blade.php` (Figma Hal 9 - Metrik & Chart)
  - *Views Admin*:
    - `admin/pengguna/index.blade.php` (Figma Hal 10)
    - `admin/lapangan/index.blade.php` (Figma Hal 11)
    - `admin/transaksi/index.blade.php` (Figma Hal 12)

### 3.3 Komponen Controller (Orkestrator Alur)
- **`AuthController`**: Menangani registrasi pelanggan, otentikasi login multi-role, logout, dan pengalihan rute dashboard.
- **`Pelanggan/BookingController`**: Menampilkan ketersediaan slot real-time, validasi multi-slot, mengunci slot jadwal, dan membatalkan/reschedule booking.
- **`Pelanggan/PaymentController`**: Membuat transaksi pembayaran gateway, mengunggah file bukti transfer, dan menampilkan halaman invoice/countdown.
- **`Pengelola/CourtController`**: Menangani CRUD lapangan milik pengelola dan pengaturan jam/harga operasional.
- **`Pengelola/VerificationController`**: Memeriksa berkas bukti transfer dan mengeksekusi aksi *Setujui* atau *Tolak*.
- **`Pengelola/ReportController`**: Menghasilkan metrik pendapatan, tingkat okupansi slot, dan data grafik booking harian/bulanan.
- **`Admin/UserController`**: Menangani manajemen akun (pencarian, tambah, edit, nonaktifkan).
- **`Admin/CourtController`**: Memantau dan mengelola seluruh lapangan dari semua mitra pengelola.
- **`Admin/TransactionController`**: Memantau dan menyaring seluruh histori transaksi pemesanan global.
- **`Webhook/PaymentWebhookController`**: Menangani callback asynchronous dari Payment Gateway (Midtrans/Xendit) untuk otomatisasi pembaruan status `Confirmed`.

---

## 4. Alur Komunikasi Frontend, Backend, dan Database

### 4.1 Alur Reservasi Slot Real-Time & Pencegahan Double Booking
```
Pelanggan (Browser)       BookingController        BookingLockService       Database (MySQL)
       │                         │                        │                        │
       │─── 1. Klik Slot Jam ───>│                        │                        │
       │    (18.00 - 20.00)      │                        │                        │
       │                         │── 2. Cek Ketersediaan ─>│                        │
       │                         │                         │── 3. SELECT FOR UPDATE ─>│
       │                         │                         │      WHERE court & time│
       │                         │                         │<── 4. Slot Kosong? ────│
       │                         │<── 5. Siap di-lock ─────│                        │
       │                         │                        │                        │
       │                         │── 6. DB::transaction() ─────────────────────────>│
       │                         │      INSERT INTO bookings (status: 'Pending',    │
       │                         │      batas_bayar: NOW() + 15 menit)              │
       │<── 7. Redirect ke ──────│                                                  │
       │    Halaman Bayar        │                                                  │
```

### 4.2 Alur Pembayaran Digital (Payment Gateway Webhook)
```
Pelanggan               Payment Gateway               PaymentWebhookController        Database
    │                          │                                  │                      │
    │── 1. Bayar via VA/QRIS ─>│                                  │                      │
    │                          │── 2. HTTP POST (Webhook Callback) ─>│                      │
    │                          │      {order_id, status: 'settlement'}│                      │
    │                          │                                  │── 3. UPDATE status ──>│
    │                          │                                  │   'Confirmed'        │
    │                          │                                  │── 4. Insert Notif ───>│
    │                          │<── 5. Response 200 OK ───────────│                      │
```

### 4.3 Alur Pembayaran Transfer Manual & Verifikasi Pengelola
```
Pelanggan                    PaymentController          Pengelola (Dashboard)         Database
    │                                │                           │                        │
    │── 1. Upload Bukti Transfer ───>│                           │                        │
    │      (JPG/PNG/PDF <= 5MB)      │── 2. Validasi & Simpan ───────────────────────────>│
    │                                │      ke /storage/bukti/   │                        │
    │<── 3. Status "Menunggu Verif" ─│                           │                        │
    │                                                            │── 4. Buka Verifikasi ─>│
    │                                                            │<── 5. Render Preview ──│
    │                                                            │                        │
    │                                                            │── 6. Klik "Setujui" ──>│
    │                                                            │      UPDATE status     │
    │                                                            │      'Confirmed'       │
```

---

## 5. Perancangan Autentikasi dan Otorisasi (RBAC 3 Peran)

Sistem menerapkan kontrol akses berbasis peran (*Role-Based Access Control* - NFR-08) dengan 3 peran pengguna:
1. **`pelanggan`**: Hak akses terbatas pada modul pencarian, booking, pembayaran, riwayat transaksi, dan notifikasi miliknya sendiri.
2. **`pengelola`**: Hak akses dashboard pengelola untuk mengelola lapangan miliknya sendiri (NFR-17), verifikasi pembayaran, dan laporan pendapatan.
3. **`admin`**: Hak akses penuh (*super administrator* - NFR-18) untuk mengelola seluruh akun pengguna, semua lapangan, dan memantau seluruh transaksi sistem.

### 5.1 Mekanisme Autentikasi & Keamanan Sesi
- **Password Hashing**: Menggunakan fungsi bawaan Laravel `Hash::make()` berbasis **bcrypt / argon2id** dengan cost factor standar (NFR-07).
- **Session Timeout (NFR-09)**: Dikonfigurasi pada `config/session.php` dengan `lifetime => 30` menit. Jika pengguna tidak aktif selama 30 menit, sesi kedaluwarsa dan pengguna otomatis logout.
- **Enkripsi Komunikasi Data (NFR-10)**: Seluruh rute diproteksi middleware `ForceHttps` yang me-redirect seluruh trafik HTTP ke **HTTPS (SSL/TLS)**.

### 5.2 Rincian Hak Akses Middleware (Route Guards)
| Prefix Rute | Middleware Guard | Akses Pelanggan | Akses Pengelola | Akses Admin Sistem |
| :--- | :--- | :---: | :---: | :---: |
| `/auth/*` (Login, Register, Logout) | `guest` / `auth` | Ya | Ya | Ya |
| `/pelanggan/*` (Jadwal, Booking, Bayar, Riwayat) | `auth`, `role:pelanggan` | **Diizinkan** | Ditolak (403) | Ditolak (403) |
| `/pengelola/*` (Lapangan, Verifikasi, Laporan) | `auth`, `role:pengelola` | Ditolak (403) | **Diizinkan** | Ditolak (403) |
| `/admin/*` (Kelola User, Semua Lapangan, Transaksi) | `auth`, `role:admin` | Ditolak (403) | Ditolak (403) | **Diizinkan (Full)** |

---

## 6. Perancangan Modul Aplikasi Terintegrasi

1. **Modul Autentikasi & Pengguna**: Mengelola siklus registrasi pelanggan, otentikasi masuk/keluar, proteksi brute-force login throttling (maksimal 5 percobaan gagal), dan kontrol akun pengguna oleh admin.
2. **Modul Pengelolaan Lapangan**: Mengakomodasi CRUD lapangan mitra pengelola (dengan isolasi tenant `id_pengelola`), konfigurasi jam operasional harian, tarif sewa per jam, serta audit lapangan oleh admin.
3. **Modul Reservasi (Booking Engine)**: Menyediakan visualisasi grid slot interaktif, pencegahan double-booking berbasis transaksi atomik, validasi multi-slot jam bersambung, dan pencatatan batas bayar 15 menit.
4. **Modul Pembayaran Ganda & Auto-Expiry**: Integrasi API Payment Gateway (VA & E-Wallet), modul upload berkas bukti transfer manual dengan validasi MIME-type (JPG, PNG, PDF maks 5MB), modul verifikasi mitra, dan Laravel scheduler background worker pembatalan otomatis booking kedaluwarsa (`Expired`).
5. **Modul Notifikasi Terintegrasi**: Mengirimkan pembaruan status pemesanan ke tabel notifikasi pengguna (*In-App Notification*), serta memicu notifikasi email/WhatsApp asinkron (opsional).
6. **Modul Laporan & Analitik**: Agregasi data transaksi harian dan bulanan, perhitungan omset venue, okupansi slot lapangan, dan penyajian data statistik visual (grafik batang).

---

## 7. Struktur Folder Aplikasi Laravel yang Disesuaikan

```
c:\ApkLapangan\
├── app\
│   ├── Console\
│   │   └── Commands\
│   │       └── CancelExpiredBookings.php      <-- Scheduler auto-expiry 15 menit (NFR-19)
│   ├── Http\
│   │   ├── Controllers\
│   │   │   ├── AuthController.php             <-- Login, Register, Logout
│   │   │   ├── Pelanggan\
│   │   │   │   ├── BookingController.php      <-- Jadwal, Reservasi, Batal, Reschedule
│   │   │   │   ├── PaymentController.php      <-- Checkout VA/E-Wallet & Upload Manual
│   │   │   │   ├── HistoryController.php      <-- Riwayat Booking Pelanggan
│   │   │   │   └── NotificationController.php <-- Pusat Notifikasi In-App
│   │   │   ├── Pengelola\
│   │   │   │   ├── CourtController.php        <-- CRUD Lapangan & Tarif Operasional
│   │   │   │   ├── VerificationController.php <-- Verifikasi Bukti Bayar Manual
│   │   │   │   └── ReportController.php       <-- Laporan Keuangan & Okupansi
│   │   │   ├── Admin\
│   │   │   │   ├── UserController.php         <-- Kelola Seluruh Pengguna
│   │   │   │   ├── CourtMonitorController.php <-- Kelola Semua Lapangan Lintas Venue
│   │   │   │   └── TransactionController.php  <-- Monitoring Seluruh Transaksi Global
│   │   │   └── Webhook\
│   │   │       └── PaymentWebhookController.php<-- Callback Payment Gateway
│   │   ├── Middleware\
│   │   │   ├── RoleMiddleware.php             <-- RBAC Guard (NFR-08)
│   │   │   └── ForceHttpsMiddleware.php       <-- Enkripsi SSL/TLS (NFR-10)
│   │   └── Requests\
│   │       ├── BookingStoreRequest.php        <-- Validasi Form Booking & Slot Jam
│   │       ├── PaymentUploadRequest.php       <-- Validasi File Bukti Bayar (JPG/PNG/PDF <= 5MB)
│   │       └── CourtStoreRequest.php          <-- Validasi Input Lapangan
│   ├── Models\
│   │   ├── User.php                           <-- Model Pengguna & Role
│   │   ├── Lapangan.php                       <-- Model Lapangan Badminton
│   │   ├── Booking.php                        <-- Model Reservasi & Status
│   │   ├── Pembayaran.php                     <-- Model Transaksi Pembayaran
│   │   └── Notifikasi.php                     <-- Model Riwayat Notifikasi
│   └── Services\
│       ├── BookingService.php                 <-- Logika Anti-Double Booking & Lock
│       ├── PaymentGatewayService.php          <-- Integrasi API Midtrans/Xendit
│       └── NotificationService.php            <-- Pengiriman Notifikasi In-App & Email
├── config\
│   ├── session.php                            <-- Lifetime 30 menit (NFR-09)
│   └── services.php                           <-- Kredensial Payment Gateway & Mailer
├── database\
│   ├── migrations\                            <-- Skema 5 Tabel Utama
│   └── seeders\                               <-- Data Awal Admin, Pengelola, Pelanggan
├── resources\
│   └── views\
│       ├── layouts\                           <-- Template Induk Blade
│       ├── auth\                              <-- Figma Hal 1 & 2
│       ├── pelanggan\                         <-- Figma Hal 3, 4, 5, 6
│       ├── pengelola\                         <-- Figma Hal 7, 8, 9
│       └── admin\                             <-- Figma Hal 10, 11, 12
├── routes\
│   ├── web.php                                <-- Rute Antarmuka Web MVC
│   └── api.php                                <-- Rute Endpoint Webhook Gateway
└── storage\
    └── app\
        └── public\
            └── bukti_pembayaran\              <-- Penyimpanan Bukti Transfer Manual
```

---

## 8. Diagram Arsitektur Sistem

```mermaid
flowchart TD
    subgraph ClientTier ["1. Presentation Layer (Client Tier)"]
        UserDevice["Perangkat Pengguna\n(PC / Laptop / Smartphone)"]
        Browser["Modern Web Browser\n(Chrome, Firefox, Edge)"]
        UI_Views["Antarmuka Web Responsive\n(Laravel Blade + Tailwind CSS)\n- 12 Layar Sesuai Desain Figma"]
        UserDevice --> Browser
        Browser --> UI_Views
    end

    subgraph SecurityTier ["2. Security & Routing Layer"]
        HTTPS_Gate["HTTPS / SSL Gateway\n(NFR-10 Enkripsi)"]
        CSRF_Gate["CSRF & XSS Protection"]
        RBAC_Guard["RBAC Middleware\n- role:pelanggan\n- role:pengelola\n- role:admin\n(NFR-08)"]
        Session_Guard["Session Guard\n(30 Menit Timeout - NFR-09)"]
        UI_Views --> HTTPS_Gate
        HTTPS_Gate --> CSRF_Gate
        CSRF_Gate --> RBAC_Guard
        RBAC_Guard --> Session_Guard
    end

    subgraph AppTier ["3. Application Tier (Laravel MVC Engine)"]
        Controllers["Controllers Layer\n- AuthController\n- BookingController\n- PaymentController\n- CourtController\n- ReportController\n- AdminControllers"]
        
        subgraph BusinessLogic ["Domain & Business Services"]
            LockService["BookingLockService\n(Anti-Double Booking Engine)"]
            PaymentService["PaymentGatewayService\n(Midtrans / Xendit Client)"]
            ExpiryService["AutoExpiryService\n(15 Menit Timer Scheduler)"]
            NotifService["NotificationService\n(In-App & Email Observer)"]
        end

        Session_Guard --> Controllers
        Controllers --> LockService
        Controllers --> PaymentService
        Controllers --> ExpiryService
        Controllers --> NotifService
    end

    subgraph DataTier ["4. Persistence Tier (Eloquent ORM & Models)"]
        Models["Eloquent ORM Models\n- User Model (Bcrypt Hash)\n- Lapangan Model\n- Booking Model\n- Pembayaran Model\n- Notifikasi Model"]
        LockService --> Models
        PaymentService --> Models
        ExpiryService --> Models
        NotifService --> Models
    end

    subgraph InfrastructureTier ["5. Database & Storage Tier"]
        DB_Server[("RDBMS Database Server\n(MySQL / PostgreSQL)\n- Atomic Transactions\n- Daily Backup (NFR-04)")]
        FileStorage["Local / Cloud Storage\n(/public/bukti_pembayaran/)\n- Format: JPG, PNG, PDF\n- Maksimal: 5 MB"]
        Models --> DB_Server
        PaymentService --> FileStorage
    end

    subgraph ExternalTier ["6. External Systems Tier"]
        Midtrans["Payment Gateway\n(Midtrans / Xendit API)"]
        MailServer["Email Service\n(SMTP Mailer)"]
        WAServer["WhatsApp Gateway\n(Opsional API)"]
        PaymentService <-->|HTTPS REST API & Webhook| Midtrans
        NotifService -->|SMTP| MailServer
        NotifService -.->|REST API| WAServer
    end
```
