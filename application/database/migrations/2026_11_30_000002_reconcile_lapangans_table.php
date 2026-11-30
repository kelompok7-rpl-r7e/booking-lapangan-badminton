<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migration 2: Rekonsiliasi Tabel `lapangans`
 *
 * TUJUAN:
 * Menyelaraskan struktur tabel lapangans dengan ERD 09.
 *
 * PERUBAHAN (jika tabel sudah ada):
 * - Drop FK lama `lapangans_user_id_foreign` (jika ada), rename `user_id` → `id_pengelola`, lalu buat FK baru ke `users(id)`
 * - Rename: `name`           → `nama_lapangan`
 * - Rename: `price_per_hour` → `harga_sewa`
 * - Rename: `description`    → `deskripsi`
 * - Rename: `image`          → `foto_lapangan`
 * - Drop:   `category`       (aplikasi khusus Badminton; sudah diaudit di 10 lokasi kode)
 * - Add:    `is_aktif` BOOLEAN DEFAULT TRUE (ERD 09 — terpisah dari `status` ENUM operasional)
 *
 * DIPERTAHANKAN:
 * - `status` ENUM('Tersedia','Perbaikan','Tutup')
 * - `location`
 * - `tipe_lantai`, `is_indoor`, `jam_buka`, `jam_tutup`, `hari_operasional` (JSON)
 *
 * KEAMANAN:
 * - Mendukung database baru (Schema::create jika belum ada) maupun database lama
 * - FK lama di-drop terlebih dahulu sebelum rename kolom FK agar kompatibel dengan MariaDB 10.4+
 *
 * REFERENSI: ERD 09, Rancangan Database 08, SRS FR-7, FR-10, NFR-17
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

    public function up(): void
    {
        if (!Schema::hasTable('lapangans')) {
            Schema::create('lapangans', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('id_pengelola');
                $table->string('nama_lapangan', 100);
                $table->decimal('harga_sewa', 12, 2);
                $table->text('deskripsi')->nullable();
                $table->enum('tipe_lantai', ['Karpet Vinyl', 'Kayu', 'Semen', 'Rumput Sintetis', 'Lainnya'])->default('Karpet Vinyl');
                $table->boolean('is_indoor')->default(true);
                $table->time('jam_buka')->default('08:00:00');
                $table->time('jam_tutup')->default('23:00:00');
                $table->json('hari_operasional');
                $table->string('location')->nullable();
                $table->string('foto_lapangan', 255)->nullable();
                $table->enum('status', ['Tersedia', 'Perbaikan', 'Tutup'])->default('Tersedia');
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();

                $table->foreign('id_pengelola')
                    ->references('id')
                    ->on('users')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');

                $table->index(['id_pengelola', 'is_aktif'], 'idx_lapangan_pengelola_aktif');
            });

            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Drop FK lama sebelum rename user_id → id_pengelola
        if ($this->foreignKeyExists('lapangans', 'lapangans_user_id_foreign')) {
            Schema::table('lapangans', function (Blueprint $table) {
                $table->dropForeign('lapangans_user_id_foreign');
            });
        }

        Schema::table('lapangans', function (Blueprint $table) {
            if (Schema::hasColumn('lapangans', 'user_id') && !Schema::hasColumn('lapangans', 'id_pengelola')) {
                $table->renameColumn('user_id', 'id_pengelola');
            }
            if (Schema::hasColumn('lapangans', 'name') && !Schema::hasColumn('lapangans', 'nama_lapangan')) {
                $table->renameColumn('name', 'nama_lapangan');
            }
            if (Schema::hasColumn('lapangans', 'price_per_hour') && !Schema::hasColumn('lapangans', 'harga_sewa')) {
                $table->renameColumn('price_per_hour', 'harga_sewa');
            }
            if (Schema::hasColumn('lapangans', 'description') && !Schema::hasColumn('lapangans', 'deskripsi')) {
                $table->renameColumn('description', 'deskripsi');
            }
            if (Schema::hasColumn('lapangans', 'image') && !Schema::hasColumn('lapangans', 'foto_lapangan')) {
                $table->renameColumn('image', 'foto_lapangan');
            }
            if (Schema::hasColumn('lapangans', 'category')) {
                $table->dropColumn('category');
            }
            if (!Schema::hasColumn('lapangans', 'is_aktif')) {
                $table->boolean('is_aktif')->default(true)->after('status')
                    ->comment('Status aktif lapangan di sistem (ERD 09). Berbeda dari status ENUM operasional.');
            }
        });

        // Re-create FK pada id_pengelola
        if (Schema::hasColumn('lapangans', 'id_pengelola') && !$this->foreignKeyExists('lapangans', 'lapangans_id_pengelola_foreign')) {
            Schema::table('lapangans', function (Blueprint $table) {
                $table->foreign('id_pengelola', 'lapangans_id_pengelola_foreign')
                    ->references('id')
                    ->on('users')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            });
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        if (!Schema::hasTable('lapangans')) {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        if ($this->foreignKeyExists('lapangans', 'lapangans_id_pengelola_foreign')) {
            Schema::table('lapangans', function (Blueprint $table) {
                $table->dropForeign('lapangans_id_pengelola_foreign');
            });
        }

        Schema::table('lapangans', function (Blueprint $table) {
            if (Schema::hasColumn('lapangans', 'id_pengelola') && !Schema::hasColumn('lapangans', 'user_id')) {
                $table->renameColumn('id_pengelola', 'user_id');
            }
            if (Schema::hasColumn('lapangans', 'nama_lapangan') && !Schema::hasColumn('lapangans', 'name')) {
                $table->renameColumn('nama_lapangan', 'name');
            }
            if (Schema::hasColumn('lapangans', 'harga_sewa') && !Schema::hasColumn('lapangans', 'price_per_hour')) {
                $table->renameColumn('harga_sewa', 'price_per_hour');
            }
            if (Schema::hasColumn('lapangans', 'deskripsi') && !Schema::hasColumn('lapangans', 'description')) {
                $table->renameColumn('deskripsi', 'description');
            }
            if (Schema::hasColumn('lapangans', 'foto_lapangan') && !Schema::hasColumn('lapangans', 'image')) {
                $table->renameColumn('foto_lapangan', 'image');
            }
            if (!Schema::hasColumn('lapangans', 'category')) {
                $table->enum('category', ['Badminton'])->default('Badminton')->after('name');
            }
            if (Schema::hasColumn('lapangans', 'is_aktif')) {
                $table->dropColumn('is_aktif');
            }
        });

        if (Schema::hasColumn('lapangans', 'user_id') && !$this->foreignKeyExists('lapangans', 'lapangans_user_id_foreign')) {
            Schema::table('lapangans', function (Blueprint $table) {
                $table->foreign('user_id', 'lapangans_user_id_foreign')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            });
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
