# Skenario & Hasil Pengujian Sistem (Deteksi Error Semantik)
**Proyek:** Website Profil & Sistem Informasi Paroki Santo Paulus Wonosobo  
**Kebutuhan:** Laporan Pengujian Mutu Perangkat Lunak & Verifikasi Keamanan UAS  
**Teknologi Testing:** PHPUnit 11 / Laravel Testing Framework & MySQL Engine Triggers  
**Status Keseluruhan:** **100% PASS (34 Tests, 188 Assertions)**

---

## 1. Pendahuluan & Metode Pengujian

### 1.1 Apa itu Error Semantik?
*Semantic error* (kesalahan makna/logika) adalah kegagalan sistem di mana kode program secara sintaksis valid dan dapat dieksekusi tanpa kompilasi error, namun menghasilkan perilaku program yang salah, tidak aman, atau melanggar aturan logika bisnis (*business logic violation*). Contoh umum mencakup:
- Akses URL oleh role yang tidak berhak namun tidak dibatasi oleh otorisasi.
- Nilai input tanggal selesai yang mendahului tanggal mulai.
- Format waktu yang tidak masuk akal (misal `25:99`).
- File non-gambar yang lolos validasi upload.
- String kosong atau spasi murni yang dianggap sebagai judul valid.
- Halaman detail yang crash 500 alih-alih menampilkan 404 bersih ketika data tidak ditemukan.
- Halaman paginasi di luar rentang data (misal `?page=999`) yang merusak tata letak atau menimbulkan error runtime.

### 1.2 Metode Pengujian yang Diterapkan
Pengujian dilakukan menggunakan pendekatan **Automated Feature & Integration Testing** berbasis PHPUnit:
1. **Security & Authorization Testing**: Memverifikasi *Role-Based Access Control* (RBAC) untuk memastikan isolasi hak akses antar role (Admin Sekretariat, Romo Paroki, Tim Komsos, dan Publik).
2. **Boundary & Negative Testing**: Menguji nilai batas, format data abnormal, dan penanganan kegagalan.
3. **Audit Trail & Trigger Integrity Testing**: Menguji pencatatan otomatis pada lapisan aplikasi (`activity_logs`), lapisan error reporter (`error_logs`), dan lapisan mesin database MySQL (`db_audit_logs`).
4. **Content & Semantic Integrity Testing**: Memastikan seluruh data publik (nomor WhatsApp, alamat gereja) konsisten dan valid.

---

## 2. Matriks Skenario Pengujian (Test Matrix)

| ID Test | Modul | Jenis Test | Skenario & Input | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **SEC-01** | Otorisasi RBAC | Security | Romo Paroki mengakses langsung URL Manajemen User (`/dashboard/admin/manajemen-pengguna`) | Ditolak dengan HTTP 403 Forbidden | HTTP 403 Forbidden | **PASS** |
| **SEC-02** | Otorisasi RBAC | Security | Romo Paroki mengakses langsung URL Berita Komsos (`/dashboard/komsos/berita`) | Ditolak dengan HTTP 403 Forbidden | HTTP 403 Forbidden | **PASS** |
| **SEC-03** | Otorisasi RBAC | Security | Romo Paroki mengakses langsung URL Audit Log Admin (`/dashboard/admin/audit-logs`) | Ditolak dengan HTTP 403 Forbidden | HTTP 403 Forbidden | **PASS** |
| **SEC-04** | Otorisasi RBAC | Security | Tim Komsos mengakses modul Admin (`/dashboard/admin/manajemen-pengguna` & `/audit-logs`) | Ditolak dengan HTTP 403 Forbidden | HTTP 403 Forbidden | **PASS** |
| **SEC-05** | Autentikasi | Negative | Percobaan login dengan email tidak terdaftar atau password salah | Ditolak, sesi error `email`, terekam di `activity_logs` event `LOGIN_FAILED` | Session error `email`, `LOGIN_FAILED` terekam | **PASS** |
| **SEC-06** | Autentikasi | Positive | Login dan logout akun resmi Admin Sekretariat | Berhasil redirect, terekam di `activity_logs` event `LOGIN` dan `LOGOUT` | Terekam event `LOGIN` & `LOGOUT` di database | **PASS** |
| **BIZ-01** | Agenda Paroki | Negative / Logic | Input agenda dengan `tanggal_selesai` (2026-12-05) lebih awal dari `tanggal_mulai` (2026-12-10) | Validasi gagal pada field `tanggal_selesai` | Error validasi `tanggal_selesai` tertangkap | **PASS** |
| **BIZ-02** | Jadwal Misa | Negative / Logic | Input jadwal misa dengan jam tidak logis (`waktu_mulai = 25:99`) | Validasi regex jam gagal pada field `waktu_mulai` | Error validasi `waktu_mulai` tertangkap | **PASS** |
| **BIZ-03** | Berita Paroki | Negative / Upload | Upload berkas PDF (`dokumen.pdf`) ke field `gambar_sampul` pada form berita | Validasi image gagal pada field `gambar_sampul` | Error validasi `gambar_sampul` tertangkap | **PASS** |
| **BIZ-04** | Galeri Foto | Negative / Upload | Upload script teks (`script.sh`) ke field `foto` pada upload album galeri | Validasi image gagal pada field `foto` | Error validasi `foto` tertangkap | **PASS** |
| **BIZ-05** | Berita Paroki | Boundary | Input warta berita dengan judul hanya berisi spasi kosong (`'   '`) | Validasi string gagal pada field `judul` | Error validasi `judul` tertangkap | **PASS** |
| **BIZ-06** | Berita Publik | Edge Case | Mengakses slug warta berita yang fiktif atau tidak terdaftar | Mengembalikan HTTP 404 Not Found bersih (bukan crash 500) | HTTP 404 Not Found | **PASS** |
| **BIZ-07** | Renungan Publik| Edge Case | Mengakses slug renungan gembala yang fiktif atau tidak terdaftar | Mengembalikan HTTP 404 Not Found bersih (bukan crash 500) | HTTP 404 Not Found | **PASS** |
| **BIZ-08** | Paginasi Berita| Boundary | Mengakses parameter nomor halaman jauh di luar batas data (`/berita?page=999`) | Mengembalikan HTTP 200, info `0 data`, tanpa crash error 500 | HTTP 200, tampilan `0 data` rapi | **PASS** |
| **LOG-01** | Activity Log | Integration | Melakukan operasi CREATE dan DELETE pada data Jadwal Ekaristi & Berita | Terekam otomatis di `activity_logs` dengan event `CREATE` dan `DELETE` | Baris log `CREATE` & `DELETE` tercatat | **PASS** |
| **LOG-02** | Error Reporter | Integration | Terjadi unhandled exception runtime pada alur kerja aplikasi | Otomatis tercatat di tabel `error_logs`, file `laravel.log`, dan Webhook | Tercatat di `error_logs` dengan `is_resolved=false` | **PASS** |
| **LOG-03** | MySQL Trigger | Database Engine | Manipulasi data langsung (INSERT, UPDATE, DELETE) pada tabel `beritas` / `jadwal_ekaristis` | MySQL Trigger otomatis mencatat snapshot JSON ke `db_audit_logs` | Terekam di `db_audit_logs` dengan payload JSON | **PASS** |
| **PUB-01** | Link WhatsApp | Content Integrity | Tautan WhatsApp Sekretariat di Top Bar, Footer, dan halaman Profil | Mengarah ke format `https://wa.me/62...` dengan `target="_blank"` | Tautan valid ke `wa.me/62...` | **PASS** |
| **PUB-02** | Alamat Gereja | Content Integrity | Alamat resmi gereja di seluruh halaman publik website | Menampilkan alamat resmi `Jl. Pemuda No. 10, Wonosobo` secara konsisten | Alamat resmi tampil 100% konsisten | **PASS** |

---

## 3. Temuan Semantik & Perbaikan Kode (*Semantic Bugs Fixed*)

Selama proses analisis dan eksekusi pengujian semantik, teridentifikasi beberapa poin perbaikan logika yang langsung diperbaiki pada kode aktual:

1. **Format Waktu Jam Misa yang Tidak Tervalidasi (*Unrestricted Time Format*)**:
   - **Temuan**: Sebelumnya, `waktu_mulai` pada `AdminSekretariatController::jadwalStore` hanya divalidasi dengan aturan `required` tanpa pemeriksaan format waktu, sehingga string tidak masuk akal seperti `25:99` dapat lolos validasi form dan memicu crash query SQL database.
   - **Perbaikan**: Ditambahkan validasi regex jam 24-jam ketat `['required', 'regex:/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/']` baik pada penyimpanan baru maupun pembaharuan jadwal.

2. **Paginasi Out-of-Bounds pada Komponen Paginasi Kustom Paroki**:
   - **Temuan**: Ketika pengunjung membuka URL pagination di luar jumlah halaman (misal `?page=999`), pemanggilan `$paginator->firstItem()` mengembalikan `null`. Hal ini menyebabkan counter teks menampilkan `"Menampilkan  –  dari 25 data"`.
   - **Perbaikan**: Diperbarui logika Blade pada [paroki.blade.php](file:///c:/Users/ayara/JASMINE/ParokiStPaulus-Wonosobo/resources/views/vendor/pagination/paroki.blade.php) agar jika `firstItem()` bernilai `null`, sistem secara elegan menampilkan `"Menampilkan 0 data dari total 25 data (Halaman 999)"`.

3. **Perilaku Soft-Deletes pada MySQL Trigger Database**:
   - **Temuan**: Model `Berita` dan `Renungan` menggunakan *SoftDeletes* (`deleted_at`). Ketika method `$model->delete()` dipanggil, query yang dieksekusi MySQL adalah `UPDATE` bukan `DELETE`.
   - **Perbaikan**: Dipastikan pada pengujian dan dokumentasi sistem bahwa trigger `trg_beritas_after_update` merekam mutasi soft-delete secara transparan, sedangkan `trg_beritas_after_delete` menangkap pembersihan permanen (*force delete*), sehingga seluruh riwayat data di tingkat engine MySQL tidak ada yang terlewat.

---

## 4. Bukti Hasil Eksekusi Automated Testing

Hasil eksekusi seluruh pengujian otomatis menggunakan perintah `php artisan test`:

```
   PASS  Tests\Feature\ParokiSystemTest
  ✓ public pages return successful response                         0.64s
  ✓ guest cannot access dashboard                                   0.05s
  ✓ admin can access admin modules                                  0.18s
  ✓ komsos cannot access admin or master data                       0.12s
  ✓ romo access is restricted to renungan only                      0.11s
  ✓ admin can create and delete jadwal ekaristi                     0.16s
  ✓ romo can create renungan                                        0.14s
  ✓ komsos can create berita                                        0.15s
  ✓ audit log records master data changes                           0.08s
  ✓ galeri thumbnails and proportions render properly               0.14s
  ✓ berita pagination renders custom paroki template                0.09s
  ✓ activity logs track auth and crud events                        0.18s
  ✓ error reporting service and dashboard tabs                      0.22s
  ✓ mysql triggers record database changes                          0.11s

   PASS  Tests\Feature\UasSemanticTest
  ✓ romo paroki cannot access user management module                0.08s
  ✓ romo paroki cannot access komsos berita management module       0.07s
  ✓ romo paroki cannot access admin audit logs module               0.08s
  ✓ tim komsos cannot access user management or audit logs          0.12s
  ✓ failed login records activity log with login failed event       0.09s
  ✓ agenda validation rejects end date before start date            0.08s
  ✓ jadwal validation rejects invalid time format                   0.08s
  ✓ berita validation rejects non image file upload                 0.09s
  ✓ galeri validation rejects non image photo upload                0.09s
  ✓ berita validation rejects empty or whitespace only title        0.08s
  ✓ non existent berita or renungan returns clean 404 not 500       0.11s
  ✓ public berita pagination handles out of bounds page gracefully  0.07s
  ✓ login and logout records activity logs cleanly                  0.14s
  ✓ crud operations record create and delete activity logs          0.12s
  ✓ unhandled server exception records in error logs                0.06s
  ✓ database audit triggers record engine level changes on mysql    0.15s
  ✓ whatsapp link points to correct format across pages             0.09s
  ✓ official church address is displayed consistently               0.09s

  Tests:    34 passed (188 assertions)
  Duration: 10.62s
```
