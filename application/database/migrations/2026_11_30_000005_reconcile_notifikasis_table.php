<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migration 5: Rekonsiliasi Tabel `notifikasis`
 *
 * TUJUAN:
 * Menyelaraskan struktur tabel notifikasis dengan ERD 09 dan Rancangan Database 08.
 *
 * PERUBAHAN (jika tabel sudah ada):
 * - Drop FK lama `notifikasis_user_id_foreign` → rename `user_id` → `id_user` → buat FK baru ke `users(id)`
 * - Rename: `title`   → `judul`
 * - Rename: `message` → `pesan`
 * - Rename: `type`    → `tipe_status`
 * - Add:    `id_booking` BIGINT UNSIGNED NULLABLE FK → `bookings(id)` ON DELETE SET NULL
 * - Add:    composite index `idx_notifikasi_user_read` (`id_user`, `is_read`, `created_at`)
 *
 * DIPERTAHANKAN:
 * - `link` VARCHAR(255) NULLABLE (sesuai keputusan user)
 *
 * KEAMANAN:
 * - Mendukung database baru (Schema::create) maupun database lama
 * - FK lama di-drop sebelum rename kolom FK
 *
 * REFERENSI: ERD 09, Rancangan Database 08, SRS FR-17, Figma Halaman 6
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
        if (!Schema::hasTable('notifikasis')) {
            Schema::create('notifikasis', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('id_user');
                $table->unsignedBigInteger('id_booking')->nullable();
                $table->string('judul', 150);
                $table->text('pesan');
                $table->string('tipe_status', 50)->default('info');
                $table->boolean('is_read')->default(false);
                $table->string('link')->nullable();
                $table->timestamps();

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

                $table->index(['id_user', 'is_read', 'created_at'], 'idx_notifikasi_user_read');
            });

            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        if ($this->foreignKeyExists('notifikasis', 'notifikasis_user_id_foreign')) {
            Schema::table('notifikasis', function (Blueprint $table) {
                $table->dropForeign('notifikasis_user_id_foreign');
            });
        }

        Schema::table('notifikasis', function (Blueprint $table) {
            if (Schema::hasColumn('notifikasis', 'user_id') && !Schema::hasColumn('notifikasis', 'id_user')) {
                $table->renameColumn('user_id', 'id_user');
            }
            if (Schema::hasColumn('notifikasis', 'title') && !Schema::hasColumn('notifikasis', 'judul')) {
                $table->renameColumn('title', 'judul');
            }
            if (Schema::hasColumn('notifikasis', 'message') && !Schema::hasColumn('notifikasis', 'pesan')) {
                $table->renameColumn('message', 'pesan');
            }
            if (Schema::hasColumn('notifikasis', 'type') && !Schema::hasColumn('notifikasis', 'tipe_status')) {
                $table->renameColumn('type', 'tipe_status');
            }
            if (!Schema::hasColumn('notifikasis', 'id_booking')) {
                $table->unsignedBigInteger('id_booking')->nullable()->after('id_user')
                    ->comment('Tiket booking terkait (nullable)');
            }
        });

        Schema::table('notifikasis', function (Blueprint $table) {
            if (Schema::hasColumn('notifikasis', 'id_user') && !$this->foreignKeyExists('notifikasis', 'notifikasis_id_user_foreign')) {
                $table->foreign('id_user', 'notifikasis_id_user_foreign')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            }
            if (Schema::hasColumn('notifikasis', 'id_booking') && !$this->foreignKeyExists('notifikasis', 'notifikasis_id_booking_foreign')) {
                $table->foreign('id_booking', 'notifikasis_id_booking_foreign')
                    ->references('id')
                    ->on('bookings')
                    ->onDelete('set null')
                    ->onUpdate('cascade');
            }
        });

        if (!$this->indexExists('notifikasis', 'idx_notifikasi_user_read')) {
            DB::statement('ALTER TABLE notifikasis ADD INDEX idx_notifikasi_user_read (id_user, is_read, created_at)');
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        if (!Schema::hasTable('notifikasis')) {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        if ($this->indexExists('notifikasis', 'idx_notifikasi_user_read')) {
            DB::statement('ALTER TABLE notifikasis DROP INDEX idx_notifikasi_user_read');
        }

        Schema::table('notifikasis', function (Blueprint $table) {
            if ($this->foreignKeyExists('notifikasis', 'notifikasis_id_booking_foreign')) {
                $table->dropForeign('notifikasis_id_booking_foreign');
            }
            if ($this->foreignKeyExists('notifikasis', 'notifikasis_id_user_foreign')) {
                $table->dropForeign('notifikasis_id_user_foreign');
            }
            if (Schema::hasColumn('notifikasis', 'id_booking')) {
                $table->dropColumn('id_booking');
            }
        });

        Schema::table('notifikasis', function (Blueprint $table) {
            if (Schema::hasColumn('notifikasis', 'id_user') && !Schema::hasColumn('notifikasis', 'user_id')) {
                $table->renameColumn('id_user', 'user_id');
            }
            if (Schema::hasColumn('notifikasis', 'judul') && !Schema::hasColumn('notifikasis', 'title')) {
                $table->renameColumn('judul', 'title');
            }
            if (Schema::hasColumn('notifikasis', 'pesan') && !Schema::hasColumn('notifikasis', 'message')) {
                $table->renameColumn('pesan', 'message');
            }
            if (Schema::hasColumn('notifikasis', 'tipe_status') && !Schema::hasColumn('notifikasis', 'type')) {
                $table->renameColumn('tipe_status', 'type');
            }
        });

        Schema::table('notifikasis', function (Blueprint $table) {
            if (Schema::hasColumn('notifikasis', 'user_id') && !$this->foreignKeyExists('notifikasis', 'notifikasis_user_id_foreign')) {
                $table->foreign('user_id', 'notifikasis_user_id_foreign')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            }
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
