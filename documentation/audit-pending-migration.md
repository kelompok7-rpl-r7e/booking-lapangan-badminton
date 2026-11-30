# AUDIT PENDING MIGRATION: `2026_11_27_000003_add_is_active_to_users_table`

**Tanggal Audit**: 2026-11-30  
**Status**: AUDIT SAJA — Tidak ada perubahan database, tidak ada penghapusan file, dan tidak ada eksekusi migration.

---

## 1. Isi File Migration Target

**Lokasi**: `application/database/migrations/2026_11_27_000003_add_is_active_to_users_table.php`

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_active')->default(true)->after('remember_token')
              ->comment('Admin dapat menonaktifkan akun (SRS FR-14)');
        $table->string('phone', 20)->nullable()->after('email')
              ->comment('Nomor telepon pengguna');
        $table->string('avatar')->nullable()->after('phone')
              ->comment('Path foto profil');
        $table->enum('role', ['admin', 'pengelola', 'pelanggan'])->default('pelanggan')->after('avatar');
    });
}
```

> **Catatan**: Migration ini **tidak memiliki guard** `Schema::hasColumn()` untuk mengecek apakah kolom sudah ada sebelum menjalankan `ALTER TABLE ADD COLUMN`.

---

## 2. Struktur Tabel `users` yang Sedang Digunakan (Pasca-M1)

Hasil `DESCRIBE users;` saat ini di database `booking_lapangan`:

| Field | Type | Null | Key | Default |
|---|---|---|---|---|
| `id` | `bigint(20) unsigned` | NO | PRI | NULL |
| `nama` | `varchar(255)` | NO | | NULL |
| `email` | `varchar(255)` | NO | UNI | NULL |
| `email_verified_at` | `timestamp` | YES | | NULL |
| `password` | `varchar(255)` | NO | | NULL |
| `role` | `enum('admin','pengelola','pelanggan')` | NO | | `pelanggan` |
| `no_telepon` | `varchar(255)` | YES | | NULL |
| `remember_token` | `varchar(100)` | YES | | NULL |
| `is_active` | `tinyint(1)` | NO | | `1` |
| `created_at` | `timestamp` | YES | | NULL |
| `updated_at` | `timestamp` | YES | | NULL |

---

## 3. Pemeriksaan Ketersediaan Kolom `is_active`

- Kolom `is_active` (`tinyint(1) NOT NULL DEFAULT 1`) **SUDAH TERSEDIA** di tabel `users`.
- Kolom `role` (`enum('admin','pengelola','pelanggan') NOT NULL DEFAULT 'pelanggan'`) **SUDAH TERSEDIA**.
- Kolom `phone` **SUDAH TERSEDIA** dan telah direkonsiliasi menjadi `no_telepon` melalui Migration M1 (`2026_11_30_000001_reconcile_users_table`).
- Kolom `avatar` sebelumnya ada, namun **sudah resmi dihapus** pada Migration M1 karena tidak dibutuhkan di ERD 09, SRS, maupun UI.

---

## 4. Perbandingan dengan ERD 09 dan Rancangan Database Final

Berdasarkan `documentation/09_ERD.md` dan `documentation/08_RANCANGAN_DATABASE.md`:

| Kolom Target ERD 09 | Status di DB Saat Ini | Status di Migration `2026_11_27_000003` |
|---|---|---|
| `id` | ✅ Ada | - |
| `nama` | ✅ Ada | - |
| `email` | ✅ Ada | - |
| `password` | ✅ Ada | - |
| `role` | ✅ Ada | Mencoba menambah `role` lagi (duplikat!) |
| `no_telepon` | ✅ Ada | Mencoba menambah `phone` lagi (tidak sesuai ERD 09!) |
| `is_active` | ✅ Ada | Mencoba menambah `is_active` lagi (duplikat!) |
| *(tidak ada)* | ✅ Dihapus di M1 | Mencoba menambah `avatar` lagi (bertentangan dengan M1 & ERD 09!) |

---

## 5. Apakah Migration Ini Masih Diperlukan?

**TIDAK DIPERLUKAN.**

Alasan:
1. Seluruh kolom yang dibutuhkan dari migration tersebut (`is_active`, `role`, dan `no_telepon` hasil rename `phone`) **sudah ada** di tabel `users`.
2. Jika dijalankan pada database saat ini (`php artisan migrate`), migration ini akan **GAGAL** dengan error SQL `Duplicate column name 'is_active'` / `'role'` (sebelumnya juga tercatat pernah memicu `Duplicate column name 'phone'`).
3. Migration ini mencoba menambahkan kembali kolom `phone` (yang sudah di-rename ke `no_telepon` di M1) dan `avatar` (yang sudah dihapus di M1).

---

## 6. Pemeriksaan Kemungkinan Duplikasi dengan `is_aktif` atau Status Lainnya

- **`is_active` (tabel `users`)** vs **`is_aktif` (tabel `lapangans`)**:
  - Tidak ada duplikasi antar tabel karena berada pada entitas berbeda:
    - `users.is_active` → status aktif/nonaktif akun pengguna (SRS FR-14, Figma Hal 10).
    - `lapangans.is_aktif` → status aktif/nonaktif unit lapangan di sistem (ERD 09).
- **Di dalam tabel `users` sendiri**:
  - Jika migration `2026_11_27_000003` dijalankan tanpa guard, akan terjadi bentrokan langsung pada kolom `is_active` dan `role` (duplikat nama kolom yang sama), serta penambahan kolom `phone` (duplikat fungsional dengan `no_telepon`).

---

## 7. Rekomendasi Penanganan yang Aman

Karena file ini tidak boleh dihapus atau dijalankan begitu saja sebelum disetujui, berikut **2 opsi penanganan aman**:

### Opsi A (Direkomendasikan): Jadikan File Migration Idempoten / No-Op Guard + Catat atau Tandai Selesai
Tambahkan guard `Schema::hasColumn()` (dan cek `no_telepon`) di `2026_11_27_000003_add_is_active_to_users_table.php`:
- Jika kolom sudah ada (atau `no_telepon` sudah ada), tidak melakukan `ALTER TABLE`.
- Dengan cara ini, jika suatu saat menjalankan `php artisan migrate` secara penuh:
  - Pada **database lama**, migration langsung selesai tanpa error dan tercatat di tabel `migrations`.
  - Pada **database baru**, `M1` (`2026_11_30_000001_reconcile_users_table`) sudah menangani pembuatan/rekonsiliasi `users`.

### Opsi B: Hapus File Migration Lama (Setelah Persetujuan)
- Menghapus file `2026_11_27_000003_add_is_active_to_users_table.php` karena sudah digantikan sepenuhnya oleh `2026_11_30_000001_reconcile_users_table.php` (M1) dan belum pernah tercatat `Ran` di tabel `migrations`.
- Risiko rendah, namun jika ingin menyimpan histori file, **Opsi A lebih aman**.

---

## 8. Dampak Jika Tetap Dijalankan Apa Adanya (Tanpa Penanganan)

- `php artisan migrate` akan **crash** dengan `SQLSTATE[42S21]: Column already exists: 1060 Duplicate column name 'is_active'`.
- Menghambat eksekusi perintah `php artisan migrate` standar di masa depan.
