# Website Profil & Sistem Informasi Paroki Santo Paulus Wonosobo

**Keuskupan Purwokerto**

Portal resmi dan sistem informasi manajemen berbasis web untuk **Gereja Katolik Santo Paulus Wonosobo** yang mengangkat kekhasan arsitektur inkulturatif *Joglo Pangrawit Ceblokan* dan spiritualitas *Goa Garba*. Aplikasi ini mengintegrasikan layanan informasi umat publik dengan dashboard pengelolaan konten internal berbasis peran (*Role-Based Access Control* / RBAC).

---

## Deskripsi Proyek & Tujuan

Sistem ini dirancang untuk mempermudah umat memperoleh informasi resmi paroki secara cepat dan terpusat, sekaligus membantu pengurus paroki mengelola jadwal liturgi, warta paroki, berita, renungan, dokumentasi galeri, serta data teritorial paroki secara terstruktur dan teraudit.

---

## Fitur Utama

### 1. Portal Publik (*Read-Only*)
- **Beranda & Identitas Paroki**: Ringkasan jadwal misa terdekat, agenda mendatang, berita terbaru, renungan gembala, warta terbaru, galeri dokumentasi, serta cuplikan filosofi arsitektur gereja.
- **Profil, Sejarah & Arsitektur**: Informasi profil paroki, linimasa sejarah, serta penjelasan konsep *Joglo Pangrawit Ceblokan* dan 20 simbol gereja.
- **Pastor, Lingkungan & Stasi**: Daftar pastor dan riwayat pelayanan, 14 Lingkungan, 7 Stasi, serta Organisasi Kategorial.
- **Jadwal Ekaristi & Petugas Liturgi**: Filter jadwal misa Gereja Utama maupun Stasi beserta penugasan petugas liturgi.
- **Agenda Kegiatan, Berita & Renungan Gembala**: Daftar dan halaman detail dengan filter status aktif/terbit dan paginasi kustom.
- **Warta Paroki (PDF)**: Daftar warta mingguan/berkala dengan fitur unduh berkas PDF dan penghitung unduhan.
- **Galeri Foto Dokumentasi**: Tampilan album foto publik dengan modal *lightbox* interaktif.
- **Informasi Sakramen, Peta Lokasi & Kontak**: Panduan 7 sakramen, peta interaktif lokasi gereja (Leaflet/OpenStreetMap atau opsional Google Maps API), serta tautan langsung WhatsApp Sekretariat.

### 2. Dashboard Pengelola (*Role-Based Access Control*)
- **Admin Sekretariat** (`admin_sekretariat`):
  - CRUD Jadwal Ekaristi & Penugasan Petugas Liturgi.
  - CRUD Agenda Kegiatan & Unggah/Hapus Warta Paroki (PDF).
  - Manajemen Akun Pengguna (buat akun, aktivasi/nonaktifkan akun).
  - Pengelolaan Data Master Paroki (Profil, Sejarah, Arsitektur & 20 Simbol, Pastor & Penugasan, Lingkungan, Stasi, Organisasi Kategorial, Informasi Sakramen).
  - **Audit & Error Log Monitoring** (3 tab):
    - `activity_logs`: Rekam otomatis login, gagal login, logout, dan mutasi data (Model Observer).
    - `error_logs`: Pencatatan unhandled exception ke database, `laravel.log`, dan notifikasi webhook opsional (Discord/Slack).
    - `db_audit_logs`: Audit trail level mesin database melalui **MySQL Triggers**.
- **Romo Paroki** (`romo_paroki`):
  - Pengelolaan khusus naskah **Renungan Gembala** (buat, sunting, draft/published, hapus).
- **Tim Komsos / OMK** (`tim_komsos`):
  - Pengelolaan **Berita Paroki** & **Kategori Berita**.
  - Pengelolaan **Galeri & Foto**: buat album, unggah foto ke album, **arsipkan/publikasikan album** (`PATCH`), **hapus album beserta seluruh file fotonya** (`DELETE`), serta **hapus foto satuan** (`DELETE`).

---

## Ringkasan Keamanan & Hardening

Aplikasi telah melalui audit keamanan statis (SAST), tinjauan konfigurasi, dan penguatan (*hardening*) dengan kontrol berikut:
- **Rate Limiting Autentikasi**: Pembatasan 5 percobaan login gagal per menit per kombinasi `email + IP` pada `AuthController::login()` (reset otomatis saat login berhasil) serta fallback `throttle:30,1` pada rute `POST /login`.
- **HTTP Security Headers**: Middleware [`SecurityHeaders`](app/Http/Middleware/SecurityHeaders.php) terdaftar di [`bootstrap/app.php`](bootstrap/app.php) untuk menyisipkan `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, dan `Content-Security-Policy` (tetap mengizinkan aset lokal, Leaflet/OpenStreetMap, Google Maps, FontAwesome, dan Google Fonts).
- **Proteksi RBAC, CSRF, XSS & ORM**:
  - Seluruh area `/dashboard` dilindungi middleware `auth` dan [`CheckRole`](app/Http/Middleware/CheckRole.php) yang juga memverifikasi `status_aktif` akun.
  - Proteksi CSRF (`@csrf`) pada seluruh form mutasi dan pembatasan handler JavaScript bebas-inline (`data-*` + `addEventListener`).
  - *Output escaping* Blade (`{{ ... }}` dan `{!! nl2br(e(...)) !!}`), Eloquent ORM terparameterisasi, filter scope `->aktif()` / `->published()` pada endpoint publik, serta proteksi *mass assignment* (`role_id` dan `status_aktif` dikeluarkan dari `$fillable` model `User`).
- **Enkripsi Sesi & Konfigurasi Produksi**:
  - `SESSION_ENCRYPT=true` diaktifkan pada `.env` lokal, dan templat konfigurasi siap produksi tersedia di [`.env.production.example`](.env.production.example) (`APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`).
- **Laporan Audit Keamanan Lengkap**: Lihat [`docs/02-laporan-penetration-testing.md`](docs/02-laporan-penetration-testing.md).

---

## Teknologi yang Digunakan

- **Backend & Framework**: PHP 8.3+ (diuji pada PHP 8.4.25), Laravel 13 (`laravel/framework ^13.17`)
- **Database**: MySQL + MySQL Triggers (`db_audit_logs`)
- **Frontend & Styling**: Blade Templates, CSS Kustom (`public/css/paroki-theme.css`), FontAwesome 6.5, Google Fonts (`Inter` & `Playfair Display`)
- **Peta Interaktif**: Leaflet.js + OpenStreetMap Tiles (serta dukungan opsional Google Maps JavaScript API)
- **Pengujian Otomatis**: PHPUnit 12

---

## Panduan Instalasi & Menjalankan Proyek Lokal

### 1. Kloning Repositori & Instalasi Dependensi
```bash
git clone https://github.com/Justaya37/ParokiStPaulus-Wonosobo.git
cd ParokiStPaulus-Wonosobo
composer install
```

### 2. Konfigurasi Lingkungan
Salin berkas contoh environment dan buat *application key*:
```bash
cp .env.example .env
php artisan key:generate
```
Sesuaikan konfigurasi database MySQL dan opsi integrasi di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_paroki_stpaulus
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_ENCRYPT=true

# Opsional: Webhook notifikasi error server & Google Maps API Key
ERROR_REPORT_WEBHOOK_URL=
GOOGLE_MAPS_API_KEY=
```
> Untuk deployment ke server produksi (HTTPS), gunakan acuan di [`.env.production.example`](.env.production.example) (`APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`).

### 3. Migrasi Basis Data, Seeder & Storage Link
```bash
php artisan migrate --seed
php artisan storage:link
```

### 4. Menjalankan Server Lokal
```bash
php artisan serve
```
Buka di browser: `http://127.0.0.1:8000`

### 5. Kredensial Akun Default (Seeder)
| Role | Email | Password Default |
| :--- | :--- | :--- |
| **Admin Sekretariat** | `admin@parokiwonosobo.org` | `ParokiWonosobo2026!` |
| **Romo Paroki** | `romo@parokiwonosobo.org` | `ParokiWonosobo2026!` |
| **Tim Komsos / OMK** | `komsos@parokiwonosobo.org` | `ParokiWonosobo2026!` |

*(Password default dapat disesuaikan melalui variabel `INITIAL_APP_PASSWORD` sebelum menjalankan seeder; segera ganti password pada lingkungan produksi.)*

### 6. Menjalankan Pengujian Otomatis
```bash
php artisan test
```
Untuk menjalankan suite keamanan dan semantik secara terpisah:
```bash
php artisan test tests/Feature/SecurityHardeningTest.php
php artisan test tests/Feature/UasSemanticTest.php
```

---

## Struktur Dokumentasi

- **[`docs/`](docs/)**:
  - [`docs/SYSTEM-DOCUMENTATION.md`](docs/SYSTEM-DOCUMENTATION.md) — Dokumentasi arsitektur sistem, RBAC, ERD, MySQL triggers, logging, integrasi eksternal, dan panduan deployment.
  - [`docs/01-skenario-dan-hasil-testing.md`](docs/01-skenario-dan-hasil-testing.md) — Matriks skenario pengujian fungsional & deteksi semantic error.
  - [`docs/02-laporan-penetration-testing.md`](docs/02-laporan-penetration-testing.md) — Laporan audit keamanan SAST, tinjauan konfigurasi, hasil hardening *Before vs After*, dan verifikasi header HTTP.
- **[`database-review/`](database-review/)** — Dokumen evaluasi desain basis data, kamus data, normalisasi, ERD final, matriks hak akses, dan panduan implementasi.
- **[`database/sql/audit_triggers.sql`](database/sql/audit_triggers.sql)** — Skrip SQL DDL untuk MySQL Triggers audit database.
- **[`ui-ux/`](ui-ux/)** — Panduan arah desain, palet warna, tipografi, sistem desain, aksesibilitas, dan spesifikasi antarmuka publik serta dashboard.

---

## Lisensi
Hak Cipta &copy; 2026 Paroki Santo Paulus Wonosobo - Keuskupan Purwokerto.
