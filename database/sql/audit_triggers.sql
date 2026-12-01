-- ==============================================================================
-- DOKUMENTASI MYSQL TRIGGER AUDIT DATABASE: PAROKI SANTO PAULUS WONOSOBO
-- Disusun untuk Kebutuhan Audit Trail & Bukti Praktikum UAS
--
-- Karakteristik:
-- 1. Berjalan langsung di level engine database MySQL (server-side triggers).
-- 2. Memantau 4 tabel utama: users, beritas, renungans, jadwal_ekaristis.
-- 3. Mencatat CURRENT_USER() untuk melacak mutasi via DBMS (phpMyAdmin, HeidiSQL, dsb).
-- 4. Menggunakan JSON_OBJECT(...) untuk memformat data sebelum (OLD) dan sesudah (NEW).
-- ==============================================================================

DELIMITER $$

-- ------------------------------------------------------------------------------
-- 1. TABEL: users
-- ------------------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_users_after_insert$$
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
END$$

DROP TRIGGER IF EXISTS trg_users_after_update$$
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
END$$

DROP TRIGGER IF EXISTS trg_users_after_delete$$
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
END$$

-- ------------------------------------------------------------------------------
-- 2. TABEL: beritas
-- ------------------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_beritas_after_insert$$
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
END$$

DROP TRIGGER IF EXISTS trg_beritas_after_update$$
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
END$$

DROP TRIGGER IF EXISTS trg_beritas_after_delete$$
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
END$$

-- ------------------------------------------------------------------------------
-- 3. TABEL: renungans
-- ------------------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_renungans_after_insert$$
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
END$$

DROP TRIGGER IF EXISTS trg_renungans_after_update$$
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
END$$

DROP TRIGGER IF EXISTS trg_renungans_after_delete$$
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
END$$

-- ------------------------------------------------------------------------------
-- 4. TABEL: jadwal_ekaristis
-- ------------------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_jadwal_ekaristis_after_insert$$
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
END$$

DROP TRIGGER IF EXISTS trg_jadwal_ekaristis_after_update$$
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
END$$

DROP TRIGGER IF EXISTS trg_jadwal_ekaristis_after_delete$$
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
END$$

DELIMITER ;
