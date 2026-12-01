# Sistem Informasi & Portal Resmi Paroki Santo Paulus Wonosobo
**Keuskupan Purwokerto**

Portal resmi dan sistem informasi manajemen berbasis web untuk Gereja Katolik Santo Paulus Wonosobo yang bercorak arsitektur inkulturatif khas *Joglo Pangrawit Ceblokan* dan spiritualitas *Goa Garba*.

---

## 📌 Ringkasan Proyek

Aplikasi ini dikembangkan untuk mengintegrasikan pelayanan umat publik dan administrasi internal paroki:
- **Pelayanan Publik**: Jadwal Perayaan Ekaristi (Gereja Utama & 7 Stasi), Lembar Warta Paroki (PDF), Khazanah 20 Simbol Joglo, Panduan Sakramen, Agenda Pastoral, Warta Berita Komsos, Galeri Foto Umat, Peta Interaktif OpenStreetMap (Leaflet.js), dan Direct WhatsApp Sekretariat.
- **Keamanan & Otorisasi RBAC**: Pemisahan hak akses antara Admin Sekretariat, Romo Paroki, dan Tim Komsos/OMK.
- **Audit Trail Ganda & Error Reporting**:
  - `activity_logs`: Merekam otomatis event otentikasi (login, gagal login, logout) serta mutasi data (CREATE, UPDATE, DELETE).
  - `error_logs`: Menangkap unhandled exception secara otomatis ke database, log file, dan webhook notifikasi (Discord/Slack).
  - `db_audit_logs`: Merekam mutasi langsung pada level engine basis data menggunakan **MySQL Triggers** (AFTER INSERT, UPDATE, DELETE).

---

## 📚 Dokumentasi Lengkap Proyek

Seluruh dokumentasi teknis, analisis sistem, dan laporan pengujian tersimpan secara terstruktur di dalam direktori `docs/`:

1. **[docs/SYSTEM-DOCUMENTATION.md](docs/SYSTEM-DOCUMENTATION.md)**:
   - **BAB I**: Pendahuluan & Gambaran Umum Sistem
   - **BAB II**: Arsitektur Sistem & Tech Stack
   - **BAB III**: Matriks Hak Akses & Alur Pengguna (RBAC)
   - **BAB IV**: Desain Basis Data & Mekanisme MySQL Trigger (termasuk ERD diagram Mermaid)
   - **BAB V**: Mekanisme Activity Log & Server Error Reporting
   - **BAB VI**: Integrasi Layanan Eksternal (Google Maps & Direct WhatsApp)
   - **BAB VII**: Ringkasan Skenario & Hasil Pengujian
   - **BAB VIII**: Panduan Instalasi & Deployment

2. **[docs/01-skenario-dan-hasil-testing.md](docs/01-skenario-dan-hasil-testing.md)**:
   - Penjelasan metode deteksi *Semantic Error*.
   - Tabel Matriks Skenario Pengujian (Security, Boundary, Business Logic, Logging, Integrasi).
   - Temuan & perbaikan bug logika semantik.
   - Bukti eksekusi automated test PHPUnit (**34 Tests Passed, 188 Assertions, 100% OK**).

3. **[database/sql/audit_triggers.sql](database/sql/audit_triggers.sql)**:
   - Salinan DDL script SQL murni pembuatan MySQL Triggers untuk keperluan dokumentasi dan audit database.

---

## 🚀 Panduan Ringkas Menjalankan Proyek

### 1. Kloning & Dependensi
```bash
git clone https://github.com/username/ParokiStPaulus-Wonosobo.git
cd ParokiStPaulus-Wonosobo
composer install
```

### 2. Konfigurasi Lingkungan
```bash
cp .env.example .env
php artisan key:generate
```
Pastikan pengaturan koneksi MySQL di `.env` sudah sesuai:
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

### 3. Migrasi Basis Data & Seeder
```bash
php artisan migrate --seed
php artisan storage:link
```

### 4. Menjalankan Server Lokal
```bash
php artisan serve
```
Akses di browser: `http://127.0.0.1:8000`

### 5. Kredensial Akun Default (Seeder)
| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin Sekretariat** | `admin@parokiwonosobo.org` | `ParokiWonosobo2026!` |
| **Romo Paroki** | `romo@parokiwonosobo.org` | `ParokiWonosobo2026!` |
| **Tim Komsos / OMK** | `komsos@parokiwonosobo.org` | `ParokiWonosobo2026!` |

---

## 🧪 Eksekusi Automated Testing
Jalankan pengujian automated PHPUnit:
```bash
php artisan test
```
Seluruh 34 skenario pengujian akan dieksekusi secara otomatis dengan tingkat kelulusan 100%.

---

## 📄 Lisensi
Hak Cipta &copy; 2026 Paroki Santo Paulus Wonosobo - Keuskupan Purwokerto.
Proyek ini dikembangkan untuk kebutuhan operasional paroki dan pelaporan UAS Sistem Informasi.
