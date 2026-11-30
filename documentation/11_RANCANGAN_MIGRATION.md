# RANCANGAN SPESIFIKASI MIGRATION LARAVEL
**Aplikasi Booking Lapangan Olahraga Badminton Berbasis Web**
**Dokumen: `documentation/11_RANCANGAN_MIGRATION.md`**

---

## 1. Konsep dan Prinsip Perancangan Migration
Dokumen ini merupakan **cetak biru spesifikasi teknis (*technical blueprint*)** skema migrasi database Laravel untuk tahap perancangan database (Tahap 6 Roadmap RPL). Sesuai aturan rekayasa perangkat lunak, berkas migrasi fisik pada direktori aplikasi Laravel baru akan diinisiasi dan dieksekusi setelah seluruh dokumen perancangan arsitektur dan database ini disetujui.

Skema dirancang memenuhi seluruh kebutuhan fungsional (FR-1 s/d FR-17), kebutuhan non-fungsional (NFR-01 s/d NFR-15), aturan bisnis (NFR-16 s/d NFR-19), serta model entitas Class Diagram UML dan 12 layar desain Figma.

---

## 2. Urutan Eksekusi Migration (Migration Order)
Untuk menjaga integritas referensial dan mencegah kegagalan Foreign Key constraint, urutan pembuatan tabel ditetapkan sebagai berikut:
1. `2026_11_24_000001_create_users_table.php` (Tabel Induk Akun Pengguna)
2. `2026_11_24_000002_create_lapangans_table.php` (Tabel Induk Unit Lapangan)
3. `2026_11_24_000003_create_bookings_table.php` (Tabel Transaksi Reservasi Slot)
4. `2026_11_24_000004_create_pembayarans_table.php` (Tabel Transaksi Pembayaran)
5. `2026_11_24_000005_create_notifikasis_table.php` (Tabel Histori Notifikasi In-App)

---

## 3. Spesifikasi Rinci Skema Blueprint Migration

### 3.1 Migration 1: Tabel `users`
- **Tujuan**: Mengakomodasi otentikasi login multi-role (Pelanggan, Pengelola, Admin).
- **Aturan Terkait**: FR-1, FR-2, FR-3, NFR-07 (Hash Bcrypt), NFR-08 (RBAC).

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama', 100);
            $table->string('email', 150)->unique();
            $table->string('password', 255); // Bcrypt hash (NFR-07)
            $table->enum('role', ['pelanggan', 'pengelola', 'admin'])->default('pelanggan'); // RBAC (NFR-08)
            $table->string('no_telepon', 20)->nullable();
            $table->boolean('is_active')->default(true); // Fitur nonaktifkan Admin (Figma Hal 10)
            $table->rememberToken();
            $table->timestamps();

            // Indeks Performa
            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
```

---

### 3.2 Migration 2: Tabel `lapangans`
- **Tujuan**: Mengakomodasi pengelolaan unit lapangan, jadwal operasional, dan tarif sewa per jam.
- **Aturan Terkait**: FR-4 s/d FR-7, NFR-17 (Pengelola hanya mengelola miliknya sendiri), Figma Hal 3 & 7.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lapangans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_pengelola');
            $table->string('nama_lapangan', 100); // Misal: "Lapangan A"
            $table->string('tipe_lantai', 50)->default('Karpet vinyl'); // Figma Hal 3
            $table->boolean('is_indoor')->default(true); // Figma Hal 3
            $table->decimal('harga_sewa', 12, 2); // Tarif sewa per jam (misal: 60000.00)
            $table->time('jam_buka')->default('08:00:00'); // Batas awal operasional
            $table->time('jam_tutup')->default('23:00:00'); // Batas akhir operasional
            $table->string('hari_operasional', 50)->default('Setiap hari'); // Figma Hal 7
            $table->string('foto_lapangan', 255)->nullable(); // URL / Storage path gambar
            $table->text('deskripsi')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();

            // Relasi Integritas Data (NFR-17)
            $table->foreign('id_pengelola')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');

            // Indeks Pencarian Cepat
            $table->index(['id_pengelola', 'is_aktif']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lapangans');
    }
};
```

---

### 3.3 Migration 3: Tabel `bookings`
- **Tujuan**: Mengakomodasi reservasi slot jadwal lapangan badminton tanpa tabrakan (*anti-double booking*).
- **Aturan Terkait**: FR-9, FR-10, FR-11 (Anti-Double Booking), NFR-16 (Batal min 2 jam), NFR-19 (Auto-Expiry 15 Menit), Figma Hal 3, 5, 12.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kode_booking', 20)->unique(); // Kode tiket #0001 (Figma Hal 12)
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_lapangan');
            $table->date('tanggal'); // Tanggal pemakaian (Figma Hal 3)
            $table->time('jam_mulai'); // Waktu mulai (misal: 18:00:00)
            $table->time('jam_selesai'); // Waktu selesai (misal: 20:00:00)
            $table->unsignedInteger('total_durasi')->default(1); // Durasi sewa (jam)
            $table->decimal('total_harga', 12, 2); // Kalkulasi tarif x jam (misal: 120000.00)
            $table->enum('status', [
                'Pending',      // Menunggu pelunasan (timer 15m)
                'Expired',      // Lewat batas 15m belum bayar (NFR-19)
                'Confirmed',    // Pembayaran sukses / disetujui
                'Cancelled',    // Dibatalkan (min 2 jam / bukti ditolak)
                'Completed'     // Sesi bermain telah selesai
            ])->default('Pending');
            $table->timestamp('batas_bayar'); // NOW() + 15 Menit (NFR-19)
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Integritas Relasional
            $table->foreign('id_pelanggan')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');

            $table->foreign('id_lapangan')
                  ->references('id')
                  ->on('lapangans')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');

            // Komposit Indeks Kritis: Anti-Double Booking Engine (FR-11)
            $table->index(['id_lapangan', 'tanggal', 'jam_mulai', 'jam_selesai', 'status'], 'idx_anti_double_booking');

            // Indeks Scheduler Auto-Expiry 15 Menit (NFR-19)
            $table->index(['status', 'batas_bayar'], 'idx_auto_expiry_check');

            // Indeks Riwayat Pelanggan (Figma Hal 5)
            $table->index(['id_pelanggan', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
```

---

### 3.4 Migration 4: Tabel `pembayarans`
- **Tujuan**: Mengakomodasi transaksi pembayaran otomatis gateway (Midtrans) dan transfer manual beserta verifikasi pengelola.
- **Aturan Terkait**: FR-8, FR-12, FR-13, FR-14, NFR-02 (Upload $\le 5$ detik), Bab 6 (JPG, PNG, PDF maks 5MB), Figma Hal 4 & 8.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_booking')->unique(); // Relasi 1-to-1 ke Booking
            $table->enum('metode', ['Virtual Account', 'E-Wallet', 'Transfer Manual']); // Figma Hal 4
            $table->decimal('jumlah', 12, 2); // Nominal yang harus dibayar
            $table->enum('status', [
                'Pending',              // Belum diproses
                'Menunggu Verifikasi', // Bukti transfer diunggah (Figma Hal 8)
                'Terverifikasi',       // Disetujui pengelola / webhook sukses
                'Ditolak',             // Ditolak pengelola
                'Expired'              // Waktu habis
            ])->default('Pending');
            $table->string('bukti_bayar', 255)->nullable(); // Path file JPG, PNG, PDF maks 5MB
            $table->string('gateway_order_id', 100)->nullable(); // ID Order Midtrans
            $table->string('snap_token', 255)->nullable(); // Token popup Midtrans Snap
            $table->json('gateway_response')->nullable(); // Respon mentah webhook
            $table->timestamp('waktu_bayar')->nullable(); // Waktu user transfer/upload
            $table->unsignedBigInteger('diverifikasi_oleh')->nullable(); // User Pengelola yang verifikasi
            $table->text('catatan_verifikasi')->nullable(); // Alasan jika ditolak
            $table->timestamps();

            // Integritas Relasional
            $table->foreign('id_booking')
                  ->references('id')
                  ->on('bookings')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('diverifikasi_oleh')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            // Indeks Status Verifikasi Pengelola (Figma Hal 8)
            $table->index(['metode', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
```

---

### 3.5 Migration 5: Tabel `notifikasis`
- **Tujuan**: Mengakomodasi riwayat pemberitahuan aktivitas akun dan status tiket booking pengguna (*In-App Notification Center*).
- **Aturan Terkait**: FR-17, Use Case Notifikasi, Figma Hal 6.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_user'); // Penerima notifikasi
            $table->unsignedBigInteger('id_booking')->nullable(); // Tiket terkait
            $table->string('judul', 150); // Judul: "Menunggu pembayaran", "Booking dikonfirmasi"
            $table->text('pesan'); // Pesan rinci notifikasi (Figma Hal 6)
            $table->string('tipe_status', 50); // Pending, Confirmed, Completed, Cancelled
            $table->boolean('is_read')->default(false); // Tombol "Tandai dibaca"
            $table->timestamps();

            // Integritas Relasional
            $table->foreign('id_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('id_booking')
                  ->references('id')
                  ->on('bookings')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            // Indeks Unread Notifikasi
            $table->index(['id_user', 'is_read', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasis');
    }
};
```

---

## 4. Rencana Data Seeder Awal (Initial Seeder Strategy)
Untuk memfasilitasi pengujian otomatis dan validasi RBAC, saat tahap konstruksi kode dimulai, disiapkan 3 seeder awal:
1. **`UserSeeder`**:
   - Akun Admin: `admin@email.com` (Role: `admin`)
   - Akun Pengelola: `pengelola@email.com` / `Rafi@email.com` (Role: `pengelola`)
   - Akun Pelanggan: `pelanggan@email.com` / `Rangga@email.com` (Role: `pelanggan`)
2. **`LapanganSeeder`**:
   - `Lapangan A` (Karpet vinyl, Indoor, Rp60.000/jam, 08:00–23:00)
   - `Lapangan B` (Karpet vinyl, Indoor, Rp60.000/jam, 08:00–23:00)
   - `Lapangan C` (Karpet vinyl, Indoor, Rp50.000/jam, 16:00–23:00)
3. **`BookingSeeder`**:
   - Data pengujian sesuai *Object Diagram* (Tiket `b1` Confirmed dan Tiket `b2` Pending).
