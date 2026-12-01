# DOKUMENTASI SISTEM INFORMASI & PORTAL RESMI
## GEREJA KATOLIK SANTO PAULUS WONOSOBO
**Keuskupan Purwokerto**

---

## DAFTAR ISI
1. [BAB I: Pendahuluan & Gambaran Umum Sistem](#bab-i-pendahuluan--gambaran-umum-sistem)
2. [BAB II: Arsitektur Sistem & Tech Stack](#bab-ii-arsitektur-sistem--tech-stack)
3. [BAB III: Matriks Hak Akses & Alur Pengguna (RBAC)](#bab-iii-matriks-hak-akses--alur-pengguna-rbac)
4. [BAB IV: Desain Basis Data & Mekanisme MySQL Trigger](#bab-iv-desain-basis-data--mekanisme-mysql-trigger)
5. [BAB V: Mekanisme Activity Log & Server Error Reporting](#bab-v-mekanisme-activity-log--server-error-reporting)
6. [BAB VI: Integrasi Layanan Eksternal](#bab-vi-integrasi-layanan-eksternal)
7. [BAB VII: Ringkasan Skenario & Hasil Pengujian](#bab-vii-ringkasan-skenario--hasil-pengujian)
8. [BAB VIII: Panduan Instalasi & Deployment](#bab-viii-panduan-instalasi--deployment)

---

## BAB I: Pendahuluan & Gambaran Umum Sistem

### 1.1 Latar Belakang & Tujuan
Gereja Katolik Santo Paulus Wonosobo merupakan pusat persekutuan iman umat Katolik di wilayah Kabupaten Wonosobo, Keuskupan Purwokerto, yang menaungi 14 lingkungan dan 7 stasi lereng pegunungan Dieng. Gedung gereja memiliki nilai arsitektural luhur bercorak *Joglo Pangrawit Ceblokan* dengan teologi inkulturatif *Goa Garba*.

Sistem Informasi & Portal Resmi ini dibangun dengan tujuan:
1. **Pusat Informasi & Pelayanan Umat**: Menyediakan akses digital terpadu untuk jadwal perayaan Ekaristi (Gereja Utama & 7 Stasi), warta mingguan PDF, informasi sakramen, agenda kegiatan, warta berita, dokumentasi galeri, dan khazanah 20 simbol arsitektur Joglo.
2. **Efisiensi Administrasi Paroki**: Memfasilitasi sekretariat, imam pembimbing, dan tim media komsos dalam mengelola operasional data paroki secara terstruktur dan terpadu.
3. **Keamanan & Transparansi Data (Audit Trail)**: Menerapkan mekanisme audit trail berlapis ganda (pada level aplikasi dan level mesin basis data MySQL) serta pemantauan kesalahan server (*automated error reporting*) guna memenuhi standar tata kelola sistem informasi yang andal.

### 1.2 Cakupan Fitur Utama
Sistem terbagi menjadi dua ranah utama:
- **Portal Publik (Umat & Umum)**:
  - Beranda dengan panorama atap Joglo, highlight jadwal misa mendatang, sambutan pastor, warta paroki digital, dan berita terkini.
  - Halaman Profil & Sejarah interaktif dengan kronologi sejarah dari masa ke masa.
  - Halaman 20 Simbol Arsitektur Joglo Pangrawit & Filosofi Goa Garba.
  - Halaman Jadwal Ekaristi dengan filter gereja utama & stasi serta penugasan petugas liturgis.
  - Halaman Lembar Warta Paroki mingguan (unduh PDF langsung).
  - Halaman Panduan & Persyaratan Sakramen Inisiasi, Penyembuhan, dan Panggilan.
  - Halaman Agenda Kegiatan Pastoral & Galeri Foto Kegiatan.
  - Peta Lokasi Interaktif OpenStreetMap (Leaflet.js) dan tombol terarah ke Google Maps.
  - Tombol Direct WhatsApp Sekretariat Paroki dengan pesan pembuka otomatis.
- **Dashboard Manajemen Internal**:
  - **Admin Sekretariat**: Kelola jadwal ekaristi, petugas liturgi, agenda, warta PDF, manajemen pengguna, data master paroki, dan pusat monitoring *Audit & Error Log*.
  - **Romo Paroki**: Ruang kerja khusus naskah "Renungan Gembala & Sapaan Rohani".
  - **Tim Komsos / OMK**: Pengelolaan berita paroki, kategori warta, dan album galeri kegiatan.

---

## BAB II: Arsitektur Sistem & Tech Stack

### 2.1 Arsitektur Sistem
Sistem ini dirancang menggunakan paradigma **Monolithic MVC (Model-View-Controller)** yang tangguh, modular, dan teruji:

```
[ Klien / Browser ] 
       │ (HTTP Requests: Desktop / Mobile Responsif)
       ▼
[ Nginx / Apache / Artisan Serve ]
       │
       ▼
[ Laravel 11/13 Routing & Middleware Stack ]
   ├── CheckRole Middleware (RBAC)
   ├── AuthActivityListener (Event Login/Failed/Logout)
   └── Global Exception Handler (ErrorReporterService)
       │
       ▼
[ Controller Layer ] ──> [ Eloquent Models & Observers ]
       │                         │
       │                         ▼
       │               [ Database MySQL Engine ]
       │                  ├── activity_logs
       │                  ├── error_logs
       │                  └── MySQL Triggers ──> db_audit_logs
       ▼
[ Blade View Engine ]
   ├── Responsive Theme (Warm Earth Tone: Maroon & Espresso)
   ├── Leaflet.js (OpenStreetMap)
   └── Direct WhatsApp Protocol
```

### 2.2 Tech Stack
| Komponen | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 13.40.0 | PHP 8.4 (Modern framework dengan routing & middleware cepat) |
| **Basis Data** | MySQL 8.0+ | Relasional DB dengan dukungan JSON Datatype & Server Triggers |
| **Frontend Rendering** | Blade Template Engine | Server-Side Rendering (SSR) cepat dan SEO-friendly |
| **CSS & Styling** | Custom CSS ([paroki-theme.css](file:///c:/Users/ayara/JASMINE/ParokiStPaulus-Wonosobo/public/css/paroki-theme.css)) | Palet *Warm Earth Tone* (Maroon `#7C2D2D`, Espresso `#4A3222`, Emas `#B5832E`, Krem `#F8F4EE`) |
| **Pemetaan Interaktif** | Leaflet.js & OpenStreetMap | Widget peta gratis tanpa kuota API key eksternal |
| **Layanan Peta Tambahan**| Google Maps Universal URL | Tautan langsung navigasi peta Google Maps |
| **Automated Testing** | PHPUnit 11 | 34 automated unit & feature tests (188 assertions) |

### 2.3 Struktur Direktori Utama Proyek
```
ParokiStPaulus-Wonosobo/
├── app/
│   ├── Http/Controllers/       # Controller publik, admin, romo, komsos
│   ├── Http/Middleware/        # CheckRole middleware (RBAC)
│   ├── Listeners/              # AuthActivityListener (login/logout audit)
│   ├── Models/                 # 23 Model Eloquent
│   ├── Observers/              # ActivityLogObserver (model CRUD tracker)
│   ├── Providers/              # AppServiceProvider (Paginator, Event, Observers)
│   └── Services/               # ErrorReporterService (Error logger & Webhook)
├── bootstrap/app.php           # Konfigurasi routing, middleware, dan exceptions
├── database/
│   ├── migrations/             # 21 file migrasi skema & trigger database
│   ├── seeders/                # Seeder role, user admin, dan data awal paroki
│   └── sql/audit_triggers.sql  # Salinan DDL Trigger MySQL murni
├── docs/                       # Dokumentasi sistem & hasil testing UAS
├── public/
│   ├── css/paroki-theme.css    # Stylesheet utama paroki
│   └── images/                 # Logo paroki, logo OMK, foto hero gereja
├── resources/views/
│   ├── admin/                  # Tampilan dashboard sekretariat & audit log
│   ├── layouts/                # public.blade.php & dashboard.blade.php
│   ├── public/                 # Tampilan beranda, profil, jadwal, berita, dsb.
│   └── vendor/pagination/      # Template paginasi kustom paroki.blade.php
└── tests/Feature/              # ParokiSystemTest.php & UasSemanticTest.php
```

---

## BAB III: Matriks Hak Akses & Alur Pengguna (RBAC)

Sistem menerapkan **Role-Based Access Control (RBAC)** ketat untuk memisahkan kewenangan pengguna:

```mermaid
flowchart TD
    User([Pengguna Masuk]) --> CheckAuth{Apakah Terautentikasi?}
    CheckAuth -- Tidak --> RolePublic[Publik / Umat Umum]
    CheckAuth -- Ya --> CheckRole{Cek Role Pengguna}
    
    RolePublic --> AccessPublic[Akses Menu Publik: Beranda, Profil, Jadwal, Berita, Renungan, Galeri]
    
    CheckRole -- admin_sekretariat --> AccessAdmin[Akses Penuh: Dashboard, Administrasi, Data Master, Audit & Error Log]
    CheckRole -- romo_paroki --> AccessRomo[Akses Khusus: Renungan Gembala & Sapaan Rohani]
    CheckRole -- tim_komsos --> AccessKomsos[Akses Khusus: Warta Berita & Album Dokumentasi Galeri]
```

### 3.1 Matriks Kewenangan Fitur

| Modul & Fitur | Publik (Guest) | Admin Sekretariat | Romo Paroki | Tim Komsos / OMK |
| :--- | :---: | :---: | :---: | :---: |
| Akses Website Publik & Unduh Warta | Read-Only | Read-Only | Read-Only | Read-Only |
| Dashboard Utama Ringkasan Statistik | - | Full Access | - | Full Access |
| Kelola Jadwal Ekaristi & Petugas | - | CRUD | - | - |
| Kelola Agenda Kegiatan Paroki | - | CRUD | - | - |
| Unggah Warta Paroki Mingguan (PDF) | - | CRUD | - | - |
| Manajemen Pengguna (User Management) | - | CRUD & Aktifkan/Nonaktifkan | - | - |
| Kelola Data Master Paroki | - | CRUD | - | - |
| Tulis & Edit Renungan Gembala | - | - | CRUD | - |
| Tulis Berita & Kategori Warta | - | - | - | CRUD |
| Unggah Foto & Kelola Album Galeri | - | - | - | CRUD |
| Monitoring Audit & Error Log (3 Tab) | - | Full Access & Simulasi Error | - | - |

---

## BAB IV: Desain Basis Data & Mekanisme MySQL Trigger

### 4.1 Diagram Hubungan Entitas (ERD)

```mermaid
erDiagram
    ROLES ||--o{ USERS : "memiliki"
    USERS ||--o{ BERITAS : "menulis"
    USERS ||--o{ RENUNGANS : "menulis"
    USERS ||--o{ JADWAL_EKARISTIS : "mencatat"
    USERS ||--o{ GALERI_ALBUMS : "mengunggah"
    USERS ||--o{ ACTIVITY_LOGS : "melakukan"
    USERS ||--o{ ERROR_LOGS : "terkena"
    
    KATEGORI_BERITAS ||--o{ BERITAS : "mengelompokkan"
    STASIS ||--o{ JADWAL_EKARISTIS : "menaungi"
    GALERI_ALBUMS ||--o{ GALERI_FOTOS : "memuat"
    
    USERS {
        bigint id PK
        bigint role_id FK
        string name
        string email
        string password
        boolean status_aktif
    }
    BERITAS {
        bigint id PK
        bigint kategori_berita_id FK
        bigint user_id FK
        string judul
        string slug
        string status
        timestamp published_at
    }
    RENUNGANS {
        bigint id PK
        bigint user_id FK
        string judul
        string slug
        date tanggal_renungan
        string status
    }
    JADWAL_EKARISTIS {
        bigint id PK
        bigint stasi_id FK
        string nama_perayaan
        string tipe_perayaan
        time waktu_mulai
        boolean is_aktif
    }
    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        string event
        string module
        text description
        string ip_address
    }
    ERROR_LOGS {
        bigint id PK
        string level
        string exception_class
        text message
        string file
        integer line
        boolean is_resolved
    }
    DB_AUDIT_LOGS {
        bigint id PK
        string table_name
        bigint record_id
        string action
        json old_data
        json new_data
        string db_user
        timestamp changed_at
    }
```

### 4.2 Mekanisme MySQL Trigger Audit Database
Guna mengantisipasi manipulasi data ilegal di luar aplikasi Laravel (misalnya query langsung via phpMyAdmin, HeidiSQL, atau MySQL CLI), sistem memasang **12 MySQL Triggers** pada 4 tabel utama: `users`, `beritas`, `renungans`, dan `jadwal_ekaristis`.

```
[ Manipulasi via Laravel ORM / phpMyAdmin / MySQL CLI ]
                    │
                    ▼
          [ Eksekusi Query MySQL ]
                    │
       ┌────────────┼────────────┐
       ▼            ▼            ▼
 [AFTER INSERT] [AFTER UPDATE] [AFTER DELETE]
       │            │            │
       └────────────┼────────────┘
                    ▼
       Eksekusi Trigger Mesin MySQL
  - Format data JSON_OBJECT(OLD / NEW)
  - Simpan CURRENT_USER() & NOW()
                    │
                    ▼
       [ Tabel: db_audit_logs ]
```

Contoh implementasi DDL Trigger pada tabel `jadwal_ekaristis`:
```sql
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
END;
```

---

## BAB V: Mekanisme Activity Log & Server Error Reporting

### 5.1 Alur Activity Log (Aplikasi)
Pencatatan aktivitas tingkat aplikasi dikendalikan oleh:
1. **[AuthActivityListener.php](file:///c:/Users/ayara/JASMINE/ParokiStPaulus-Wonosobo/app/Listeners/AuthActivityListener.php)**: Menangkap event `Login`, `Failed` (mencatat email yang dicoba), dan `Logout`.
2. **[ActivityLogObserver.php](file:///c:/Users/ayara/JASMINE/ParokiStPaulus-Wonosobo/app/Observers/ActivityLogObserver.php)**: Menangkap event Eloquent `created`, `updated`, dan `deleted` pada model utama secara otomatis tanpa perlu modifikasi manual pada setiap baris controller.

### 5.2 Server Error Reporting & Webhook Notification
Sistem menggunakan **[ErrorReporterService.php](file:///c:/Users/ayara/JASMINE/ParokiStPaulus-Wonosobo/app/Services/ErrorReporterService.php)** yang didaftarkan pada handler global [bootstrap/app.php](file:///c:/Users/ayara/JASMINE/ParokiStPaulus-Wonosobo/bootstrap/app.php):
- **Isolasi Pengecualian**: Validasi form (`ValidationException`) dan kegagalan login (`AuthenticationException`) diabaikan agar log error server tetap bersih.
- **Pencatatan Ganda**: Setiap unhandled exception otomatis disimpan ke `storage/logs/laravel.log` dan tabel `error_logs`.
- **Notifikasi Multi-Format Webhook**: Jika variabel `ERROR_REPORT_WEBHOOK_URL` di [.env](file:///c:/Users/ayara/JASMINE/ParokiStPaulus-Wonosobo/.env) terisi, sistem secara otomatis mengirimkan payload HTTP POST JSON yang kompatibel dengan:
  - **Discord Webhook** (menggunakan field `content` dengan markdown styling).
  - **Slack Incoming Webhook** (menggunakan field `text`).
  - **Custom API Endpoint** (menggunakan format JSON terstruktur).
- **Pengaman Loop Error**: Pengiriman webhook dibungkus blok `try-catch` dengan timeout 3 detik sehingga kegagalan jaringan atau webhook offline tidak akan pernah menggagalkan eksekusi aplikasi.

---

## BAB VI: Integrasi Layanan Eksternal

### 6.1 Direct WhatsApp Sekretariat
Nomor telepon sekretariat diformat secara otomatis menjadi pranala protokol WhatsApp:
- **Format URL**: `https://wa.me/6281234567890?text=Halo%20Sekretariat%20Paroki%20Santo%20Paulus...`
- **Atribut Keamanan**: Menggunakan `target="_blank"` dan `rel="noopener noreferrer"` untuk mencegah kerentanan *reverse tabnabbing*.
- **Letak Integrasi**: Top Bar publik, Footer website, dan halaman Profil Paroki.

### 6.2 Integrasi Peta Lokasi (OpenStreetMap & Google Maps)
- **OpenStreetMap (Leaflet.js)**: Widget peta interaktif mandiri yang disematkan pada Footer dan halaman Profil di koordinat `-7.3563415, 109.9027905` (zoom level 17) tanpa memerlukan biaya langganan API key.
- **Google Maps Navigation**: Tombol "Buka di Google Maps" menggunakan skema pencarian resmi:
  `https://www.google.com/maps/search/?api=1&query=Gereja+Katolik+Santo+Paulus+Wonosobo+Jl.+Pemuda+No.10+Wonosobo`

---

## BAB VII: Ringkasan Skenario & Hasil Pengujian

Pengujian sistem dilakukan secara menyeluruh dengan fokus utama mendeteksi **Semantic Error** (kesalahan logika bisnis dan keamanan).

Dokumentasi rinci dan matriks pengujian lengkap dapat dilihat pada:  
&rarr; **[docs/01-skenario-dan-hasil-testing.md](file:///c:/Users/ayara/JASMINE/ParokiStPaulus-Wonosobo/docs/01-skenario-dan-hasil-testing.md)**

### Ringkasan Status Uji
- **Total Test Cases**: 34 Tests
- **Total Assertions**: 188 Assertions
- **Tingkat Keberhasilan**: **100% Passed (0 Failed, 0 Errors)**
- **Waktu Eksekusi**: ~10.6 detik

---

## BAB VIII: Panduan Instalasi & Deployment

### 8.1 Prasyarat Sistem
- PHP >= 8.2 (Direkomendasikan PHP 8.4)
- Ekstensi PHP: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`
- Composer 2.x
- MySQL Server >= 8.0 atau MariaDB >= 10.5
- Node.js & NPM (Opsional untuk asset bundling)

### 8.2 Langkah Instalasi Lokal
1. **Clone Repositori**:
   ```bash
   git clone https://github.com/username/ParokiStPaulus-Wonosobo.git
   cd ParokiStPaulus-Wonosobo
   ```

2. **Instal Dependensi Composer**:
   ```bash
   composer install
   ```

3. **Konfigurasi Berkas Lingkungan (.env)**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi koneksi database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_paroki_stpaulus
   DB_USERNAME=root
   DB_PASSWORD=

   # Opsional: Webhook Notifikasi Error Server
   ERROR_REPORT_WEBHOOK_URL=
   ```

4. **Jalankan Migrasi & Database Seeder**:
   ```bash
   php artisan migrate --seed
   ```
   Perintah ini akan membuat seluruh tabel, memasang trigger MySQL, dan mengisikan akun default pengguna serta data inisial paroki.

5. **Hubungkan Storage Publik**:
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser di `http://127.0.0.1:8000`.

### 8.3 Kredensial Akun Bawaan (Default Seeder)
- **Admin Sekretariat**:
  - Email: `admin@parokiwonosobo.org`
  - Password: `ParokiWonosobo2026!`
- **Romo Paroki**:
  - Email: `romo@parokiwonosobo.org`
  - Password: `ParokiWonosobo2026!`
- **Tim Komsos / OMK**:
  - Email: `komsos@parokiwonosobo.org`
  - Password: `ParokiWonosobo2026!`

### 8.4 Menjalankan Automated Testing
Untuk memverifikasi keutuhan logika seluruh sistem:
```bash
php artisan test
```
