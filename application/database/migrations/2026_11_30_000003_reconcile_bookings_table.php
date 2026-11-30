<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migration 3: Rekonsiliasi Tabel `bookings`
 *
 * TUJUAN:
 * Menyelaraskan struktur tabel bookings dengan ERD 09 dan Rancangan Database 08.
 *
 * PERUBAHAN RENAME (10 kolom):
 * - `booking_code`   → `kode_booking`
 * - `user_id`        → `id_pelanggan` (drop FK lama → rename → buat FK baru)
 * - `lapangan_id`    → `id_lapangan`  (drop FK lama → rename → buat FK baru)
 * - `booking_date`   → `tanggal`
 * - `start_time`     → `jam_mulai`
 * - `end_time`       → `jam_selesai`
 * - `duration_hours` → `total_durasi`
 * - `total_price`    → `total_harga`
 * - `expires_at`     → `batas_bayar`
 * - `notes`          → `catatan`
 *
 * PERUBAHAN TIPE:
 * - `status` VARCHAR(50) → ENUM('Pending','Expired','Confirmed','Cancelled','Completed')
 *
 * DIPERTAHANKAN SEMENTARA (untuk backfill Migration 4):
 * - `payment_status`, `payment_method`, `payment_proof`, `paid_at`
 *
 * KEAMANAN:
 * - Mendukung database baru (Schema::create) maupun database lama
 * - FK lama di-drop sebelum rename kolom FK, lalu di-recreate pada kolom baru
 *
 * REFERENSI: ERD 09, State Machine Diagram, SRS FR-9, FR-10, FR-11, NFR-16, NFR-19
 */
return new class extends Migration
{
    private function foreignKeyExists(string $table, string $constraintName): bool
    {
        $dbName = DB::getDatabaseName();
        return DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', $dbName)
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $constraintName)
            ->exists();
    }

    private function indexExists(string $table, string $indexName): bool
    {
        return collect(DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]))->isNotEmpty();
    }

    public function up(): void
    {
        if (!Schema::hasTable('bookings')) {
            Schema::create('bookings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('kode_booking', 20)->unique();
                $table->unsignedBigInteger('id_pelanggan');
                $table->unsignedBigInteger('id_lapangan');
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->unsignedInteger('total_durasi')->default(1);
                $table->decimal('total_harga', 12, 2);
                $table->enum('status', ['Pending', 'Expired', 'Confirmed', 'Cancelled', 'Completed'])->default('Pending');
                $table->timestamp('batas_bayar')->nullable();
                $table->text('catatan')->nullable();
                $table->timestamps();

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

                $table->index(['id_lapangan', 'tanggal', 'jam_mulai', 'jam_selesai', 'status'], 'idx_anti_double_booking');
                $table->index(['status', 'batas_bayar'], 'idx_auto_expiry_check');
                $table->index(['id_pelanggan', 'status'], 'idx_booking_pelanggan_status');
            });

            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Drop FK lama sebelum rename user_id & lapangan_id
        Schema::table('bookings', function (Blueprint $table) {
            if ($this->foreignKeyExists('bookings', 'bookings_user_id_foreign')) {
                $table->dropForeign('bookings_user_id_foreign');
            }
            if ($this->foreignKeyExists('bookings', 'bookings_lapangan_id_foreign')) {
                $table->dropForeign('bookings_lapangan_id_foreign');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'booking_code') && !Schema::hasColumn('bookings', 'kode_booking')) {
                $table->renameColumn('booking_code', 'kode_booking');
            }
            if (Schema::hasColumn('bookings', 'user_id') && !Schema::hasColumn('bookings', 'id_pelanggan')) {
                $table->renameColumn('user_id', 'id_pelanggan');
            }
            if (Schema::hasColumn('bookings', 'lapangan_id') && !Schema::hasColumn('bookings', 'id_lapangan')) {
                $table->renameColumn('lapangan_id', 'id_lapangan');
            }
            if (Schema::hasColumn('bookings', 'booking_date') && !Schema::hasColumn('bookings', 'tanggal')) {
                $table->renameColumn('booking_date', 'tanggal');
            }
            if (Schema::hasColumn('bookings', 'start_time') && !Schema::hasColumn('bookings', 'jam_mulai')) {
                $table->renameColumn('start_time', 'jam_mulai');
            }
            if (Schema::hasColumn('bookings', 'end_time') && !Schema::hasColumn('bookings', 'jam_selesai')) {
                $table->renameColumn('end_time', 'jam_selesai');
            }
            if (Schema::hasColumn('bookings', 'duration_hours') && !Schema::hasColumn('bookings', 'total_durasi')) {
                $table->renameColumn('duration_hours', 'total_durasi');
            }
            if (Schema::hasColumn('bookings', 'total_price') && !Schema::hasColumn('bookings', 'total_harga')) {
                $table->renameColumn('total_price', 'total_harga');
            }
            if (Schema::hasColumn('bookings', 'expires_at') && !Schema::hasColumn('bookings', 'batas_bayar')) {
                $table->renameColumn('expires_at', 'batas_bayar');
            }
            if (Schema::hasColumn('bookings', 'notes') && !Schema::hasColumn('bookings', 'catatan')) {
                $table->renameColumn('notes', 'catatan');
            }
        });

        // Normalisasi nilai status sebelum mengubah VARCHAR -> ENUM
        DB::statement("UPDATE bookings SET status = 'Completed' WHERE status = 'Selesai'");
        $validStatuses = ['Pending', 'Expired', 'Confirmed', 'Cancelled', 'Completed'];
        $placeholders = implode(',', array_fill(0, count($validStatuses), '?'));
        DB::statement(
            "UPDATE bookings SET status = 'Cancelled' WHERE status IS NULL OR status NOT IN ({$placeholders})",
            $validStatuses
        );

        DB::statement("
            ALTER TABLE bookings
            MODIFY COLUMN status ENUM('Pending','Expired','Confirmed','Cancelled','Completed')
            NOT NULL DEFAULT 'Pending'
        ");

        // Re-create FK pada id_pelanggan & id_lapangan
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'id_pelanggan') && !$this->foreignKeyExists('bookings', 'bookings_id_pelanggan_foreign')) {
                $table->foreign('id_pelanggan', 'bookings_id_pelanggan_foreign')
                    ->references('id')
                    ->on('users')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            }
            if (Schema::hasColumn('bookings', 'id_lapangan') && !$this->foreignKeyExists('bookings', 'bookings_id_lapangan_foreign')) {
                $table->foreign('id_lapangan', 'bookings_id_lapangan_foreign')
                    ->references('id')
                    ->on('lapangans')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            }
        });

        // Tambah indeks performa (ERD 09 & Rancangan Database 08)
        if (!$this->indexExists('bookings', 'idx_anti_double_booking')) {
            DB::statement('ALTER TABLE bookings ADD INDEX idx_anti_double_booking (id_lapangan, tanggal, jam_mulai, jam_selesai, status)');
        }
        if (!$this->indexExists('bookings', 'idx_auto_expiry_check')) {
            DB::statement('ALTER TABLE bookings ADD INDEX idx_auto_expiry_check (status, batas_bayar)');
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        if (!Schema::hasTable('bookings')) {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        if ($this->indexExists('bookings', 'idx_anti_double_booking')) {
            DB::statement('ALTER TABLE bookings DROP INDEX idx_anti_double_booking');
        }
        if ($this->indexExists('bookings', 'idx_auto_expiry_check')) {
            DB::statement('ALTER TABLE bookings DROP INDEX idx_auto_expiry_check');
        }

        Schema::table('bookings', function (Blueprint $table) {
            if ($this->foreignKeyExists('bookings', 'bookings_id_pelanggan_foreign')) {
                $table->dropForeign('bookings_id_pelanggan_foreign');
            }
            if ($this->foreignKeyExists('bookings', 'bookings_id_lapangan_foreign')) {
                $table->dropForeign('bookings_id_lapangan_foreign');
            }
        });

        DB::statement("ALTER TABLE bookings MODIFY COLUMN status VARCHAR(50) NULL DEFAULT 'Pending'");

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'kode_booking') && !Schema::hasColumn('bookings', 'booking_code')) {
                $table->renameColumn('kode_booking', 'booking_code');
            }
            if (Schema::hasColumn('bookings', 'id_pelanggan') && !Schema::hasColumn('bookings', 'user_id')) {
                $table->renameColumn('id_pelanggan', 'user_id');
            }
            if (Schema::hasColumn('bookings', 'id_lapangan') && !Schema::hasColumn('bookings', 'lapangan_id')) {
                $table->renameColumn('id_lapangan', 'lapangan_id');
            }
            if (Schema::hasColumn('bookings', 'tanggal') && !Schema::hasColumn('bookings', 'booking_date')) {
                $table->renameColumn('tanggal', 'booking_date');
            }
            if (Schema::hasColumn('bookings', 'jam_mulai') && !Schema::hasColumn('bookings', 'start_time')) {
                $table->renameColumn('jam_mulai', 'start_time');
            }
            if (Schema::hasColumn('bookings', 'jam_selesai') && !Schema::hasColumn('bookings', 'end_time')) {
                $table->renameColumn('jam_selesai', 'end_time');
            }
            if (Schema::hasColumn('bookings', 'total_durasi') && !Schema::hasColumn('bookings', 'duration_hours')) {
                $table->renameColumn('total_durasi', 'duration_hours');
            }
            if (Schema::hasColumn('bookings', 'total_harga') && !Schema::hasColumn('bookings', 'total_price')) {
                $table->renameColumn('total_harga', 'total_price');
            }
            if (Schema::hasColumn('bookings', 'batas_bayar') && !Schema::hasColumn('bookings', 'expires_at')) {
                $table->renameColumn('batas_bayar', 'expires_at');
            }
            if (Schema::hasColumn('bookings', 'catatan') && !Schema::hasColumn('bookings', 'notes')) {
                $table->renameColumn('catatan', 'notes');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'user_id') && !$this->foreignKeyExists('bookings', 'bookings_user_id_foreign')) {
                $table->foreign('user_id', 'bookings_user_id_foreign')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            }
            if (Schema::hasColumn('bookings', 'lapangan_id') && !$this->foreignKeyExists('bookings', 'bookings_lapangan_id_foreign')) {
                $table->foreign('lapangan_id', 'bookings_lapangan_id_foreign')
                    ->references('id')
                    ->on('lapangans')
                    ->onDelete('cascade');
            }
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
