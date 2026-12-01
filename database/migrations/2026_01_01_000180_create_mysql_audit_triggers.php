<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // ==========================================
        // 1. TRIGGERS UNTUK TABEL: users
        // ==========================================
        DB::unprepared("
            CREATE TRIGGER trg_users_after_insert
            AFTER INSERT ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'users',
                    NEW.id,
                    'INSERT',
                    NULL,
                    JSON_OBJECT(
                        'id', NEW.id,
                        'role_id', NEW.role_id,
                        'name', NEW.name,
                        'email', NEW.email,
                        'status_aktif', NEW.status_aktif
                    ),
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_users_after_update
            AFTER UPDATE ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'users',
                    NEW.id,
                    'UPDATE',
                    JSON_OBJECT(
                        'id', OLD.id,
                        'role_id', OLD.role_id,
                        'name', OLD.name,
                        'email', OLD.email,
                        'status_aktif', OLD.status_aktif
                    ),
                    JSON_OBJECT(
                        'id', NEW.id,
                        'role_id', NEW.role_id,
                        'name', NEW.name,
                        'email', NEW.email,
                        'status_aktif', NEW.status_aktif
                    ),
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_users_after_delete
            AFTER DELETE ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'users',
                    OLD.id,
                    'DELETE',
                    JSON_OBJECT(
                        'id', OLD.id,
                        'role_id', OLD.role_id,
                        'name', OLD.name,
                        'email', OLD.email,
                        'status_aktif', OLD.status_aktif
                    ),
                    NULL,
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        // ==========================================
        // 2. TRIGGERS UNTUK TABEL: beritas
        // ==========================================
        DB::unprepared("
            CREATE TRIGGER trg_beritas_after_insert
            AFTER INSERT ON beritas
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'beritas',
                    NEW.id,
                    'INSERT',
                    NULL,
                    JSON_OBJECT(
                        'id', NEW.id,
                        'kategori_berita_id', NEW.kategori_berita_id,
                        'user_id', NEW.user_id,
                        'judul', NEW.judul,
                        'slug', NEW.slug,
                        'status', NEW.status
                    ),
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_beritas_after_update
            AFTER UPDATE ON beritas
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'beritas',
                    NEW.id,
                    'UPDATE',
                    JSON_OBJECT(
                        'id', OLD.id,
                        'kategori_berita_id', OLD.kategori_berita_id,
                        'user_id', OLD.user_id,
                        'judul', OLD.judul,
                        'slug', OLD.slug,
                        'status', OLD.status
                    ),
                    JSON_OBJECT(
                        'id', NEW.id,
                        'kategori_berita_id', NEW.kategori_berita_id,
                        'user_id', NEW.user_id,
                        'judul', NEW.judul,
                        'slug', NEW.slug,
                        'status', NEW.status
                    ),
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_beritas_after_delete
            AFTER DELETE ON beritas
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'beritas',
                    OLD.id,
                    'DELETE',
                    JSON_OBJECT(
                        'id', OLD.id,
                        'kategori_berita_id', OLD.kategori_berita_id,
                        'user_id', OLD.user_id,
                        'judul', OLD.judul,
                        'slug', OLD.slug,
                        'status', OLD.status
                    ),
                    NULL,
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        // ==========================================
        // 3. TRIGGERS UNTUK TABEL: renungans
        // ==========================================
        DB::unprepared("
            CREATE TRIGGER trg_renungans_after_insert
            AFTER INSERT ON renungans
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'renungans',
                    NEW.id,
                    'INSERT',
                    NULL,
                    JSON_OBJECT(
                        'id', NEW.id,
                        'user_id', NEW.user_id,
                        'judul', NEW.judul,
                        'slug', NEW.slug,
                        'ayat_bacaan', NEW.ayat_bacaan,
                        'tanggal_renungan', NEW.tanggal_renungan,
                        'status', NEW.status
                    ),
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_renungans_after_update
            AFTER UPDATE ON renungans
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'renungans',
                    NEW.id,
                    'UPDATE',
                    JSON_OBJECT(
                        'id', OLD.id,
                        'user_id', OLD.user_id,
                        'judul', OLD.judul,
                        'slug', OLD.slug,
                        'ayat_bacaan', OLD.ayat_bacaan,
                        'tanggal_renungan', OLD.tanggal_renungan,
                        'status', OLD.status
                    ),
                    JSON_OBJECT(
                        'id', NEW.id,
                        'user_id', NEW.user_id,
                        'judul', NEW.judul,
                        'slug', NEW.slug,
                        'ayat_bacaan', NEW.ayat_bacaan,
                        'tanggal_renungan', NEW.tanggal_renungan,
                        'status', NEW.status
                    ),
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_renungans_after_delete
            AFTER DELETE ON renungans
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'renungans',
                    OLD.id,
                    'DELETE',
                    JSON_OBJECT(
                        'id', OLD.id,
                        'user_id', OLD.user_id,
                        'judul', OLD.judul,
                        'slug', OLD.slug,
                        'ayat_bacaan', OLD.ayat_bacaan,
                        'tanggal_renungan', OLD.tanggal_renungan,
                        'status', OLD.status
                    ),
                    NULL,
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        // ==========================================
        // 4. TRIGGERS UNTUK TABEL: jadwal_ekaristis
        // ==========================================
        DB::unprepared("
            CREATE TRIGGER trg_jadwal_ekaristis_after_insert
            AFTER INSERT ON jadwal_ekaristis
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'jadwal_ekaristis',
                    NEW.id,
                    'INSERT',
                    NULL,
                    JSON_OBJECT(
                        'id', NEW.id,
                        'stasi_id', NEW.stasi_id,
                        'nama_perayaan', NEW.nama_perayaan,
                        'tipe_perayaan', NEW.tipe_perayaan,
                        'hari', NEW.hari,
                        'waktu_mulai', NEW.waktu_mulai,
                        'is_aktif', NEW.is_aktif
                    ),
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_jadwal_ekaristis_after_update
            AFTER UPDATE ON jadwal_ekaristis
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'jadwal_ekaristis',
                    NEW.id,
                    'UPDATE',
                    JSON_OBJECT(
                        'id', OLD.id,
                        'stasi_id', OLD.stasi_id,
                        'nama_perayaan', OLD.nama_perayaan,
                        'tipe_perayaan', OLD.tipe_perayaan,
                        'hari', OLD.hari,
                        'waktu_mulai', OLD.waktu_mulai,
                        'is_aktif', OLD.is_aktif
                    ),
                    JSON_OBJECT(
                        'id', NEW.id,
                        'stasi_id', NEW.stasi_id,
                        'nama_perayaan', NEW.nama_perayaan,
                        'tipe_perayaan', NEW.tipe_perayaan,
                        'hari', NEW.hari,
                        'waktu_mulai', NEW.waktu_mulai,
                        'is_aktif', NEW.is_aktif
                    ),
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_jadwal_ekaristis_after_delete
            AFTER DELETE ON jadwal_ekaristis
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (table_name, record_id, action, old_data, new_data, db_user, changed_at)
                VALUES (
                    'jadwal_ekaristis',
                    OLD.id,
                    'DELETE',
                    JSON_OBJECT(
                        'id', OLD.id,
                        'stasi_id', OLD.stasi_id,
                        'nama_perayaan', OLD.nama_perayaan,
                        'tipe_perayaan', OLD.tipe_perayaan,
                        'hari', OLD.hari,
                        'waktu_mulai', OLD.waktu_mulai,
                        'is_aktif', OLD.is_aktif
                    ),
                    NULL,
                    CURRENT_USER(),
                    NOW()
                );
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $triggers = [
            'trg_users_after_insert',
            'trg_users_after_update',
            'trg_users_after_delete',
            'trg_beritas_after_insert',
            'trg_beritas_after_update',
            'trg_beritas_after_delete',
            'trg_renungans_after_insert',
            'trg_renungans_after_update',
            'trg_renungans_after_delete',
            'trg_jadwal_ekaristis_after_insert',
            'trg_jadwal_ekaristis_after_update',
            'trg_jadwal_ekaristis_after_delete',
        ];

        foreach ($triggers as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$trigger};");
        }
    }
};
