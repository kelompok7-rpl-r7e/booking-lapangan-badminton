<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migration 4: Pembuatan Tabel `pembayarans` + Backfill Data
 *
 * TUJUAN:
 * Membuat tabel pembayarans sesuai ERD 09, lalu memindahkan data payment
 * yang saat ini tersimpan di tabel bookings ke tabel ini.
 *
 * STRUKTUR TABEL:
 * - id                  BIGINT PK AUTO_INCREMENT
 * - id_booking          BIGINT UNIQUE FK → bookings(id) [relasi 1-to-1]
 * - metode              ENUM('Virtual Account','E-Wallet','Transfer Manual')
 * - jumlah              DECIMAL(12,2)
 * - status              ENUM('Pending','Menunggu Verifikasi','Terverifikasi','Ditolak','Expired')
 * - bukti_bayar         VARCHAR(255) NULLABLE
 * - gateway_order_id    VARCHAR(100) NULLABLE
 * - snap_token          VARCHAR(255) NULLABLE
 * - gateway_response    JSON NULLABLE
 * - waktu_bayar         TIMESTAMP NULLABLE
 * - diverifikasi_oleh   BIGINT FK → users(id) NULLABLE
 * - catatan_verifikasi  TEXT NULLABLE
 * - created_at, updated_at
 *
 * BACKFILL DATA (dari bookings ke pembayarans):
 * Konversi nilai payment_status lama → status pembayarans baru:
 *   'Lunas'               → 'Terverifikasi'
 *   'Belum Bayar'         → 'Pending'
 *   'Menunggu Verifikasi' → 'Menunggu Verifikasi'
 *   'Ditolak'             → 'Ditolak'
 *   'Batal'               → 'Expired'
 *   'Gagal'               → 'Expired'
 *
 * DATA AKTUAL YANG AKAN DI-BACKFILL (4 baris booking):
 *   BKG-20261110-001  → payment_status='Lunas'       → pembayarans.status='Terverifikasi'
 *   BKG-20261110-002  → payment_status='Belum Bayar' → pembayarans.status='Pending'
 *   BKG-TEST-MANUAL   → payment_status='Lunas'       → pembayarans.status='Terverifikasi'
 *   BKG-20261127-AOPIK→ payment_status='Lunas'       → pembayarans.status='Terverifikasi'
 *
 * CATATAN:
 * - Kolom payment_status, payment_method, payment_proof, paid_at di tabel bookings
 *   BELUM dihapus di migration ini. Akan dihapus di Migration 6 setelah pembayarans
 *   terbukti berjalan dengan benar.
 * - Metode default 'Transfer Manual' digunakan jika payment_method NULL atau tidak dikenali.
 * - Jumlah pembayaran diambil dari bookings.total_harga.
 *
 * REFERENSI: ERD 09, Rancangan Database 08, SRS FR-8, FR-12, FR-13, FR-14
 */
return new class extends Migration
{
    public function up(): void
    {
        // Buat tabel pembayarans jika belum ada
        if (!Schema::hasTable('pembayarans')) {
            Schema::create('pembayarans', function (Blueprint $table) {
                $table->bigIncrements('id');

                // Relasi 1-to-1 ke bookings
                $table->unsignedBigInteger('id_booking')->unique()
                      ->comment('Relasi one-to-one ke tiket booking');

                // Metode pembayaran
                $table->enum('metode', ['Virtual Account', 'E-Wallet', 'Transfer Manual'])
                      ->comment('Saluran pembayaran yang dipilih (Figma Hal 4)');

                // Nominal tagihan
                $table->decimal('jumlah', 12, 2)
                      ->comment('Nominal tagihan pembayaran');

                // Status verifikasi pembayaran
                $table->enum('status', [
                    'Pending',              // Belum diproses
                    'Menunggu Verifikasi',  // Bukti transfer diunggah
                    'Terverifikasi',        // Disetujui pengelola / webhook sukses
                    'Ditolak',              // Ditolak pengelola
                    'Expired',              // Waktu habis
                ])->default('Pending')
                  ->comment('Status verifikasi pembayaran (ERD 09)');

                // Bukti transfer manual
                $table->string('bukti_bayar', 255)->nullable()
                      ->comment('Path file bukti transfer JPG/PNG/PDF maks 5MB');

                // Kolom Payment Gateway (Midtrans/Xendit — untuk integrasi masa depan)
                $table->string('gateway_order_id', 100)->nullable()
                      ->comment('ID unik transaksi dari Payment Gateway');
                $table->string('snap_token', 255)->nullable()
                      ->comment('Token transaksi instan Midtrans Snap');
                $table->json('gateway_response')->nullable()
                      ->comment('Payload respon JSON mentah dari webhook gateway');

                // Waktu pembayaran
                $table->timestamp('waktu_bayar')->nullable()
                      ->comment('Waktu transfer / upload bukti dilakukan');

                // Verifikasi manual pengelola
                $table->unsignedBigInteger('diverifikasi_oleh')->nullable()
                      ->comment('ID pengelola yang memverifikasi (manual)');
                $table->text('catatan_verifikasi')->nullable()
                      ->comment('Alasan jika verifikasi ditolak pengelola');

                $table->timestamps();

                // === FOREIGN KEYS ===

                // FK ke bookings (ON DELETE CASCADE: pembayaran ikut terhapus jika booking dihapus)
                $table->foreign('id_booking')
                      ->references('id')
                      ->on('bookings')
                      ->onDelete('cascade')
                      ->onUpdate('cascade');

                // FK ke users (ON DELETE SET NULL: pengelola dihapus tidak menghapus record pembayaran)
                $table->foreign('diverifikasi_oleh')
                      ->references('id')
                      ->on('users')
                      ->onDelete('set null')
                      ->onUpdate('cascade');

                // === INDEKS PERFORMA ===
                $table->index(['metode', 'status'], 'idx_pembayaran_metode_status');
            });
        }

        // === BACKFILL DATA dari bookings ke pembayarans ===
        // Hanya untuk booking yang belum punya record pembayaran
        if (!Schema::hasTable('bookings')) {
            return;
        }

        $bookings = DB::table('bookings')
            ->whereNotIn('id', DB::table('pembayarans')->pluck('id_booking'))
            ->get();

        // Pemetaan konversi status lama → baru
        $statusMap = [
            'Lunas'               => 'Terverifikasi',
            'Belum Bayar'         => 'Pending',
            'Menunggu Verifikasi' => 'Menunggu Verifikasi',
            'Ditolak'             => 'Ditolak',
            'Batal'               => 'Expired',
            'Gagal'               => 'Expired',
        ];

        // Pemetaan konversi metode lama → baru
        $metodeMap = [
            'Transfer Bank'                       => 'Transfer Manual',
            'Transfer Bank (BCA)'                 => 'Transfer Manual',
            'Transfer Bank (Mandiri)'             => 'Transfer Manual',
            'QRIS'                                => 'E-Wallet',
            'QRIS Digital Payment (Instant)'      => 'E-Wallet',
            'Virtual Account'                     => 'Virtual Account',
            'E-Wallet'                            => 'E-Wallet',
            'Transfer Manual'                     => 'Transfer Manual',
        ];

        foreach ($bookings as $booking) {
            // Ambil kolom payment lama (nama kolom LAMA sebelum rename di M3,
            // setelah M3 dijalankan nama sudah berubah, tapi kolom payment_* masih ada)
            $paymentStatus = $booking->payment_status ?? 'Belum Bayar';
            $paymentMethod = $booking->payment_method ?? null;
            $paymentProof  = $booking->payment_proof  ?? null;
            $paidAt        = $booking->paid_at         ?? null;
            $totalHarga    = $booking->total_harga     ?? $booking->total_price ?? 0;

            // Konversi status
            $newStatus = $statusMap[$paymentStatus] ?? 'Pending';

            // Konversi metode (default Transfer Manual jika tidak dikenali / NULL)
            $newMetode = 'Transfer Manual';
            if ($paymentMethod && isset($metodeMap[$paymentMethod])) {
                $newMetode = $metodeMap[$paymentMethod];
            } elseif ($paymentMethod) {
                // Heuristik: jika mengandung kata kunci tertentu
                if (stripos($paymentMethod, 'QRIS') !== false || stripos($paymentMethod, 'Wallet') !== false) {
                    $newMetode = 'E-Wallet';
                } elseif (stripos($paymentMethod, 'Virtual') !== false) {
                    $newMetode = 'Virtual Account';
                }
            }

            DB::table('pembayarans')->insert([
                'id_booking'         => $booking->id,
                'metode'             => $newMetode,
                'jumlah'             => $totalHarga,
                'status'             => $newStatus,
                'bukti_bayar'        => $paymentProof,
                'gateway_order_id'   => null,
                'snap_token'         => null,
                'gateway_response'   => null,
                'waktu_bayar'        => $paidAt,
                'diverifikasi_oleh'  => null,
                'catatan_verifikasi' => null,
                'created_at'         => $booking->created_at,
                'updated_at'         => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
