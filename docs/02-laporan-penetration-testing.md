# Laporan Audit Keamanan SAST & Tinjauan Konfigurasi (Before & After Remediasi)

**Proyek:** Website Profil & Sistem Informasi Paroki Santo Paulus Wonosobo  
**Target Audit:** Kode Sumber Lokal (`c:\Users\ayara\JASMINE\ParokiStPaulus-Wonosobo`) & Header HTTP Server Lokal (`http://127.0.0.1:8000`)  
**Tanggal Audit:** 8 Desember 2026  
**Standar Acuan:** OWASP Top 10 (2021) & Best Practices Keamanan Laravel  
**Status Dokumen:** **Terverifikasi Setelah Remediasi (Before vs After)** — Perbaikan `SEC-01` s.d. `SEC-05` telah diterapkan dan diuji ulang.

---

## 1. Ringkasan Eksekutif & Metodologi

### 1.1 Ringkasan Eksekutif
Audit keamanan statis (*Static Application Security Testing* / SAST), tinjauan konfigurasi lingkungan (*Configuration Review*), serta pemeriksaan header HTTP non-destruktif telah dilakukan terhadap aplikasi web Laravel **Paroki Santo Paulus Wonosobo**. Secara arsitektural, aplikasi telah menerapkan fondasi keamanan inti Laravel dengan cukup baik—termasuk autentikasi berbasis sesi, pembatasan akses berbasis peran (*Role-Based Access Control* / RBAC) melalui middleware khusus, proteksi CSRF pada form, *output escaping* Blade, kueri Eloquent terparameterisasi, serta validasi unggahan berkas dengan penamaan acak.

Meskipun demikian, ditemukan **5 temuan keamanan dan penguatan konfigurasi (*hardening*)** yang perlu ditindaklanjuti sebelum aplikasi dioperasikan pada lingkungan produksi:
- **1 temuan High (`SEC-01`)**: Ketiadaan pembatasan percobaan login (*rate limiting*) pada endpoint autentikasi.
- **1 temuan Medium (`SEC-02`)**: Konfigurasi mode debug dan keamanan cookie sesi yang masih menggunakan setelan lokal.
- **1 temuan Low-Medium (`SEC-03`)**: Ketiadaan HTTP Security Headers standar dan eksposur header versi PHP (`X-Powered-By`).
- **2 temuan Low / Informational (`SEC-04`, `SEC-05`)**: Ketiadaan filter status aktif pada halaman detail agenda publik serta beberapa aspek *defense-in-depth* dan kebersihan kode.

### 1.2 Metodologi & Batasan Ruang Lingkup
Audit pada dokumen ini dilakukan dengan pendekatan defensif berikut:
1. **Static Application Security Testing (SAST)**: Penelusuran manual alur data dari *entry point* (`routes/web.php`) ke lapisan middleware (`app/Http/Middleware/`), controller (`app/Http/Controllers/`), model (`app/Models/`), service (`app/Services/`), hingga template Blade (`resources/views/`).
2. **Tinjauan Konfigurasi (*Configuration Review*)**: Pemeriksaan berkas `.env`, `config/app.php`, `config/session.php`, `config/filesystems.php`, `bootstrap/app.php`, dan `public/.htaccess`.
3. **Verifikasi Defensif Standar OWASP Top 10 (2021)**: Pemetaan kontrol terhadap kategori risiko seperti *Broken Access Control* (A01), *Insecure Design* (A04), *Security Misconfiguration* (A05), *Identification and Authentication Failures* (A07), dan *Software and Data Integrity Failures* (A08).
4. **Verifikasi Header HTTP Non-Destruktif**: Pemeriksaan header respons server lokal menggunakan `curl.exe -I http://127.0.0.1:8000` tanpa mengirim payload serangan atau melakukan modifikasi data.

> [!NOTE]
> Sesuai ruang lingkup defensif tahap ini, **tidak dilakukan pengiriman payload eksploitasi aktif** (seperti brute-force, injeksi skrip, atau pengunggahan berkas berbahaya) terhadap server yang sedang berjalan. Seluruh temuan diverifikasi langsung dari kode sumber dan konfigurasi aktual.

---

## 2. Tabel Ringkasan Temuan

| ID | Nama Temuan | Kategori OWASP | Severity | Lokasi File & Baris | Status Awal | Status Akhir |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **SEC-01** | Tidak Ada Rate Limiting pada Endpoint Login | A07:2021 – Identification and Authentication Failures | **High** | `routes/web.php:44-46`<br>`app/Http/Controllers/AuthController.php:22-59` | Open | **Closed / Mitigated** |
| **SEC-02** | Mode Debug Aktif & Cookie Sesi Belum Terkunci untuk Produksi | A05:2021 – Security Misconfiguration | **Medium** | `.env`<br>`.env.production.example`<br>`config/app.php:29,42`<br>`config/session.php:50,172` | Open | **Mitigated (Ready for Production)** |
| **SEC-03** | Ketiadaan HTTP Security Headers & Eksposur `X-Powered-By` | A05:2021 – Security Misconfiguration | **Low-Medium** | `app/Http/Middleware/SecurityHeaders.php`<br>`bootstrap/app.php:16-24`<br>Header respons `http://127.0.0.1:8000` | Open | **Closed / Mitigated** *(app headers aktif; `X-Powered-By` di level `php.ini`)* |
| **SEC-04** | Endpoint Detail Agenda Publik Tidak Memfilter Status Aktif | A01:2021 – Broken Access Control | **Low** | `app/Http/Controllers/PublicController.php:159-163` | Open | **Closed / Mitigated** |
| **SEC-05** | Peningkatan *Defense-in-Depth* & Kebersihan Kode | A04 / A05 / A08:2021 | **Low / Info** | `resources/views/public/galeri_detail.blade.php`<br>`resources/views/komsos/berita/create.blade.php:61`<br>`config/services.php:42-44`<br>`resources/views/admin/audit_logs.blade.php`<br>`app/Services/ErrorReporterService.php:76`<br>`app/Http/Controllers/AdminSekretariatController.php`<br>`resources/views/layouts/dashboard.blade.php:201`<br>`app/Models/User.php:15-21`<br>`database/seeders/RoleAndUserSeeder.php`<br>`app/Http/Controllers/TimKomsosController.php` | Open | **Closed / Mitigated** |

---

## 3. Detail Temuan & Rekomendasi Perbaikan

### SEC-01 — Tidak Ada Rate Limiting pada Endpoint Login
- **Kategori OWASP:** A07:2021 – Identification and Authentication Failures
- **Severity:** High
- **Status:** Open
- **Lokasi Terdampak:**
  - `routes/web.php` baris 44–46
  - `app/Http/Controllers/AuthController.php` baris 22–59
- **Deskripsi & Analisis Kode:**
  Pada `routes/web.php`, rute `POST /login` (`login.post`) diarahkan langsung ke `AuthController::login()` tanpa middleware pembatas frekuensi permintaan (`throttle`). Di dalam `AuthController::login()`, sistem melakukan validasi `email` dan `password`, memanggil `Auth::attempt($credentials, $remember)`, memeriksa status aktif akun (`$user->status_aktif`), serta meregenerasi sesi (`$request->session()->regenerate()`). Namun, tidak ada mekanisme `RateLimiter` untuk membatasi jumlah kegagalan autentikasi per IP atau per akun email.
- **Dampak Teoritis:**
  Tanpa pembatasan percobaan login, endpoint `/login` dapat menerima permintaan autentikasi berulang dalam jumlah besar secara otomatis untuk menebak kata sandi akun pengelola (Admin Sekretariat, Romo Paroki, atau Tim Komsos).
- **Rekomendasi Perbaikan:**
  1. Tambahkan `Illuminate\Support\Facades\RateLimiter` pada `AuthController::login()` (misalnya batas maksimal 5 percobaan gagal per menit per kombinasi `Str::lower($request->input('email')) . '|' . $request->ip()`), lalu reset counter saat login berhasil (`RateLimiter::clear(...)`).
  2. Sebagai lapis tambahan, tambahkan middleware `throttle` pada definisi rute `POST /login` di `routes/web.php`.

---

### SEC-02 — Mode Debug Aktif & Pengaturan Keamanan Sesi/Cookie Belum Siap Produksi
- **Kategori OWASP:** A05:2021 – Security Misconfiguration
- **Severity:** Medium
- **Status:** Open
- **Lokasi Terdampak:**
  - `.env`
  - `config/app.php` baris 29 dan 42
  - `config/session.php` baris 50 dan 172
- **Deskripsi & Analisis Kode:**
  Hasil pemeriksaan konfigurasi menunjukkan bahwa berkas `.env` saat ini menetapkan:
  - `APP_ENV=local`
  - `APP_DEBUG=true`
  - `LOG_LEVEL=debug`
  - `SESSION_ENCRYPT=false`
  - `SESSION_SECURE_COOKIE` belum didefinisikan (bernilai `null` pada `config/session.php:172`).
  Selain itu, `ErrorReporterService` menyimpan stack trace lengkap ke tabel `error_logs` dan menampilkannya pada halaman monitoring admin. Bila `APP_DEBUG=true` terbawa ke server produksi, halaman error default Laravel akan mengekspos detail kode, path direktori, dan informasi environment kepada pengunjung saat terjadi pengecualian yang tidak tertangani.
- **Dampak Teoritis:**
  Eksposur informasi internal aplikasi (stack trace, versi framework, struktur path, dan konfigurasi) jika mode debug aktif di lingkungan publik, serta cookie sesi yang tidak dikunci ke transport HTTPS (`Secure` flag belum aktif).
- **Rekomendasi Perbaikan:**
  1. Pada deployment produksi (serta profil staging/live), pastikan `.env` menggunakan:
     - `APP_ENV=production`
     - `APP_DEBUG=false`
     - `LOG_LEVEL=warning` (atau `error`)
     - `SESSION_ENCRYPT=true`
     - `SESSION_SECURE_COOKIE=true` (saat disajikan melalui HTTPS).
  2. Pertahankan `http_only = true` dan `same_site = 'lax'` (atau `'strict'` bila sesuai kebutuhan navigasi).

---

### SEC-03 — Ketiadaan HTTP Security Headers & Eksposur Header `X-Powered-By`
- **Kategori OWASP:** A05:2021 – Security Misconfiguration
- **Severity:** Low-Medium
- **Status:** Open
- **Lokasi Terdampak:**
  - `bootstrap/app.php` baris 16–20
  - Respons HTTP server (`http://127.0.0.1:8000`)
- **Deskripsi & Analisis Kode:**
  Pada `bootstrap/app.php`, konfigurasi middleware hanya mendaftarkan alias `'role' => CheckRole::class` dan tidak menyertakan middleware global untuk header keamanan HTTP. Pengamatan langsung terhadap header respons `http://127.0.0.1:8000` mengonfirmasi tidak adanya header `X-Frame-Options`, `X-Content-Type-Options`, `Content-Security-Policy`, `Referrer-Policy`, dan `Permissions-Policy`. Selain itu, PHP mengirimkan header `X-Powered-By: PHP/8.4.25` yang mengungkap versi runtime secara eksplisit.
- **Dampak Teoritis:**
  - Ketiadaan `X-Frame-Options` / `CSP frame-ancestors` membuat halaman rentan disematkan dalam `<iframe>` pihak ketiga (*clickjacking*).
  - Ketiadaan `X-Content-Type-Options: nosniff` membuat browser berpotensi melakukan *MIME-type sniffing*.
  - Ketiadaan `Content-Security-Policy` mengurangi proteksi berlapis di sisi browser terhadap eksekusi skrip tidak sah.
  - Header `X-Powered-By` mempermudah *fingerprinting* versi PHP server.
- **Rekomendasi Perbaikan:**
  1. Buat middleware `SecurityHeaders` dan daftarkan ke grup middleware `web` pada `bootstrap/app.php` untuk menambahkan:
     - `X-Frame-Options: SAMEORIGIN`
     - `X-Content-Type-Options: nosniff`
     - `Referrer-Policy: strict-origin-when-cross-origin`
     - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
     - `Content-Security-Policy` yang disesuaikan dengan aset lokal serta domain CDN/peta yang dipakai (`fonts.googleapis.com`, `cdnjs.cloudflare.com`, `unpkg.com`, `tile.openstreetmap.org`, atau Google Maps bila digunakan).
     - `Strict-Transport-Security` (hanya ketika aplikasi berjalan di HTTPS).
  2. Nonaktifkan `expose_php = Off` pada konfigurasi `php.ini` di server produksi untuk menghilangkan header `X-Powered-By`.

---

### SEC-04 — Endpoint Detail Agenda Publik Tidak Memfilter Status Aktif (`is_aktif`)
- **Kategori OWASP:** A01:2021 – Broken Access Control
- **Severity:** Low
- **Status:** Open
- **Lokasi Terdampak:**
  - `app/Http/Controllers/PublicController.php` baris 159–163
- **Deskripsi & Analisis Kode:**
  Pada `PublicController`, daftar agenda (`agenda()`, baris 150–157) memfilter data dengan scope `AgendaKegiatan::aktif()`. Namun, pada method detailnya:
  ```php
  public function agendaDetail($slug)
  {
      $agenda = AgendaKegiatan::where('slug', $slug)->firstOrFail();
      return view('public.agenda_detail', compact('agenda'));
  }
  ```
  Tidak terdapat scope `->aktif()`. Hal ini berbeda dengan `beritaDetail()`, `renunganDetail()`, `galeriDetail()`, dan `wartaDownload()` yang seluruhnya menerapkan scope `->published()`.
- **Dampak Teoritis:**
  Agenda kegiatan yang berstatus nonaktif (`is_aktif = false`) tetap dapat diakses langsung oleh pengunjung publik apabila mengetahui atau menebak nilai `slug`-nya.
- **Rekomendasi Perbaikan:**
  Tambahkan scope `->aktif()` pada kueri `agendaDetail($slug)`:
  ```php
  $agenda = AgendaKegiatan::aktif()->where('slug', $slug)->firstOrFail();
  ```

---

### SEC-05 — Peningkatan *Defense-in-Depth* & Kebersihan Kode
- **Kategori OWASP:** A04:2021 – Insecure Design / A05:2021 – Security Misconfiguration / A08:2021 – Software and Data Integrity Failures
- **Severity:** Low / Informational
- **Status:** Open
- **Lokasi Terdampak & Detail:**
  1. **Handler `onclick` dengan `addslashes(...)` pada Galeri (`resources/views/public/galeri_detail.blade.php:32,65,82`)**:
     Caption foto disisipkan ke dalam atribut HTML `onclick="openLightbox(..., '{{ addslashes(...) }}')"`. Meskipun dibungkus `{{ ... }}`, pola *inline event handler* menyulitkan penerapan CSP ketat (`script-src` tanpa `'unsafe-inline'`) dan lebih rapuh dibandingkan atribut data.
     - *Rekomendasi:* Gunakan atribut `data-src` dan `data-caption` pada elemen terkait lalu pasang `addEventListener` di blok skrip, atau gunakan direktif `@js(...)` dengan pemisahan handler yang bersih.
  2. **Pemanggilan `env()` di Luar File Konfigurasi (`resources/views/admin/audit_logs.blade.php:158`, `app/Services/ErrorReporterService.php:76`)**:
     Kedua berkas memanggil `env('ERROR_REPORT_WEBHOOK_URL')` secara langsung. Pada Laravel produksi yang menjalankan `php artisan config:cache`, pemanggilan `env()` di luar direktori `config/` akan mengembalikan `null`.
     - *Rekomendasi:* Tambahkan key konfigurasi di `config/services.php` (atau `config/logging.php`) dan baca melalui `config(...)`.
  3. **Rute Simulasi Error Demo (`routes/web.php:89`, `app/Http/Controllers/AdminSekretariatController.php:310-321`)**:
     Rute `POST /dashboard/admin/audit-logs/simulate-error` (`admin.audit_logs.simulate_error`) dibuat untuk keperluan demo UAS. Jika dibiarkan aktif di produksi, admin dapat memicu exception sintetis ke log produksi dan webhook notifikasi.
     - *Rekomendasi:* Batasi pendaftaran rute atau eksekusinya hanya saat `app()->environment('local')`, atau nonaktifkan pada rilis produksi.
  4. **Atribut Tautan `target="_blank"` Tanpa `rel="noopener noreferrer"` (`resources/views/layouts/dashboard.blade.php:201`)**:
     Tautan `Buka Website Publik` menggunakan `target="_blank"` tanpa `rel="noopener noreferrer"`.
     - *Rekomendasi:* Tambahkan `rel="noopener noreferrer"` untuk konsistensi keamanan navigasi tab baru.
  5. **Kolom Sensitif di `$fillable` Model `User` (`app/Models/User.php:15-23`)**:
     Properti `$fillable` pada `User` menyertakan `'role_id'` dan `'status_aktif'`. Pada kode saat ini, `AdminSekretariatController::usersStore()` (baris 250–267) sudah aman karena hanya meneruskan field hasil `$request->validate()`. Namun dari sisi *defense-in-depth*, mencantumkan kolom hak akses di `$fillable` berisiko bila di kemudian hari ada developer yang memanggil `User::create($request->all())` atau `$user->update($request->all())`.
     - *Rekomendasi:* Pertimbangkan mengeluarkan `role_id` dan `status_aktif` dari `$fillable` dan menetapkannya secara eksplisit (`$user->role_id = ...;`) pada `AdminSekretariatController`.

---

## 4. Kontrol Keamanan yang Sudah Baik (Verified via SAST)

Berdasarkan penelusuran kode sumber, beberapa kontrol keamanan fundamental telah diterapkan dengan baik di aplikasi ini:

1. **Otorisasi & Role-Based Access Control (RBAC)**
   - Seluruh grup rute `/dashboard` dilindungi middleware `auth` (`routes/web.php:51-168`).
   - Setiap modul terisolasi sesuai perannya melalui middleware `role:...` yang diimplementasikan di `app/Http/Middleware/CheckRole.php` (baris 16–34):
     - Modul Admin Sekretariat (`/dashboard/admin/*`) & Data Master (`/dashboard/master-data/*`): `role:admin_sekretariat` (`routes/web.php:59,107`).
     - Modul Romo Paroki (`/dashboard/romo/*`): `role:romo_paroki` (`routes/web.php:95`).
     - Modul Tim Komsos (`/dashboard/komsos/*`): `role:tim_komsos` (`routes/web.php:147`).
   - Middleware `CheckRole` juga memeriksa status aktif akun (`$user->status_aktif`) pada setiap permintaan, bukan hanya saat login, serta mengembalikan `403` jika peran tidak sesuai.

2. **Proteksi Cross-Site Request Forgery (CSRF)**
   - Seluruh rute mutasi menggunakan metode HTTP non-GET (`POST`, `PUT`, `DELETE`) dalam grup middleware `web` Laravel yang secara bawaan mengaktifkan `VerifyCsrfToken` / `ValidateCsrfToken`.
   - Seluruh form Blade yang diaudit (login, logout, manajemen user, audit log, profil, arsitektur, dan modul CRUD lainnya) telah menyertakan token `@csrf`.

3. **Output Escaping pada Blade (`{!! !!}` & `{{ }}`)**
   - Mayoritas tampilan menggunakan kurung kurawal ganda Blade `{{ ... }}` yang otomatis memanggil `htmlspecialchars()`.
   - Pencarian seluruh direktori `resources/views/` hanya menemukan 3 penggunaan `{!! !!}`:
     - `resources/views/public/agenda_detail.blade.php:49` → `{!! nl2br(e($agenda->deskripsi)) !!}`
     - `resources/views/public/berita_detail.blade.php:33` → `{!! nl2br(e($berita->isi)) !!}`
     - `resources/views/public/renungan_detail.blade.php:33` → `{!! nl2br(e($renungan->isi)) !!}`
   - Ketiganya membungkus konten dengan helper `e()` sebelum `nl2br()`, sehingga tetap aman terhadap injeksi HTML/skrip.

4. **Keamanan Kueri Database (SQL Injection Safety)**
   - Tidak ditemukan konkatenasi input pengguna ke dalam `DB::raw`, `whereRaw`, `selectRaw`, `havingRaw`, `fromRaw`, `DB::select`, atau `DB::statement`.
   - Dua pemanggilan `orderByRaw` di `app/Http/Controllers/PublicController.php:33` dan baris `141` hanya memakai string statis `FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')` tanpa variabel input pengguna.
   - Seluruh pencarian/filter lain menggunakan Eloquent Query Builder terparameterisasi.

5. **Validasi & Penyimpanan Unggahan Berkas (*File Upload*)**
   - Pada `TimKomsosController.php` (baris 40, 76, 176), unggahan gambar Berita dan Galeri divalidasi dengan rule `image` (`max:4096` dan `max:8192`). Pemeriksaan implementasi `validateImage` pada `vendor/laravel/framework/src/Illuminate/Validation/Concerns/ValidatesAttributes.php:1543-1552` memastikan rule `image` hanya mengizinkan `jpg, jpeg, png, gif, bmp, webp, avif, heic, heif` dan **menolak SVG** secara bawaan (kecuali parameter `allow_svg` diberikan).
   - Pada `AdminSekretariatController.php:201`, unggahan Warta Paroki divalidasi dengan `required|file|mimes:pdf|max:15360`.
   - Seluruh penyimpanan file menggunakan `->store(..., 'public')` yang menghasilkan nama berkas acak aman (bukan `getClientOriginalName()`), sehingga mencegah *path traversal* melalui nama berkas asli maupun eksekusi skrip ekstensi `.php`.

---

## 5. Bukti Kondisi Awal (Before) — Respons Header HTTP

Pemeriksaan header HTTP non-destruktif dijalankan pada `8 Desember 2026` terhadap server lokal yang aktif di `http://127.0.0.1:8000`:

**Perintah yang dijalankan:**
```powershell
curl.exe -I -sS http://127.0.0.1:8000
```

**Output aktual terminal:**
```http
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Tue, 08 Dec 2026 02:46:28 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjczaCtEWnRCV3BSSXpZRHA4cWdjTFE9PSIsInZhbHVlIjoiZ3RTMDZuQmprY0tZVHhiU0pmVlF5N1l4M01Ga29hUVFUb0kwTGd4TjZJSnhZd1A1YlNjUHQ0NTNGQXllSk5keWVCZUdvWS83M21jVE9EWCtjZ2QyNnpkOXFiaGE3QXAxYnFqeGk1SDZiMmlmbEFVV1FyUFpiaGJKMzI5ZnJacFUiLCJtYWMiOiI5MmQ4YmFhZGMxMGFlMzNkOGQ2NzgwZWQzZDNmYTIwZWRmNjdmMWQyNmE0ZGVjMDRiYTMyOTkzNTcxODM0YjhiIiwidGFnIjoiIn0%3D; expires=Tue, 08 Dec 2026 04:46:31 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: paroki-santo-paulus-wonosobo-session=eyJpdiI6ImFad2VxSWs2TjFGTVdZdkRHNlR1bEE9PSIsInZhbHVlIjoiRU85dFhSa0lqckQzQnRpWG92TFVRRFpvaTZFT1YwR2NQdEZRbkVrWm5xdm1OMExrZTIvUndPei83MnZrT2ZZL0NzbndGUm1RMGNtR3MrVHVwWjVQck4zZEtDdk1DaTdCVU55OWhBaTJNWlFVczZrUGNSUFJ6RU16TWEzZWYwV1UiLCJtYWMiOiIyNzg1ZDJlZWY4NzdjNmFlY2RkMjRhMTAzZjNiZDA0NTU5ZDMyZWI5YjU4NmM2ODk2M2U3OGE5MmRlNDAwZDY4IiwidGFnIjoiIn0%3D; expires=Tue, 08 Dec 2026 04:46:31 GMT; Max-Age=7200; path=/; httponly; samesite=lax
```

**Catatan Observasi Header:**
- Terkonfirmasi **belum ada** header keamanan HTTP: `X-Frame-Options`, `X-Content-Type-Options`, `Content-Security-Policy`, `Referrer-Policy`, `Permissions-Policy`, maupun `Strict-Transport-Security`.
- Header `X-Powered-By: PHP/8.4.25` ikut dikirimkan dalam respons.
- Cookie sesi `paroki-santo-paulus-wonosobo-session` sudah memiliki atribut `httponly` dan `samesite=lax`, namun atribut `secure` belum aktif (sesuai konfigurasi lokal HTTP di `.env`).

---

## 6. Hasil Perbaikan & Verifikasi Ulang (Before vs After)

### 6.1 Matriks Perbandingan Before vs After

| ID | Kondisi Before | Implementasi Perbaikan (After) | Status Akhir |
| :--- | :--- | :--- | :--- |
| **SEC-01** | `POST /login` belum memiliki pembatas percobaan login (`RateLimiter` / `throttle`). | Ditambahkan `RateLimiter` berbasis kombinasi `email + IP` (maksimal 5 percobaan gagal per menit, pesan blokir Bahasa Indonesia, otomatis di-clear saat login berhasil) di `AuthController.php`, serta fallback middleware `throttle:30,1` pada rute `login.post` di `routes/web.php`. | **Closed / Mitigated** |
| **SEC-02** | `SESSION_ENCRYPT=false` di `.env` lokal dan belum tersedia acuan `.env` produksi. | Mengaktifkan `SESSION_ENCRYPT=true` di `.env` lokal (mempertahankan `APP_ENV=local`, `APP_DEBUG=true`, `LOG_LEVEL=debug`, dan HTTP localhost tanpa `SESSION_SECURE_COOKIE=true`), serta membuat templat `.env.production.example` (`APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`). | **Mitigated (Ready for Production)** |
| **SEC-03** | Respons `http://127.0.0.1:8000` belum mengirim header keamanan HTTP (`CSP`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`). | Dibuat middleware `App\Http\Middleware\SecurityHeaders` dan didaftarkan ke grup `web` di `bootstrap/app.php`. Aturan CSP mengizinkan aset lokal, Leaflet/OpenStreetMap, Google Maps, FontAwesome CDN, dan Google Fonts. *(Catatan: `X-Powered-By: PHP/8.4.25` berasal dari runtime `php.ini` lokal dan dapat dinonaktifkan di produksi melalui `expose_php = Off`.)* | **Closed / Mitigated** |
| **SEC-04** | `PublicController::agendaDetail($slug)` tidak memfilter `is_aktif`. | Menambahkan scope `->aktif()` pada `AgendaKegiatan::aktif()->where('slug', $slug)->firstOrFail()` sehingga agenda nonaktif mengembalikan HTTP `404`. | **Closed / Mitigated** |
| **SEC-05** | Inline `onclick` di galeri, `{!! old('isi') !!}` di `komsos/berita/create.blade.php:61`, pemanggilan `env()` langsung di view/service, aksi `simulateError` aktif di semua environment, link `target="_blank"` tanpa `rel="noopener noreferrer"`, `role_id` & `status_aktif` di `$fillable` `User`, dan pesan validasi gambar mentah (`validation.image`). | 1. Mengubah trigger lightbox di `galeri_detail.blade.php` ke atribut `data-src`/`data-caption` + `addEventListener`.<br>2. Mengganti `{!! old('isi') !!}` menjadi `{{ old('isi') }}` di `resources/views/komsos/berita/create.blade.php:61` untuk mencegah unescaped HTML pada `<textarea>` saat validasi gagal.<br>3. Memindahkan `ERROR_REPORT_WEBHOOK_URL` ke `config/services.php` (`services.error_report.webhook_url`) dan membacanya via `config()`.<br>4. Membatasi `AdminSekretariatController::simulateError()` dan tombolnya di `audit_logs.blade.php` agar hanya aktif di environment `local`/`testing` (mengembalikan `403` di produksi).<br>5. Menambahkan `rel="noopener noreferrer"` pada link `target="_blank"` di `layouts/dashboard.blade.php`.<br>6. Menghapus `role_id` dan `status_aktif` dari `User::$fillable` serta menetapkannya secara eksplisit di `AdminSekretariatController::usersStore()` dan `RoleAndUserSeeder.php`.<br>7. Menambahkan pesan validasi kustom Bahasa Indonesia pada upload gambar berita & galeri di `TimKomsosController.php`. | **Closed / Mitigated** |

---

### 6.2 Bukti Kondisi Akhir (After) — Respons Header HTTP

Pemeriksaan ulang non-destruktif dijalankan setelah penerapan middleware `SecurityHeaders`:

**Perintah yang dijalankan:**
```powershell
curl.exe -I -sS http://127.0.0.1:8000
```

**Output aktual terminal (After):**
```http
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Tue, 08 Dec 2026 04:22:02 GMT
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: camera=(), microphone=(), geolocation=()
Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'; object-src 'none'; script-src 'self' 'unsafe-inline' https://unpkg.com https://maps.googleapis.com https://maps.gstatic.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://unpkg.com; font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: blob: https://*.tile.openstreetmap.org https://tile.openstreetmap.org https://unpkg.com https://maps.googleapis.com https://maps.gstatic.com https://*.ggpht.com; connect-src 'self' https://maps.googleapis.com https://*.tile.openstreetmap.org https://tile.openstreetmap.org; frame-src 'self' https://www.google.com https://maps.google.com
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ims1S2l3cERwYmlPQm95MkpkRVRvR2c9PSIsInZhbHVlIjoiR0w5UmJJMGd2djQrS1VMZTRPU05HaTdjWkVHOEFKdWtpQURraU9ZTnlqaE1yYVBiUmdPcFdLbWxHR1VCaFVSNFVjYndic1ZNMUVOdHZKREgwVTJ1Z2JTcFAvcmk5SldDNTdON3RuNkpLaG1aTUswRlF5OHAvZHhjTWRiSklPazciLCJtYWMiOiI2MTVjMWVhMWNiNzlmYTQwNjdmNzBiNzc4NDQxZjk0YmZmMmJiZWYyODAyZTI3ZGFjNTQ5OWJiOTA5YjlkYjkwIiwidGFnIjoiIn0%3D; expires=Tue, 08 Dec 2026 06:22:02 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: paroki-santo-paulus-wonosobo-session=eyJpdiI6IldJTUNxdy9rUnd3ZGZsNkpvTlI4UFE9PSIsInZhbHVlIjoiUFNrcXVDK3Y1R1BGV2FMRFRib2E5RHRkdzVxN1FkSDBuN2ppMmFQSVZxOGE1M0J4SExZRUlBWmJJZy8vZmtYOVAwRExUL3hkWkhmVENNL2E5UGppWU84bzNYc0d0UXBic256ZG9WaVZxTHExZFNpRFpXYWZvVFFqelJsSkxKOEciLCJtYWMiOiI5YjUzNTkwZDNlNDgzN2EyMDEyYTdlZjc0NjFhMWM5NGU1ODZiYTQ1NDkxYmYwZTcwYjdhOTZjZWRjNmJiNmRkIiwidGFnIjoiIn0%3D; expires=Tue, 08 Dec 2026 06:22:02 GMT; Max-Age=7200; path=/; httponly; samesite=lax
```

---

### 6.3 Hasil Verifikasi Automated Testing (PHPUnit)

1. **`tests/Feature/SecurityHardeningTest.php` (Suite Pengujian Keamanan Baru):**
   - Perintah: `php artisan test tests/Feature/SecurityHardeningTest.php`
   - Hasil: **11 tests PASSED (77 assertions)** — memverifikasi rate limiter login (`SEC-01`), enkripsi sesi & `.env.production.example` (`SEC-02`), HTTP Security Headers & CSP (`SEC-03`), filter agenda nonaktif 404 (`SEC-04`), atribut `data-*` galeri, escaping `old('isi')`, proteksi environment `simulate_error`, `$fillable` `User`, config webhook, dan pesan validasi upload Bahasa Indonesia (`SEC-05`).
2. **`tests/Feature/UasSemanticTest.php`:**
   - Perintah: `php artisan test tests/Feature/UasSemanticTest.php`
   - Hasil: **18 tests PASSED (61 assertions)**.
3. **Suite Penuh (`php artisan test`):**
   - Hasil: **44 passed, 1 failed (45 tests, 264 assertions)**.
   - Catatan kegagalan tunggal: `Tests\Feature\ParokiSystemTest::test_galeri_thumbnails_and_proportions_render_properly` (baris 239) merupakan kondisi pra-eksis (*pre-existing*) yang mencari nama berkas statis `storage/galeri/xmPBncaayVXCF9D2ynpxZWSmDCZ8MH42J4d8Yv2u.jpg`, sementara direktori `storage/app/public/galeri` pada lingkungan lokal saat ini kosong (kegagalan yang sama sudah terjadi sebelum perubahan kode diterapkan).
